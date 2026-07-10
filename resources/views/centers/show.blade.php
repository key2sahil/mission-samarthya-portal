@extends('layouts.app')
@section('title', $center->center_name)

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-building me-2"></i>{{ $center->center_name }}</h1>
        <p><a href="{{ route('centers.index') }}" class="text-muted">Centers</a> / {{ $center->center_code }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('centers.edit', $center) }}" class="btn-primary-custom"><i class="bi bi-pencil"></i> Edit</a>
        @if($center->status === 'active')
            <form method="POST" action="{{ route('centers.deactivate', $center) }}">
                @csrf
                <button type="submit" class="btn btn-outline-warning" onclick="confirmSwal(event, 'Deactivate this center?', this)">
                    <i class="bi bi-pause-circle"></i> Deactivate
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('centers.activate', $center) }}">
                @csrf
                <button type="submit" class="btn btn-outline-success"><i class="bi bi-play-circle"></i> Activate</button>
            </form>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Center Information</h6></div>
            <div class="card-body">
                <table class="table table-borderless mb-0 small">
                    <tr><th class="text-muted" width="40%">Code</th><td><span class="badge bg-light text-dark border">{{ $center->center_code }}</span></td></tr>
                    <tr><th class="text-muted">Building</th><td>{{ $center->building_name ?? '—' }}</td></tr>
                    <tr><th class="text-muted">Address</th><td>{{ $center->address ?? '—' }}</td></tr>
                    <tr><th class="text-muted">Village</th><td>{{ $center->village ?? '—' }}</td></tr>
                    <tr><th class="text-muted">Block</th><td>{{ $center->block ?? '—' }}</td></tr>
                    <tr><th class="text-muted">District</th><td>{{ $center->district }}</td></tr>
                    <tr><th class="text-muted">Status</th>
                        <td><span class="badge {{ $center->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($center->status) }}</span></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0">Assigned Coordinator</h6>
            </div>
            <div class="card-body">
                @if($center->coordinator)
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center" style="width:44px;height:44px;">
                            <i class="bi bi-person-fill text-white"></i>
                        </div>
                        <div>
                            <div class="fw-500">{{ $center->coordinator->name }}</div>
                            <div class="text-muted small"><code>{{ $center->coordinator->username }}</code></div>
                            <span class="badge {{ $center->coordinator->status === 'active' ? 'bg-success' : 'bg-secondary' }} badge-status">{{ ucfirst($center->coordinator->status) }}</span>
                        </div>
                    </div>
                @else
                    <div class="text-muted text-center py-2">
                        <i class="bi bi-person-dash fs-2 d-block mb-2"></i>
                        No Coordinator Assigned
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0">Batches ({{ $center->batches->count() }})</h6>
                @if(auth()->user()->isCenterCoordinator() && auth()->user()->center_id === $center->id)
                <a href="{{ route('batches.create') }}" class="btn-primary-custom btn-sm-action">
                    <i class="bi bi-plus-lg"></i> New Batch
                </a>
                @endif
            </div>
            <div class="card-body p-0">
                @if($center->batches->isEmpty())
                    <div class="text-center py-4 text-muted"><i class="bi bi-collection fs-2 d-block mb-2"></i>No batches yet</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Batch</th><th>Course</th><th>Dates</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach($center->batches as $batch)
                                <tr>
                                    <td><a href="{{ route('batches.show', $batch) }}" class="text-primary fw-500">{{ $batch->batch_name }}</a></td>
                                    <td>{{ $batch->course?->course_name }}</td>
                                    <td class="small text-muted">{{ $batch->start_date?->format('d M') }} – {{ $batch->end_date?->format('d M Y') }}</td>
                                    <td><span class="badge bg-{{ $batch->getStatusBadgeClass() }} badge-status">{{ $batch->getStatusLabel() }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
