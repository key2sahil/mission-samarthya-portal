@extends('layouts.app')
@section('title', 'Audit Trail')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-clock-history me-2"></i>Audit Trail</h1>
        <p>Complete chronological record of all system activities</p>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" id="auditFilterForm" class="row g-2 align-items-end">
            <div class="col-sm-3">
                <label class="form-label small text-muted mb-1">Module</label>
                <select name="module" class="form-select form-select-sm">
                    <option value="">All Modules</option>
                    @foreach($modules as $mod)
                        <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-2">
                <label class="form-label small text-muted mb-1">From Date</label>
                <input type="date" name="date_from" id="auditDateFrom" class="form-control form-control-sm"
                    value="{{ request('date_from') }}"
                    @if(request('date_to')) max="{{ request('date_to') }}" @endif
                    placeholder="From">
            </div>
            <div class="col-sm-2">
                <label class="form-label small text-muted mb-1">To Date</label>
                <input type="date" name="date_to" id="auditDateTo" class="form-control form-control-sm"
                    value="{{ request('date_to') }}"
                    @if(request('date_from')) min="{{ request('date_from') }}" @endif
                    placeholder="To">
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dateFromEl = document.getElementById('auditDateFrom');
        const dateToEl   = document.getElementById('auditDateTo');
        const filterForm = document.getElementById('auditFilterForm');

        function syncAuditDateRange(changedInput) {
            if (!dateFromEl || !dateToEl) return true;
            const fromVal = dateFromEl.value;
            const toVal   = dateToEl.value;

            if (fromVal) {
                dateToEl.min = fromVal;
            } else {
                dateToEl.removeAttribute('min');
            }

            if (toVal) {
                dateFromEl.max = toVal;
            } else {
                dateFromEl.removeAttribute('max');
            }

            if (fromVal && toVal && fromVal > toVal) {
                if (changedInput === dateFromEl) {
                    dateFromEl.value = '';
                    dateToEl.removeAttribute('min');
                    Swal.fire({
                        title: 'Invalid From Date',
                        text: 'From Date cannot be higher than the selected To Date.',
                        icon: 'warning',
                        confirmButtonColor: '#1a3a6b'
                    });
                } else {
                    dateToEl.value = '';
                    dateFromEl.removeAttribute('max');
                    Swal.fire({
                        title: 'Invalid To Date',
                        text: 'To Date cannot be lower than the selected From Date.',
                        icon: 'warning',
                        confirmButtonColor: '#1a3a6b'
                    });
                }
                return false;
            }
            return true;
        }

        if (dateFromEl && dateToEl) {
            dateFromEl.addEventListener('change', function() {
                syncAuditDateRange(dateFromEl);
            });
            dateToEl.addEventListener('change', function() {
                syncAuditDateRange(dateToEl);
            });
            syncAuditDateRange(null);
        }

        if (filterForm) {
            filterForm.addEventListener('submit', function(e) {
                if (dateFromEl && dateToEl && dateFromEl.value && dateToEl.value && dateFromEl.value > dateToEl.value) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Invalid Date Range',
                        text: 'From Date cannot be higher than To Date, and To Date cannot be lower than From Date.',
                        icon: 'error',
                        confirmButtonColor: '#1a3a6b'
                    });
                    return false;
                }
            });
        }
    });
</script>
@endpush
@endsection
