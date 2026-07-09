<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use App\Models\Batch;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index(Request $request)
    {
        // For Coordinator, only show their center's batches and timetables
        // For District Admin, they can filter by center/batch to view calendar
        
        $user = auth()->user();
        
        if ($user->hasRole('center_coordinator')) {
            $center_id = $user->coordinatorProfile->center_id;
            $batches = Batch::where('center_id', $center_id)->get();
            $timetables = Timetable::where('center_id', $center_id)->get();
        } else {
            // Admin logic
            $batches = Batch::all();
            $timetables = Timetable::all();
        }

        return view('timetables.index', compact('batches', 'timetables'));
    }

    public function store(Request $request)
    {
        // Validation logic for creating a draft
        
        $user = auth()->user();
        
        $data = $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'date' => 'required|date',
            'topic_details' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'mode' => 'required|in:Offline,Online',
            'meeting_link' => 'nullable|url'
        ]);

        $data['center_id'] = $user->coordinatorProfile->center_id;
        $data['status'] = 'Draft';

        Timetable::create($data);

        return redirect()->back()->with('success', 'Timetable draft added successfully.');
    }

    public function update(Request $request, Timetable $timetable)
    {
        if ($timetable->status !== 'Draft' && $timetable->status !== 'Rejected') {
            return back()->with('error', 'Cannot edit submitted timetable.');
        }

        $data = $request->validate([
            'date' => 'required|date',
            'topic_details' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'mode' => 'required|in:Offline,Online',
            'meeting_link' => 'nullable|url'
        ]);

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

    public function submit(Timetable $timetable)
    {
        if ($timetable->status !== 'Draft' && $timetable->status !== 'Rejected') {
            return back()->with('error', 'Invalid status for submission.');
        }

        $timetable->update(['status' => 'Submitted']);
        
        // TODO: Generate Approval Request, Notify Admin
        
        return redirect()->back()->with('success', 'Timetable submitted for approval.');
    }

    public function approve(Request $request, Timetable $timetable)
    {
        $timetable->update(['status' => 'Approved']);
        // TODO: Notify Coordinator
        return redirect()->back()->with('success', 'Timetable approved.');
    }

    public function reject(Request $request, Timetable $timetable)
    {
        $request->validate(['remarks' => 'required|string']);
        $timetable->update(['status' => 'Rejected']);
        // TODO: Store remarks, Notify Coordinator
        return redirect()->back()->with('success', 'Timetable rejected.');
    }
}
