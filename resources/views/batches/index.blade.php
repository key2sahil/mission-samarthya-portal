@extends('layouts.app')
@section('title', 'Batches')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-collection me-2"></i>Batches</h1>
        <p>Manage training batches under Mission Samarthya</p>
    </div>
    @if(auth()->user()->isCenterCoordinator())
    <a href="{{ route('batches.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg"></i> Create Batch
    </a>
    @endif
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-sm-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search batch name..." value="{{ request('search') }}">
            </div>
            <div class="col-sm-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="due_for_completion" {{ request('status') === 'due_for_completion' ? 'selected' : '' }}>Due for Completion</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div class="col-sm-3">
                <button type="submit" class="btn btn-sm btn-primary me-1">Filter</button>
                <a href="{{ route('batches.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Batch Name</th>
                        <th>Center</th>
                        <th>Course</th>
                        <th>Start – End</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($batches as $batch)
                    <tr>
                        <td class="text-muted">{{ $batches->firstItem() + $loop->index }}</td>
                        <td><a href="{{ route('batches.show', $batch) }}" class="text-primary fw-500">{{ $batch->batch_name }}</a></td>
                        <td>{{ $batch->center?->center_name ?? '—' }}</td>
                        <td>{{ $batch->course?->course_name ?? '—' }}</td>
                        <td class="small text-muted">{{ $batch->start_date?->format('d M Y') }}<br>{{ $batch->end_date?->format('d M Y') }}</td>
                        <td><span class="badge bg-{{ $batch->getStatusBadgeClass() }} badge-status">{{ $batch->getStatusLabel() }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('batches.show', $batch) }}" class="btn btn-sm btn-outline-primary btn-sm-action" title="View"><i class="bi bi-eye"></i></a>
                                @if($batch->isDraft())
                                    <a href="{{ route('batches.edit', $batch) }}" class="btn btn-sm btn-outline-secondary btn-sm-action" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ route('batches.activate', $batch) }}" onsubmit="confirmSwal(event, 'Are you sure you want to activate this batch? You will not be able to enroll or remove participants once it is active.', this)">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success btn-sm-action" title="Activate"><i class="bi bi-play-circle"></i></button>
                                    </form>
                                @endif
                                @if($batch->isDueForCompletion() && auth()->user()->isCenterCoordinator())
                                    <form method="POST" action="{{ route('batches.complete', $batch) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-primary btn-sm-action" title="Mark Complete" onclick="confirmSwal(event, 'Mark this batch as completed?', this)">
                                            <i class="bi bi-check2-all"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No batches found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($batches->hasPages())
    <div class="card-body border-top">{{ $batches->links() }}</div>
    @endif
</div>
@endsection
