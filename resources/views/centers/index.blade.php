@extends('layouts.app')
@section('title', 'Samarthya Centers')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-building me-2"></i>Samarthya Centers</h1>
        <p>Manage all Samarthya Centers across District Baran</p>
    </div>
    <a href="{{ route('centers.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg"></i> Add Center
    </a>
</div>

{{-- Filters --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-sm-5">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, code, village, block..." value="{{ request('search') }}">
            </div>
            <div class="col-sm-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-sm-4">
                <button type="submit" class="btn btn-sm btn-primary me-1">Filter</button>
                <a href="{{ route('centers.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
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
                        <th>Center Name</th>
                        <th>Code</th>
                        <th>Village / Block</th>
                        <th>Coordinator</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($centers as $center)
                    <tr>
                        <td class="text-muted">{{ $centers->firstItem() + $loop->index }}</td>
                        <td>
                            <a href="{{ route('centers.show', $center) }}" class="text-primary fw-500">{{ $center->center_name }}</a>
                            @if($center->building_name)<div class="text-muted small">{{ $center->building_name }}</div>@endif
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $center->center_code }}</span></td>
                        <td>
                            {{ $center->village ?? '—' }}
                            @if($center->block) <span class="text-muted">, {{ $center->block }}</span> @endif
                        </td>
                        <td>
                            @if($center->coordinator)
                                <span class="text-success small"><i class="bi bi-person-check-fill me-1"></i>{{ $center->coordinator->name }}</span>
                            @else
                                <span class="text-muted small"><i class="bi bi-person-dash me-1"></i>Not Assigned</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $center->status === 'active' ? 'bg-success' : 'bg-secondary' }} badge-status">
                                {{ ucfirst($center->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('centers.show', $center) }}" class="btn btn-sm btn-outline-primary btn-sm-action" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('centers.edit', $center) }}" class="btn btn-sm btn-outline-secondary btn-sm-action" title="Edit"><i class="bi bi-pencil"></i></a>
                                @if($center->status === 'active')
                                    <form method="POST" action="{{ route('centers.deactivate', $center) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning btn-sm-action" title="Deactivate" onclick="confirmSwal(event, 'Deactivate this center?', this)">
                                            <i class="bi bi-pause-circle"></i>
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('centers.activate', $center) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success btn-sm-action" title="Activate">
                                            <i class="bi bi-play-circle"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No centers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($centers->hasPages())
    <div class="card-body border-top">{{ $centers->links() }}</div>
    @endif
</div>
@endsection
