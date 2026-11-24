<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Batch;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // District Admins can't enroll directly in this view, maybe they can just view?
        // Let's restrict to Center Coordinators for now
        if (!$user->isCenterCoordinator()) {
            abort(403, 'Only Center Coordinators can manage enrollments.');
        }
        
        $batches = Batch::where('center_id', $user->center_id)
            ->whereIn('status', ['draft', 'active'])
            ->withCount('enrollments')
            ->get();
            
        $selectedBatchId = $request->query('batch_id');
        $selectedBatch = null;
        $enrolledParticipants = [];
        $eligibleParticipants = [];
        
        if ($selectedBatchId) {
            $selectedBatch = Batch::with('course')->where('center_id', $user->center_id)->findOrFail($selectedBatchId);
            
            $enrolledParticipants = Enrollment::where('batch_id', $selectedBatchId)
                ->with('participant')
                ->get()
                ->pluck('participant', 'id'); // We need enrollment ID to remove them later, so let's pass enrollments instead of just participants
                
            $enrollments = Enrollment::where('batch_id', $selectedBatchId)->with('participant')->paginate(10)->withQueryString();
            
            // Eligible participants: Approved status, not in THIS batch.
            $eligibleParticipants = Participant::where('center_id', $user->center_id)
                ->where('registration_status', 'Approved')
                ->whereDoesntHave('enrollments', function($q) use ($selectedBatch) {
                    $q->where('batch_id', $selectedBatch->id);
                })
                ->get();
        } else {
            $enrollments = [];
        }
        
        return view('enrollments.index', compact('batches', 'selectedBatch', 'enrollments', 'eligibleParticipants'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'participant_ids' => 'required|array',
            'participant_ids.*' => 'exists:participants,id'
        ]);
        
        $batch = Batch::where('center_id', auth()->user()->center_id)->findOrFail($request->batch_id);
        
        $currentCount = $batch->enrollments()->count();
        $addCount = count($request->participant_ids);
        $maxCapacity = Batch::getMaxCapacity();
        $maxCapacity = Batch::getMaxCapacity();
        
        if ($currentCount + $addCount > $maxCapacity) {
            return back()->with('error', "Cannot enroll. Maximum batch capacity is {$maxCapacity} participants. You can only add " . max(0, $maxCapacity - $currentCount) . ' more.');
        }
        
        foreach ($request->participant_ids as $pid) {
            Enrollment::firstOrCreate([
                'participant_id' => $pid,
                'batch_id' => $batch->id
            ]);
        }
        
        return back()->with('success', 'Participants enrolled successfully.');
    }
    
    public function destroy(Enrollment $enrollment)
    {
        $batch = $enrollment->batch;
        if ($batch->center_id !== auth()->user()->center_id) {
            abort(403);
        }
        
        if ($batch->status !== 'draft') {
            return back()->with('error', 'You can only remove participants from draft batches.');
        }
        
        $enrollment->delete();
        
        return back()->with('success', 'Participant removed from batch.');
    }
}
