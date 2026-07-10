<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\Batch;
use App\Models\Timetable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\NotificationService;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with(['batch.center', 'batch.course', 'timetable', 'submittedBy']);

        if (auth()->user()->isCenterCoordinator()) {
            $query->whereHas('batch', function($q) {
                $q->where('center_id', auth()->user()->center_id);
            });
        }

        if ($request->has('date') && $request->date) {
            $query->where('attendance_date', $request->date);
        }

        $attendances = $query->orderBy('attendance_date', 'desc')->paginate(10)->withQueryString();

        return view('attendance.index', compact('attendances'));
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
            // Strictly enforce today's attendance only? For now, allow it, but best practice is today only.
            // Let's enforce it to be on or before today.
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
            'batch_id' => 'required|exists:batches,id',
            'photo_data' => 'required|string',
            'attendance' => 'nullable|array',
            'attendance.*' => 'boolean'
        ]);

        $timetable = Timetable::findOrFail($request->timetable_id);
        
        if (Attendance::where('timetable_id', $timetable->id)->exists()) {
            return back()->with('error', 'Attendance already submitted for this session.');
        }

        // Process Base64 Image
        $photoData = $request->photo_data;
        if (preg_match('/^data:image\/(\w+);base64,/', $photoData, $type)) {
            $photoData = substr($photoData, strpos($photoData, ',') + 1);
            $type = strtolower($type[1]);

            if (!in_array($type, [ 'jpg', 'jpeg', 'png' ])) {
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
        $absentCount = 0;

        $attendance = Attendance::create([
            'batch_id' => $request->batch_id,
            'timetable_id' => $timetable->id,
            'attendance_date' => $timetable->date,
            'present_count' => 0, // We will update this
            'absent_count' => 0,  // We will update this
            'photograph_path' => $fileName,
            'submitted_by' => auth()->id(),
        ]);

        foreach ($enrollments as $enrollment) {
            $isPresent = isset($presentParticipantIds[$enrollment->participant_id]) ? true : false;
            
            if ($isPresent) {
                $presentCount++;
            } else {
                $absentCount++;
            }

            AttendanceRecord::create([
                'attendance_id' => $attendance->id,
                'participant_id' => $enrollment->participant_id,
                'is_present' => $isPresent
            ]);
        }
        
        $attendance->update([
            'present_count' => $presentCount,
            'absent_count' => $absentCount
        ]);

        return redirect()->route('attendance.index')->with('success', 'Attendance submitted successfully.');
    }

    public function show(Attendance $attendance)
    {
        $attendance->load(['batch.course', 'batch.center', 'timetable', 'submittedBy', 'records.participant']);
        return view('attendance.show', compact('attendance'));
    }
}
