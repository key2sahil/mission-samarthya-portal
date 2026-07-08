@extends('layouts.app')
@section('title', 'Audit Trail')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-clock-history me-2"></i>Audit Trail</h1>
        <p>Complete chronological record of all system activities</p>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-sm-3">
                <select name="module" class="form-select form-select-sm">
                    <option value="">All Modules</option>
                    @foreach($modules as $mod)
                        <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-2">
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}" placeholder="From">
            </div>
            <div class="col-sm-2">
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}" placeholder="To">
            </div>
            <div class="col-sm-3">
                <button type="submit" class="btn btn-sm btn-primary me-1">Filter</button>
                <a href="{{ route('audit.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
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
                        <th>Date & Time</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Module</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="text-muted small" style="white-space:nowrap">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                        <td class="fw-500 small">{{ $log->user_name ?? 'System' }}</td>
                        <td><span class="badge bg-light text-dark border small" style="font-size:0.68rem;">{{ $log->user_role ?? '—' }}</span></td>
                        <td class="small text-primary">{{ $log->module }}</td>
                        <td class="small fw-500">{{ $log->action }}</td>
                        <td class="small text-muted">{{ Str::limit($log->description, 60) }}</td>
                        <td class="text-muted small">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No audit records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($logs->hasPages())
    <div class="card-body border-top">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
