<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\Batch;
use App\Models\Center;
use App\Models\Timetable;
use App\Services\AuditService;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttendanceController extends Controller
{
    /**
     * Build the filtered attendance query for index and exports.
     */
    private function buildFilteredQuery(Request $request)
    {
        $request->validate([
            'date_from' => ['nullable', 'date', $request->filled('date_to') ? 'before_or_equal:date_to' : ''],
            'date_to'   => ['nullable', 'date', $request->filled('date_from') ? 'after_or_equal:date_from' : ''],
        ], [
            'date_from.before_or_equal' => 'From Date cannot be higher than the selected To Date.',
            'date_to.after_or_equal'    => 'To Date cannot be lower than the selected From Date.',
        ]);

        $user  = auth()->user();
        $query = Attendance::with(['batch.center', 'batch.course', 'timetable', 'submittedBy']);

        if ($user->isCenterCoordinator()) {
            $query->whereHas('batch', function ($q) use ($user) {
                $q->where('center_id', $user->center_id);
            });
        } elseif ($request->filled('center_id')) {
            $query->whereHas('batch', function ($q) use ($request) {
                $q->where('center_id', $request->center_id);
            });
        }

        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('attendance_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('attendance_date', '<=', $request->date_to);
        }

        if ($request->filled('date')) {
            $query->whereDate('attendance_date', $request->date);
        }

        return $query->orderBy('attendance_date', 'desc')->orderBy('id', 'desc');
    }

    public function index(Request $request)
    {
        $user        = auth()->user();
        $attendances = $this->buildFilteredQuery($request)->paginate(10)->withQueryString();

        $centers = Center::where('is_deleted', 0)->orderBy('center_name')->get();

        $batchesQuery = Batch::with('course')->where('is_deleted', 0)->orderBy('batch_name');
        if ($user->isCenterCoordinator()) {
            $batchesQuery->where('center_id', $user->center_id);
        }
        $batches = $batchesQuery->get();

        return view('attendance.index', compact('attendances', 'centers', 'batches'));
    }

    /**
     * Download filtered attendance history as an Excel-compatible CSV sheet.
     */
    public function exportExcel(Request $request)
    {
        $records = $this->buildFilteredQuery($request)->get();

        AuditService::log('Attendance Management', 'Export Excel', 'Exported Attendance History Excel/CSV', null, 'Attendance');

        $filename = 'attendance_history_' . date('Ymd_His') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $columns = ['Date', 'Center', 'Batch', 'Course', 'Session Topic', 'Present', 'Absent', 'Submitted By'];

        $callback = function () use ($records, $columns) {
            $file = fopen('php://output', 'w');
            // Write UTF-8 BOM so Microsoft Excel opens UTF-8 characters properly
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, $columns);

            foreach ($records as $row) {
                fputcsv($file, [
                    Carbon::parse($row->attendance_date)->format('d M Y'),
                    $row->batch->center->center_name ?? 'N/A',
                    $row->batch->batch_name ?? 'N/A',
                    $row->batch->course->course_name ?? 'N/A',
                    $row->timetable->topic_details ?? 'N/A',
                    $row->present_count,
                    $row->absent_count,
                    $row->submittedBy->name ?? 'N/A',
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Download filtered attendance history as a PDF document.
     */
    public function exportPdf(Request $request)
    {
        $records = $this->buildFilteredQuery($request)->get();

        AuditService::log('Attendance Management', 'Export PDF', 'Exported Attendance History PDF', null, 'Attendance');

        $pdfContent = $this->generateAttendancePdf($records, $request);
        $filename   = 'attendance_history_' . date('Ymd_His') . '.pdf';

        return response($pdfContent, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Content-Length'      => strlen($pdfContent),
        ]);
    }

    /**
     * Generate a clean binary PDF 1.4 document (A4 Landscape) for attendance records without external libraries.
     */
    private function generateAttendancePdf($records, Request $request): string
    {
        $escape = function (string $str): string {
            // Convert to ASCII-safe printable text for standard PDF Type1 Helvetica font
            $clean = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $str);
            if ($clean === false) {
                $clean = preg_replace('/[^\x20-\x7E]/', '', $str);
            }
            return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $clean);
        };

        // Wrap text into lines up to $maxChars characters without truncating
        $wrapText = function (string $text, int $maxChars): array {
            $text = trim(preg_replace('/\s+/', ' ', $text));
            if ($text === '') {
                return ['N/A'];
            }
            $wrapped = wordwrap($text, $maxChars, "\n", true);
            return explode("\n", $wrapped);
        };

        // Columns: # (25), Date (65), Center (210), Batch (115), Course (135), Topic (142), Present (45), Absent (45) => Total width = 782 (from x=30 to x=812)
        $cols = [
            ['label' => '#',             'x' => 30,  'w' => 25,  'max' => 4],
            ['label' => 'Date',          'x' => 55,  'w' => 65,  'max' => 12],
            ['label' => 'Center',        'x' => 120, 'w' => 210, 'max' => 44],
            ['label' => 'Batch',         'x' => 330, 'w' => 115, 'max' => 24],
            ['label' => 'Course',        'x' => 445, 'w' => 135, 'max' => 28],
            ['label' => 'Session Topic', 'x' => 580, 'w' => 142, 'max' => 30],
            ['label' => 'Present',       'x' => 722, 'w' => 45,  'max' => 8],
            ['label' => 'Absent',        'x' => 767, 'w' => 45,  'max' => 8],
        ];

        $filterParts = [];
        if ($request->filled('date_from')) {
            $filterParts[] = 'From: ' . $request->date_from;
        }
        if ($request->filled('date_to')) {
            $filterParts[] = 'To: ' . $request->date_to;
        }
        if ($request->filled('center_id')) {
            $c = Center::find($request->center_id);
            if ($c) $filterParts[] = 'Center: ' . $c->center_name;
        }
        if ($request->filled('batch_id')) {
            $b = Batch::find($request->batch_id);
            if ($b) $filterParts[] = 'Batch: ' . $b->batch_name;
        }
        $filterSummary = empty($filterParts) ? 'All Records' : implode(' | ', $filterParts);

        // Pre-calculate wrapped lines and dynamic row heights to paginate accurately
        $preparedRows = [];
        $rowIndex     = 1;
        foreach ($records as $rec) {
            $rawValues = [
                (string) $rowIndex,
                Carbon::parse($rec->attendance_date)->format('d M Y'),
                $rec->batch->center->center_name ?? 'N/A',
                $rec->batch->batch_name ?? 'N/A',
                $rec->batch->course->course_name ?? 'N/A',
                $rec->timetable->topic_details ?? 'N/A',
                (string) $rec->present_count,
                (string) $rec->absent_count,
            ];

            $wrappedCells = [];
            $maxLines     = 1;
            foreach ($cols as $i => $col) {
                $lines          = $wrapText($rawValues[$i], $col['max']);
                $wrappedCells[] = $lines;
                $maxLines       = max($maxLines, count($lines));
            }

            $rowHeight      = max(20, ($maxLines * 11) + 8);
            $preparedRows[] = [
                'index'  => $rowIndex,
                'cells'  => $wrappedCells,
                'height' => $rowHeight,
            ];
            $rowIndex++;
        }

        // Paginate rows dynamically based on available vertical space (from y=490 down to y=45)
        $pages       = [];
        $currentPage = [];
        $usedHeight  = 0;
        $maxPageH    = 440;

        foreach ($preparedRows as $pRow) {
            if (!empty($currentPage) && ($usedHeight + $pRow['height'] > $maxPageH)) {
                $pages[]     = $currentPage;
                $currentPage = [];
                $usedHeight  = 0;
            }
            $currentPage[] = $pRow;
            $usedHeight   += $pRow['height'];
        }
        if (!empty($currentPage) || empty($pages)) {
            $pages[] = $currentPage;
        }

        $pageStreams = [];
        $totalPages  = count($pages);

        foreach ($pages as $pageIdx => $pageRows) {
            $s = [];
            // Title Banner
            $s[] = "0.10 0.23 0.42 rg";
            $s[] = "30 535 782 35 re f";
            $s[] = "BT /F2 14 Tf 1 1 1 rg 40 548 Td (" . $escape("Mission Samarthya Portal - Attendance History Report") . ") Tj ET";
            $s[] = "BT /F1 9 Tf 1 1 1 rg 620 548 Td (" . $escape("Generated: " . now()->format('d M Y H:i')) . ") Tj ET";

            // Filter summary
            $s[] = "BT /F1 9 Tf 0.25 0.29 0.35 rg 30 518 Td (" . $escape("Filters: " . $filterSummary . "   |   Total Records: " . $records->count()) . ") Tj ET";

            // Table Header
            $headerY = 490;
            $s[] = "0.93 0.95 0.97 rg";
            $s[] = "30 {$headerY} 782 20 re f";
            $s[] = "0.80 0.84 0.88 RG 0.5 w";
            $s[] = "30 {$headerY} 782 20 re S";

            foreach ($cols as $col) {
                $tx = $col['x'] + 4;
                $ty = $headerY + 6;
                $s[] = "BT /F2 9 Tf 0.12 0.16 0.23 rg {$tx} {$ty} Td (" . $escape($col['label']) . ") Tj ET";
            }

            $currentTopY = $headerY;
            if (empty($pageRows)) {
                $y = $currentTopY - 20;
                $s[] = "0.85 0.88 0.91 RG 0.5 w 30 {$y} 782 20 re S";
                $s[] = "BT /F1 9 Tf 0.4 0.45 0.52 rg 360 " . ($y + 6) . " Td (" . $escape("No attendance records found.") . ") Tj ET";
            } else {
                foreach ($pageRows as $pRow) {
                    $rowH        = $pRow['height'];
                    $rowBottomY  = $currentTopY - $rowH;

                    if ($pRow['index'] % 2 === 0) {
                        $s[] = "0.98 0.99 1.00 rg 30 {$rowBottomY} 782 {$rowH} re f";
                    }
                    $s[] = "0.88 0.91 0.94 RG 0.5 w 30 {$rowBottomY} 782 {$rowH} re S";

                    foreach ($cols as $i => $col) {
                        $tx    = $col['x'] + 4;
                        $lines = $pRow['cells'][$i];
                        foreach ($lines as $lineIdx => $lineText) {
                            $ty  = $currentTopY - 12 - ($lineIdx * 11);
                            $s[] = "BT /F1 8.5 Tf 0.12 0.16 0.23 rg {$tx} {$ty} Td (" . $escape($lineText) . ") Tj ET";
                        }
                    }

                    $currentTopY = $rowBottomY;
                }
            }

            // Footer
            $pageNum = $pageIdx + 1;
            $s[] = "BT /F1 8 Tf 0.4 0.45 0.52 rg 380 20 Td (" . $escape("Page {$pageNum} of {$totalPages}") . ") Tj ET";

            $pageStreams[] = implode("\n", $s);
        }

        // Assemble valid PDF objects
        // Object 1: Catalog, Object 2: Pages, Object 3: Font Helvetica (/F1), Object 4: Font Helvetica-Bold (/F2)
        $objects = [];
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
        $objects[3] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
        $objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>";

        $pageObjIds = [];
        $nextId     = 5;

        foreach ($pageStreams as $stream) {
            $pageId    = $nextId++;
            $contentId = $nextId++;
            $pageObjIds[] = "{$pageId} 0 R";

            $len = strlen($stream);
            $objects[$contentId] = "<< /Length {$len} >>\nstream\n{$stream}\nendstream";
            $objects[$pageId]    = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents {$contentId} 0 R >>";
        }

        $kidsList   = implode(' ', $pageObjIds);
        $pageCount  = count($pageObjIds);
        $objects[2] = "<< /Type /Pages /Kids [ {$kidsList} ] /Count {$pageCount} >>";

        ksort($objects);

        $pdf     = "%PDF-1.4\n";
        $offsets = [0 => 0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $maxObj     = count($objects) + 1;
        $pdf .= "xref\n0 {$maxObj}\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i < $maxObj; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$maxObj} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    public function selectSession()
    {
        if (!auth()->user()->isCenterCoordinator()) {
            abort(403, 'Only Center Coordinators can submit attendance.');
        }

        $center_id = auth()->user()->center_id;

        // Find today's approved sessions for this center
        $today = Carbon::today()->toDateString();

        $sessions = Timetable::with(['batch.course'])
            ->where('center_id', $center_id)
            ->where('date', $today)
            ->where('status', 'Approved')
            ->get();

        // Find which sessions already have attendance marked
        $markedSessionIds = Attendance::whereIn('timetable_id', $sessions->pluck('id'))
            ->pluck('timetable_id')
            ->toArray();

        return view('attendance.select_session', compact('sessions', 'markedSessionIds', 'today'));
    }

    public function create(Timetable $timetable)
    {
        if (!auth()->user()->isCenterCoordinator() || $timetable->center_id !== auth()->user()->center_id) {
            abort(403);
        }

        if ($timetable->status !== 'Approved') {
            return redirect()->route('attendance.select-session')->with('error', 'Attendance can only be marked for approved sessions.');
        }

        if ($timetable->date !== Carbon::today()->toDateString()) {
            if (Carbon::parse($timetable->date)->isFuture()) {
                return redirect()->route('attendance.select-session')->with('error', 'Cannot mark attendance for future sessions.');
            }
        }

        // Check if attendance already exists
        $exists = Attendance::where('timetable_id', $timetable->id)->exists();
        if ($exists) {
            return redirect()->route('attendance.select-session')->with('error', 'Attendance has already been marked for this session.');
        }

        $batch = $timetable->batch;

        // Get active enrollments for this batch
        $enrollments = \App\Models\Enrollment::with('participant')
            ->where('batch_id', $batch->id)
            ->whereIn('status', ['Enrolled', 'Ongoing'])
            ->get();

        return view('attendance.create', compact('timetable', 'batch', 'enrollments'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isCenterCoordinator()) {
            abort(403);
        }

        $request->validate([
            'timetable_id' => 'required|exists:timetables,id',
            'batch_id'     => 'required|exists:batches,id',
            'photo_data'   => 'required|string',
            'attendance'   => 'nullable|array',
            'attendance.*' => 'boolean',
        ]);

        $timetable = Timetable::findOrFail($request->timetable_id);

        if (Attendance::where('timetable_id', $timetable->id)->exists()) {
            return back()->with('error', 'Attendance already submitted for this session.');
        }

        // Process Base64 Image
        $photoData = $request->photo_data;
        if (preg_match('/^data:image\/(\w+);base64,/', $photoData, $type)) {
            $photoData = substr($photoData, strpos($photoData, ',') + 1);
            $type      = strtolower($type[1]);

            if (!in_array($type, ['jpg', 'jpeg', 'png'])) {
                return back()->withErrors(['photo_data' => 'invalid image type'])->withInput();
            }

            $photoData = base64_decode($photoData);
            if ($photoData === false) {
                return back()->withErrors(['photo_data' => 'base64_decode failed'])->withInput();
            }
        } else {
            return back()->withErrors(['photo_data' => 'did not match data URI with image data'])->withInput();
        }

        $fileName = 'attendance/' . Str::uuid() . '.' . $type;
        Storage::disk('public')->put($fileName, $photoData);

        $presentParticipantIds = $request->input('attendance', []);

        // Get all currently enrolled participants in this batch
        $enrollments = \App\Models\Enrollment::where('batch_id', $request->batch_id)
            ->whereIn('status', ['Enrolled', 'Ongoing'])
            ->get();

        $presentCount = 0;
        $absentCount  = 0;

        $attendance = Attendance::create([
            'batch_id'        => $request->batch_id,
            'timetable_id'    => $timetable->id,
            'attendance_date' => $timetable->date,
            'present_count'   => 0,
            'absent_count'    => 0,
            'photograph_path' => $fileName,
            'submitted_by'    => auth()->id(),
        ]);

        foreach ($enrollments as $enrollment) {
            $isPresent = isset($presentParticipantIds[$enrollment->participant_id]) ? true : false;

            if ($isPresent) {
                $presentCount++;
            } else {
                $absentCount++;
            }

            AttendanceRecord::create([
                'attendance_id'  => $attendance->id,
                'participant_id' => $enrollment->participant_id,
                'is_present'     => $isPresent,
            ]);
        }

        $attendance->update([
            'present_count' => $presentCount,
            'absent_count'  => $absentCount,
        ]);

        return redirect()->route('attendance.index')->with('success', 'Attendance submitted successfully.');
    }

    public function show(Attendance $attendance)
    {
        $attendance->load(['batch.course', 'batch.center', 'timetable', 'submittedBy', 'records.participant']);
        return view('attendance.show', compact('attendance'));
    }

    public function destroy(Attendance $attendance)
    {
        if (!auth()->user()->isDistrictAdmin()) {
            abort(403, 'Only District Admins can permanently delete attendance records.');
        }

        $attendanceId   = $attendance->id;
        $attendanceDate = Carbon::parse($attendance->attendance_date)->format('d M Y');
        $batchName      = $attendance->batch->batch_name ?? 'N/A';

        \Illuminate\Support\Facades\DB::transaction(function () use ($attendance, $attendanceId, $attendanceDate, $batchName) {
            if ($attendance->photograph_path && Storage::disk('public')->exists($attendance->photograph_path)) {
                Storage::disk('public')->delete($attendance->photograph_path);
            }

            AttendanceRecord::where('attendance_id', $attendanceId)->delete();
            $attendance->delete();

            AuditService::log(
                'Attendance Management',
                'Attendance Permanently Deleted',
                "Permanently deleted attendance record (Date: {$attendanceDate}, Batch: '{$batchName}')",
                $attendanceId,
                'Attendance'
            );
        });

        return redirect()->route('attendance.index')
            ->with('success', "Attendance record for '{$batchName}' on {$attendanceDate} has been permanently deleted from the database.");
    }
}
