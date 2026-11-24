@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h2>Attendance History</h2>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('attendance.export.excel', request()->query()) }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-download me-1"></i> Export CSV
            </a>
            <a href="{{ route('attendance.export.pdf', request()->query()) }}" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
            @if(auth()->user()->isCenterCoordinator())
                <a href="{{ route('attendance.select-session') }}" class="btn btn-primary">
                    <i class="bi bi-camera-video"></i> Submit Daily Attendance
                </a>
            @endif
        </div>
    </div>

    <!-- Filter Form -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="card shadow-sm mb-4">
        <div class="card-body py-3">
            <form action="{{ route('attendance.index') }}" method="GET" id="attendanceFilterForm" class="row g-2 align-items-end">
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-1">From Date</label>
                    <input type="date" name="date_from" id="attendanceDateFrom"
                        class="form-control form-control-sm @error('date_from') is-invalid @enderror"
                        value="{{ request('date_from', request('date')) }}"
                        @if(request('date_to')) max="{{ request('date_to') }}" @endif>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-1">To Date</label>
                    <input type="date" name="date_to" id="attendanceDateTo"
                        class="form-control form-control-sm @error('date_to') is-invalid @enderror"
                        value="{{ request('date_to', request('date')) }}"
                        @if(request('date_from')) min="{{ request('date_from') }}" @endif>
                </div>
                @if(auth()->user()->isDistrictAdmin())
                <div class="col-12 col-md-3">
                    <label class="form-label small mb-1">Center</label>
                    <select name="center_id" id="attendanceFilterCenter" class="form-select form-select-sm">
                        <option value="">All Centers</option>
                        @foreach($centers as $center)
                            <option value="{{ $center->id }}" {{ (string) request('center_id') === (string) $center->id ? 'selected' : '' }}>
                                {{ $center->center_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @else
                <div class="col-12 col-md-3">
                    <label class="form-label small mb-1">Center</label>
                    <input type="text" class="form-control form-control-sm bg-light" value="{{ auth()->user()->center?->center_name ?? 'Assigned Center' }}" disabled>
                </div>
                @endif
                <div class="col-12 col-md-3">
                    <label class="form-label small mb-1">Batch</label>
                    <select name="batch_id" id="attendanceFilterBatch" class="form-select form-select-sm">
                        <option value="">All Batches</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}"
                                data-center-id="{{ $batch->center_id }}"
                                {{ (string) request('batch_id') === (string) $batch->id ? 'selected' : '' }}>
                                {{ $batch->batch_name }} ({{ $batch->course?->course_name ?? 'Course' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                    @if(request()->anyFilled(['date_from', 'date_to', 'date', 'center_id', 'batch_id']))
                        <a href="{{ route('attendance.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                    @else
                        <a href="{{ route('attendance.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Batch & Course</th>
                            @if(auth()->user()->isDistrictAdmin())
                            <th>Center</th>
                            @endif
                            <th>Session Topic</th>
                            <th>Present</th>
                            <th>Absent</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $a)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($a->attendance_date)->format('d M Y') }}</td>
                                <td>
                                    <strong>{{ $a->batch->batch_name ?? 'N/A' }}</strong><br>
                                    <small class="text-muted">{{ $a->batch->course->course_name ?? 'N/A' }}</small>
                                </td>
                                @if(auth()->user()->isDistrictAdmin())
                                <td>{{ $a->batch->center->center_name ?? 'N/A' }}</td>
                                @endif
                                <td>{{ Str::limit($a->timetable->topic_details ?? 'N/A', 30) }}</td>
                                <td><span class="badge bg-success">{{ $a->present_count }}</span></td>
                                <td><span class="badge bg-danger">{{ $a->absent_count }}</span></td>
                                <td>
                                    <div class="d-flex gap-1 align-items-center">
                                        <a href="{{ route('attendance.show', $a->id) }}" class="btn btn-sm btn-outline-info btn-sm-action" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(auth()->user()->isDistrictAdmin())
                                            <form method="POST" action="{{ route('attendance.destroy', $a->id) }}" class="d-inline" onsubmit="confirmSwal(event, 'Are you sure you want to permanently delete this attendance record? Once deleted, this record cannot be retrieved back.', this)">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-sm-action" title="Delete Permanently">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isDistrictAdmin() ? 7 : 6 }}" class="text-center py-4 text-muted">
                                    No attendance records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($attendances->hasPages())
                <div class="card-footer bg-white pt-3 pb-0 border-top">
                    {{ $attendances->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const centerSelect = document.getElementById('attendanceFilterCenter');
        const batchSelect  = document.getElementById('attendanceFilterBatch');
        const dateFromEl   = document.getElementById('attendanceDateFrom');
        const dateToEl     = document.getElementById('attendanceDateTo');
        const filterForm   = document.getElementById('attendanceFilterForm');

        if (centerSelect && batchSelect) {
            function filterBatchesByCenter() {
                const selectedCenter = centerSelect.value;
                Array.from(batchSelect.options).forEach(function(opt) {
                    if (!opt.value) return;
                    const optCenter = opt.getAttribute('data-center-id');
                    const visible   = !selectedCenter || String(optCenter) === String(selectedCenter);
                    opt.hidden      = !visible;
                    if (!visible && opt.selected) {
                        batchSelect.value = '';
                    }
                });
            }
            centerSelect.addEventListener('change', filterBatchesByCenter);
            filterBatchesByCenter();
        }

        function syncDateRangeConstraints(changedInput) {
            if (!dateFromEl || !dateToEl) return true;

            const fromVal = dateFromEl.value;
            const toVal   = dateToEl.value;

            // Update min/max attributes so out-of-range dates are disabled in the date pickers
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

            dateFromEl.setCustomValidity('');
            dateToEl.setCustomValidity('');

            // Validate if both dates are selected and invalid (e.g. typed manually)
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
                syncDateRangeConstraints(dateFromEl);
            });
            dateToEl.addEventListener('change', function() {
                syncDateRangeConstraints(dateToEl);
            });
            syncDateRangeConstraints(null);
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
