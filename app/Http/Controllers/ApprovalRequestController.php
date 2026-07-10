<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRequest;
use App\Models\Timetable;
use Illuminate\Http\Request;

class ApprovalRequestController extends Controller
{
    public function index()
    {
        $requests = ApprovalRequest::with(['center', 'timetable.batch.course', 'participant'])->orderByDesc('updated_at')->paginate(10);
        return view('approvals.index', compact('requests'));
    }

    public function approve(Request $request, ApprovalRequest $approval)
    {
        if ($approval->status !== 'Pending') {
            return back()->with('error', 'Request is already processed.');
        }

        $approval->update(['status' => 'Approved']);

        if ($approval->type === 'timetable') {
            Timetable::where('id', $approval->reference_id)->update(['status' => 'Approved']);
            $date = $approval->timetable ? \Carbon\Carbon::parse($approval->timetable->session_date)->format('d M Y') : '';
            $msg = "Your timetable submission for {$date} has been approved.";
        } elseif ($approval->type === 'timetable_edit') {
            Timetable::where('id', $approval->reference_id)->update(['status' => 'Draft']);
            $date = $approval->timetable ? \Carbon\Carbon::parse($approval->timetable->session_date)->format('d M Y') : '';
            $msg = "Your request to edit the timetable for {$date} has been approved. The session is now back in Draft status.";
        } elseif ($approval->type === 'participant') {
            \App\Models\Participant::where('id', $approval->reference_id)->update(['registration_status' => 'Approved']);
            $name = $approval->participant ? $approval->participant->name : '';
            $msg = "Participant registration for '{$name}' has been approved.";
        } elseif ($approval->type === 'participant_edit') {
            \App\Models\Participant::where('id', $approval->reference_id)->update(['registration_status' => 'Draft']);
            $name = $approval->participant ? $approval->participant->name : '';
            $msg = "Your request to edit the participant '{$name}' has been approved. The profile is now back in Draft status.";
        }

        $this->notifyCenterAdmin($approval->center_id, 'Request Approved', $msg ?? 'Your request has been approved.', 'success', 'approval', $approval->id);

        return back()->with('success', 'Request approved successfully.');
    }

    public function reject(Request $request, ApprovalRequest $approval)
    {
        $request->validate(['remarks' => 'required|string']);

        if ($approval->status !== 'Pending') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'modal_error' => 'Request is already processed.'
            ]);
        }

        $approval->update([
            'status' => 'Rejected',
            'remarks' => $request->remarks
        ]);

        if ($approval->type === 'timetable') {
            Timetable::where('id', $approval->reference_id)->update(['status' => 'Rejected']);
            $date = $approval->timetable ? \Carbon\Carbon::parse($approval->timetable->session_date)->format('d M Y') : '';
            $msg = "Your timetable submission for {$date} was rejected. Reason: " . $request->remarks;
        } elseif ($approval->type === 'timetable_edit') {
            $date = $approval->timetable ? \Carbon\Carbon::parse($approval->timetable->session_date)->format('d M Y') : '';
            $msg = "Your request to edit the timetable for {$date} was rejected. Reason: " . $request->remarks;
        } elseif ($approval->type === 'participant') {
            \App\Models\Participant::where('id', $approval->reference_id)->update(['registration_status' => 'Rejected']);
            $name = $approval->participant ? $approval->participant->name : '';
            $msg = "Your participant registration for '{$name}' was rejected. Reason: " . $request->remarks;
        } elseif ($approval->type === 'participant_edit') {
            $name = $approval->participant ? $approval->participant->name : '';
            $msg = "Your request to edit the participant '{$name}' was rejected. Reason: " . $request->remarks;
        } else {
            $msg = "Your request was rejected. Reason: " . $request->remarks;
        }

        $this->notifyCenterAdmin($approval->center_id, 'Request Rejected', $msg, 'danger', 'approval', $approval->id);

        return back()->with('success', 'Request rejected.');
    }

    private function notifyCenterAdmin($center_id, $title, $message, $type, $module, $record_id = null)
    {
        $coordinator = \App\Models\User::where('center_id', $center_id)->where('role', 'center_coordinator')->where('status', 'active')->first();
        if ($coordinator) {
            \App\Models\Notification::create([
                'user_id' => $coordinator->id,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'module' => $module,
                'record_id' => $record_id,
                'is_read' => false
            ]);
        }
    }
}
