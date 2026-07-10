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
            // Initial submission approved → mark session as Approved
            Timetable::where('id', $approval->reference_id)->update(['status' => 'Approved']);
        } elseif ($approval->type === 'timetable_edit') {
            // Edit request approved → revert session to Draft so coordinator can edit
            Timetable::where('id', $approval->reference_id)->update(['status' => 'Draft']);
        }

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
        }

        return back()->with('success', 'Request rejected.');
    }
}
