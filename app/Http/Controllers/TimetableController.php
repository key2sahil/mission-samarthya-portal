<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TimetableController extends Controller
{
    public function index(Request $request)
    {
        // For Coordinator, only show their center's active batches and timetables
        // For District Admin, show active batches and timetables
        $user = auth()->user();

        if ($user->isCenterCoordinator()) {
            $center_id = $user->center_id;
            $batches = Batch::with('course')
                ->where('center_id', $center_id)
                ->where('is_deleted', 0)
                ->where('status', 'active')
                ->orderBy('batch_name')
                ->get();
            $timetables = Timetable::with('batch')->where('center_id', $center_id)->get();
        } else {
            $batches = Batch::with('course')
                ->where('is_deleted', 0)
                ->where('status', 'active')
                ->orderBy('batch_name')
                ->get();
            $timetables = Timetable::with('batch')->get();
        }

        return view('timetables.index', compact('batches', 'timetables'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'batch_id'      => 'required|exists:batches,id',
            'date'          => 'required|date',
            'topic_details' => 'required|string|max:255',
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i|after:start_time',
            'mode'          => 'required|in:Offline,Online',
            'meeting_link'  => 'nullable|required_if:mode,Online|url',
        ], [
            'meeting_link.required_if' => 'The meeting link is compulsory when the session mode is Online.',
        ]);

        $batch = Batch::where('id', $request->batch_id)
            ->where('is_deleted', 0)
            ->first();

        if (! $batch || ($user->isCenterCoordinator() && (int) $batch->center_id !== (int) $user->center_id)) {
            throw ValidationException::withMessages([
                'batch_id' => 'Invalid batch selected.',
            ]);
        }

        if (! $batch->isActive()) {
            throw ValidationException::withMessages([
                'batch_id' => 'Only activated batches are allowed. Draft or non-active batches cannot have timetable sessions.',
            ]);
        }

        $startDate = $batch->start_date->format('Y-m-d');
        $endDate   = $batch->end_date->format('Y-m-d');

        if ($request->date < $startDate || $request->date > $endDate) {
            throw ValidationException::withMessages([
                'date' => "The date must be within the selected batch schedule ({$batch->start_date->format('d M Y')} to {$batch->end_date->format('d M Y')}).",
            ]);
        }

        $data['center_id'] = $user->center_id;
        $data['status']    = 'Draft';

        // Overlap check
        $overlapping = Timetable::where('center_id', $user->center_id)
            ->where('date', $data['date'])
            ->where(function ($query) use ($data) {
                $query->where('start_time', '<', $data['end_time'])
                      ->where('end_time', '>', $data['start_time']);
            })
            ->exists();

        if ($overlapping) {
            throw ValidationException::withMessages([
                'modal_error' => 'The selected time slot overlaps with an existing session at your center. Please choose a different time.',
            ]);
        }

        Timetable::create($data);

        return redirect()->back()->with('success', 'Timetable draft added successfully.');
    }

    public function update(Request $request, Timetable $timetable)
    {
        if ($timetable->status !== 'Draft' && $timetable->status !== 'Rejected') {
            return back()->with('error', 'Cannot edit submitted timetable.');
        }

        $data = $request->validate([
            'date'          => 'required|date',
            'topic_details' => 'required|string|max:255',
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i|after:start_time',
            'mode'          => 'required|in:Offline,Online',
            'meeting_link'  => 'nullable|required_if:mode,Online|url',
        ], [
            'meeting_link.required_if' => 'The meeting link is compulsory when the session mode is Online.',
        ]);

        $batch = $timetable->batch;

        if (! $batch || ! $batch->isActive()) {
            throw ValidationException::withMessages([
                'modal_error' => 'Timetable sessions can only be updated for active batches.',
            ]);
        }

        $startDate = $batch->start_date->format('Y-m-d');
        $endDate   = $batch->end_date->format('Y-m-d');

        if ($request->date < $startDate || $request->date > $endDate) {
            throw ValidationException::withMessages([
                'date' => "The date must be within the batch schedule ({$batch->start_date->format('d M Y')} to {$batch->end_date->format('d M Y')}).",
            ]);
        }

        // Overlap check
        $overlapping = Timetable::where('center_id', $timetable->center_id)
            ->where('date', $data['date'])
            ->where('id', '!=', $timetable->id)
            ->where(function ($query) use ($data) {
                $query->where('start_time', '<', $data['end_time'])
                      ->where('end_time', '>', $data['start_time']);
            })
            ->exists();

        if ($overlapping) {
            throw ValidationException::withMessages([
                'modal_error' => 'The selected time slot overlaps with an existing session at your center. Please choose a different time.',
            ]);
        }

        $timetable->update($data);
        return redirect()->back()->with('success', 'Timetable updated successfully.');
    }

    public function destroy(Timetable $timetable)
    {
        if ($timetable->status !== 'Draft') {
            return back()->with('error', 'Only drafts can be deleted.');
        }

        $timetable->delete();
        return redirect()->back()->with('success', 'Timetable deleted successfully.');
    }

    public function exportTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="timetable_template.csv"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Date (YYYY-MM-DD)', 'Topic Details', 'Start Time (HH:MM)', 'End Time (HH:MM)', 'Mode (Offline/Online)', 'Meeting Link']);
            fputcsv($file, [date('Y-m-d', strtotime('+1 day')), 'Introduction to Topic', '10:00', '12:00', 'Offline', '']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'file'     => 'required|mimes:csv,txt',
        ]);

        $user      = auth()->user();
        $batch_id  = $request->batch_id;
        $center_id = $user->center_id;

        $batch = Batch::where('id', $batch_id)
            ->where('is_deleted', 0)
            ->first();

        if (! $batch || ($user->isCenterCoordinator() && (int) $batch->center_id !== (int) $center_id)) {
            throw ValidationException::withMessages([
                'batch_id' => 'Invalid batch selected.',
            ]);
        }

        if (! $batch->isActive()) {
            throw ValidationException::withMessages([
                'batch_id' => 'Only activated batches are allowed. Draft batches cannot have timetable sessions.',
            ]);
        }

        $file   = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');
        $header = true;

        $count   = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            if ($header) {
                $header = false;
                continue;
            }

            if (count($row) < 5 || empty($row[0])) continue;

            $date = date('Y-m-d', strtotime($row[0]));

            // Check if date is within batch bounds
            if ($date < $batch->start_date->format('Y-m-d') || $date > $batch->end_date->format('Y-m-d')) {
                $skipped++;
                continue;
            }

            // Check for overlap
            $start_time = date('H:i', strtotime($row[2]));
            $end_time   = date('H:i', strtotime($row[3]));

            $overlapping = Timetable::where('center_id', $center_id)
                ->where('date', $date)
                ->where(function ($query) use ($start_time, $end_time) {
                    $query->where('start_time', '<', $end_time)
                          ->where('end_time', '>', $start_time);
                })
                ->exists();

            if ($overlapping) {
                $skipped++;
                continue;
            }

            $mode = ucfirst(strtolower($row[4]));
            if (!in_array($mode, ['Offline', 'Online'])) {
                $mode = 'Offline';
            }

            $meetingLink = isset($row[5]) ? trim($row[5]) : null;
            if ($mode === 'Online' && (empty($meetingLink) || !filter_var($meetingLink, FILTER_VALIDATE_URL))) {
                $skipped++;
                continue;
            }

            Timetable::create([
                'batch_id'      => $batch_id,
                'center_id'     => $center_id,
                'date'          => $date,
                'topic_details' => $row[1],
                'start_time'    => $start_time,
                'end_time'      => $end_time,
                'mode'          => $mode,
                'meeting_link'  => $meetingLink ?: null,
                'status'        => 'Draft',
            ]);

            $count++;
        }
        fclose($handle);

        $message = "Successfully imported $count sessions.";
        if ($skipped > 0) {
            $message .= " Skipped $skipped sessions due to overlap or invalid dates.";
        }

        return redirect()->back()->with('success', $message);
    }

    public function submit(Timetable $timetable)
    {
        if ($timetable->status !== 'Draft' && $timetable->status !== 'Rejected') {
            return back()->with('error', 'Invalid status for submission.');
        }

        $timetable->update(['status' => 'Submitted']);

        $approval = \App\Models\ApprovalRequest::create([
            'center_id'    => $timetable->center_id,
            'type'         => 'timetable',
            'reference_id' => $timetable->id,
            'status'       => 'Pending',
        ]);

        \App\Services\NotificationService::notifyDistrictAdmins(
            'New Timetable Submitted',
            "Center {$timetable->center->center_name} has submitted a timetable session for approval.",
            'info',
            'approval',
            $approval->id
        );

        return redirect()->back()->with('success', 'Timetable submitted for approval.');
    }

    public function requestEdit(Timetable $timetable)
    {
        if ($timetable->center_id !== auth()->user()->center_id) {
            abort(403);
        }

        if ($timetable->status !== 'Submitted' && $timetable->status !== 'Approved') {
            return back()->with('error', 'You can only request edit access for submitted or approved sessions.');
        }

        // Prevent duplicate requests
        $existingRequest = \App\Models\ApprovalRequest::where('type', 'timetable_edit')
            ->where('reference_id', $timetable->id)
            ->where('status', 'Pending')
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'An edit request is already pending for this timetable.');
        }

        $approval = \App\Models\ApprovalRequest::create([
            'center_id'    => $timetable->center_id,
            'type'         => 'timetable_edit',
            'reference_id' => $timetable->id,
            'status'       => 'Pending',
        ]);

        \App\Services\NotificationService::notifyDistrictAdmins(
            'Timetable Edit Requested',
            "Center {$timetable->center->center_name} has requested permission to edit a timetable session.",
            'warning',
            'approval',
            $approval->id
        );

        return back()->with('success', 'Edit request sent to District Admin.');
    }

    public function approve(Request $request, Timetable $timetable)
    {
        $approval = \App\Models\ApprovalRequest::where('reference_id', $timetable->id)
            ->whereIn('type', ['timetable', 'timetable_edit'])
            ->where('status', 'Pending')
            ->latest()
            ->first();

        if ($approval && $approval->type === 'timetable_edit') {
            $timetable->update(['status' => 'Draft']);
        } else {
            $timetable->update(['status' => 'Approved']);
        }

        if ($approval) {
            $approval->update(['status' => 'Approved']);
        }

        return redirect()->back()->with('success', 'Request approved.');
    }

    public function reject(Request $request, Timetable $timetable)
    {
        $request->validate(['remarks' => 'required|string']);
        $timetable->update(['status' => 'Rejected']);
        return redirect()->back()->with('success', 'Timetable rejected.');
    }
}
