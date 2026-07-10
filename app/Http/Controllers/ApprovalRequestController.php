<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRequest;
use App\Models\Timetable;
use Illuminate\Http\Request;

class ApprovalRequestController extends Controller
{
    public function index()
    {
        $requests = ApprovalRequest::with(['center', 'timetable.batch.course', 'participant'])->latest()->get();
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
            $msg = 'Your timetable submission has been approved.';
        } elseif ($approval->type === 'timetable_edit') {
            Timetable::where('id', $approval->reference_id)->update(['status' => 'Draft']);
            $msg = 'Your request to edit the timetable has been approved. The session is now back in Draft status.';
        } elseif ($approval->type === 'participant') {
            \App\Models\Participant::where('id', $approval->reference_id)->update(['registration_status' => 'Approved']);
            $msg = 'Participant registration has been approved.';
        } elseif ($approval->type === 'participant_edit') {
            \App\Models\Participant::where('id', $approval->reference_id)->update(['registration_status' => 'Draft']);
            $msg = 'Your request to edit the participant profile has been approved. The profile is now back in Draft status.';
        }

        $this->notifyCenterAdmin($approval->center_id, 'Request Approved', $msg ?? 'Your request has been approved.', 'success', 'approval', $approval->id);

        return back()->with('success', 'Request approved successfully.');
    }

    public function reject(Request $request, ApprovalRequest $approval)
    {
        $request->validate(['remarks' => 'required|string']);

        if ($approval->status !== 'Pending') {
            return back()->with('error', 'Request is already processed.');
        }

        $approval->update([
            'status' => 'Rejected',
            'remarks' => $request->remarks
        ]);

        if ($approval->type === 'timetable') {
            Timetable::where('id', $approval->reference_id)->update(['status' => 'Rejected']);
        } elseif ($approval->type === 'participant') {
            \App\Models\Participant::where('id', $approval->reference_id)->update(['registration_status' => 'Rejected']);
        }

        $msg = "Your request was rejected. Reason: " . $request->remarks;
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
