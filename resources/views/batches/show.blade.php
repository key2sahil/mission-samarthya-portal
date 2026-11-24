@extends('layouts.app')
@section('title', $batch->batch_name)

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-collection me-2"></i>{{ $batch->batch_name }}</h1>
        <p><a href="{{ route('batches.index') }}" class="text-muted">Batches</a> / Details</p>
    </div>
    <div class="d-flex gap-2">
        @if($batch->isDraft())
            <a href="{{ route('batches.edit', $batch) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
            <form method="POST" action="{{ route('batches.activate', $batch) }}" onsubmit="confirmSwal(event, 'Are you sure you want to activate this batch? You will not be able to enroll or remove participants once it is active.', this)">
                @csrf
                <button type="submit" class="btn-primary-custom"><i class="bi bi-play-circle"></i> Activate</button>
            </form>
        @endif
        @if($batch->isDueForCompletion() && auth()->user()->isCenterCoordinator())
            <form method="POST" action="{{ route('batches.complete', $batch) }}">
                @csrf
                <button type="submit" class="btn-primary-custom" onclick="confirmSwal(event, 'Confirm batch completion?', this)">
                    <i class="bi bi-check2-all"></i> Mark Completed
                </button>
            </form>
        @endif
        @if(auth()->user()->isDistrictAdmin())
            <form method="POST" action="{{ route('batches.destroy', $batch) }}" onsubmit="confirmSwal(event, 'Are you sure you want to permanently delete this batch?<br/><br/>All of its timetable sessions and attendance records will also be permanently removed and cannot be retrieved back.', this)">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash"></i> Delete Permanently
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Batch Information</h6></div>
            <div class="card-body">
                <table class="table table-borderless mb-0 small">
                    <tr><th class="text-muted" width="40%">Status</th>
                        <td><span class="badge bg-{{ $batch->getStatusBadgeClass() }} badge-status">{{ $batch->getStatusLabel() }}</span></td>
                    </tr>
                    <tr><th class="text-muted">Course</th><td>{{ $batch->course?->course_name }}</td></tr>
                    <tr><th class="text-muted">Center</th><td>{{ $batch->center?->center_name }}</td></tr>
                    <tr><th class="text-muted">Start Date</th><td>{{ $batch->start_date?->format('d M Y') }}</td></tr>
                    <tr><th class="text-muted">End Date</th><td>{{ $batch->end_date?->format('d M Y') }}</td></tr>
                    <tr><th class="text-muted">Capacity</th><td>{{ \App\Models\Batch::getMaxCapacity() }} Participants (Max)</td></tr>
                    <tr><th class="text-muted">Created By</th><td>{{ $batch->createdBy?->name ?? '—' }}</td></tr>
                    <tr><th class="text-muted">Created On</th><td>{{ $batch->created_at->format('d M Y') }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Batch Lifecycle</h6></div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @foreach(['draft' => 'Draft', 'active' => 'Active', 'due_for_completion' => 'Due for Completion', 'completed' => 'Completed'] as $key => $label)
                        @php
                            $statuses = ['draft', 'active', 'due_for_completion', 'completed'];
                            $currentIdx = array_search($batch->status, $statuses);
                            $thisIdx = array_search($key, $statuses);
                            $isDone = $thisIdx < $currentIdx;
                            $isCurrent = $thisIdx === $currentIdx;
                        @endphp
                        <div class="d-flex align-items-center">
                            <div class="text-center" style="min-width:90px;">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-1"
                                    style="width:36px;height:36px;background:{{ $isCurrent ? 'var(--primary)' : ($isDone ? '#198754' : '#e2e8f0') }}">
                                    <i class="bi bi-{{ $isDone ? 'check-lg' : 'circle' }} text-{{ $isCurrent || $isDone ? 'white' : 'muted' }}" style="font-size:0.85rem;"></i>
                                </div>
                                <div style="font-size:0.72rem;color:{{ $isCurrent ? 'var(--primary)' : ($isDone ? '#198754' : '#94a3b8') }};font-weight:{{ $isCurrent ? '600' : '400' }}">{{ $label }}</div>
                            </div>
                            @if(!$loop->last)<div style="height:2px;width:24px;background:#e2e8f0;margin-bottom:20px;"></div>@endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        @if($batch->isDueForCompletion())
        <div class="alert alert-warning mt-3">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            <strong>Action Required:</strong> This batch has reached its end date. Please review attendance and confirm completion.
        </div>
        @endif
    </div>
</div>
@endsection
