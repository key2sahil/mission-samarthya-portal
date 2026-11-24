<?php

namespace App\Http\Controllers;

use App\Http\Requests\BatchRequest;
use App\Models\Batch;
use App\Models\Course;
use App\Services\BatchService;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    public function __construct(protected BatchService $batchService) {}

    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Batch::with(['center', 'course'])
            ->where('is_deleted', 0)
            ->orderByDesc('created_at');

        // Coordinators can only see their own center's batches
        if ($user->isCenterCoordinator()) {
            $query->where('center_id', $user->center_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('batch_name', 'like', "%{$request->search}%");
        }

        $batches = $query->paginate(20)->withQueryString();

        return view('batches.index', compact('batches'));
    }

    public function create()
    {
        $courses = Course::where('is_deleted', 0)->where('status', 'active')->orderBy('course_name')->get();
        return view('batches.create', compact('courses'));
    }

    public function store(BatchRequest $request)
    {
        $user = auth()->user();

        if (! $user->center_id) {
            return back()->with('error', 'You are not assigned to any center.');
        }

        $batch = $this->batchService->create($request->validated(), $user->center_id);

        return redirect()->route('batches.show', $batch)
            ->with('success', "Batch '{$batch->batch_name}' created successfully.");
    }

    public function show(Batch $batch)
    {
        $this->authorizeCenter($batch);
        $batch->load('course', 'center');
        return view('batches.show', compact('batch'));
    }

    public function edit(Batch $batch)
    {
        $this->authorizeCenter($batch);

        if (! $batch->isDraft()) {
            return back()->with('error', 'Only draft batches can be edited.');
        }

        $courses = Course::where('is_deleted', 0)->where('status', 'active')->orderBy('course_name')->get();
        return view('batches.edit', compact('batch', 'courses'));
    }

    public function update(BatchRequest $request, Batch $batch)
    {
        $this->authorizeCenter($batch);

        if (! $batch->isDraft()) {
            return back()->with('error', 'Only draft batches can be edited.');
        }

        $this->batchService->update($batch, $request->validated());

        return redirect()->route('batches.show', $batch)
            ->with('success', 'Batch updated successfully.');
    }

    public function activate(Batch $batch)
    {
        $this->authorizeCenter($batch);

        if (! $batch->isDraft()) {
            return back()->with('error', 'Only draft batches can be activated.');
        }

        if ($batch->enrollments()->count() === 0) {
            return back()->with('error', 'Cannot activate a batch with zero participants. Please enroll participants first.');
        }

        $this->batchService->activate($batch);

        if (auth()->user()->isCenterCoordinator()) {
            \App\Services\NotificationService::notifyDistrictAdmins(
                'Batch Activated',
                "Center {$batch->center->center_name} has activated batch {$batch->batch_name}.",
                'success',
                'batch',
                $batch->id
            );
        }

        return back()->with('success', "Batch '{$batch->batch_name}' has been activated.");
    }

    public function destroy(Batch $batch)
    {
        if (! auth()->user()->isDistrictAdmin()) {
            abort(403, 'Only District Admins can permanently delete batches.');
        }

        $batchName = $batch->batch_name;
        $this->batchService->permanentDelete($batch);

        return redirect()->route('batches.index')
            ->with('success', "Batch '{$batchName}' has been permanently deleted from the database.");
    }

    public function updateMaxCapacity(Request $request)
    {
        if (! auth()->user()->isDistrictAdmin()) {
            abort(403, 'Only District Admins can change the maximum batch capacity.');
        }

        $validated = $request->validate([
            'max_capacity' => ['required', 'integer', 'min:' . Batch::MIN_MAX_CAPACITY],
        ], [
            'max_capacity.min' => 'The maximum allowed participants per batch must be at least ' . Batch::MIN_MAX_CAPACITY . '.',
        ]);

        $newLimit = (int) $validated['max_capacity'];
        Batch::setMaxCapacity($newLimit);

        \App\Services\AuditService::log(
            'Batch Management',
            'Max Batch Capacity Updated',
            "Updated maximum allowed participants per batch to {$newLimit}",
            null,
            'Batch'
        );

        return back()->with('success', "Maximum allowed participants per batch has been updated to {$newLimit}.");
    }

    public function complete(Batch $batch)
    {
        $this->authorizeCenter($batch);

        if (! $batch->isDueForCompletion()) {
            return back()->with('error', 'Only batches due for completion can be completed.');
        }

        $this->batchService->complete($batch);

        if (auth()->user()->isCenterCoordinator()) {
            \App\Services\NotificationService::notifyDistrictAdmins(
                'Batch Completed',
                "Center {$batch->center->center_name} has completed batch {$batch->batch_name}.",
                'success',
                'batch',
                $batch->id
            );
        }

        return back()->with('success', "Batch '{$batch->batch_name}' has been marked as completed.");
    }

    /**
     * Ensure coordinators can only access their own center's batches.
     */
    private function authorizeCenter(Batch $batch): void
    {
        $user = auth()->user();

        if ($user->isCenterCoordinator() && $batch->center_id !== $user->center_id) {
            abort(403);
        }
    }
}
