@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Attendance History</h2>
        @if(auth()->user()->isCenterCoordinator())
            <a href="{{ route('attendance.select-session') }}" class="btn btn-primary">
                <i class="bi bi-camera-video"></i> Submit Daily Attendance
            </a>
        @endif
    </div>

    <!-- Filter Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('attendance.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Filter by Date</label>
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="col-md-8">
                    <button type="submit" class="btn btn-secondary">Filter</button>
                    @if(request()->has('date'))
                        <a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary">Clear</a>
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
                                    <strong>{{ $a->batch->batch_name }}</strong><br>
                                    <small class="text-muted">{{ $a->batch->course->course_name }}</small>
                                </td>
                                @if(auth()->user()->isDistrictAdmin())
                                <td>{{ $a->batch->center->center_name }}</td>
                                @endif
                                <td>{{ Str::limit($a->timetable->topic_details, 30) }}</td>
                                <td><span class="badge bg-success">{{ $a->present_count }}</span></td>
                                <td><span class="badge bg-danger">{{ $a->absent_count }}</span></td>
                                <td>
                                    <a href="{{ route('attendance.show', $a->id) }}" class="btn btn-sm btn-outline-info" title="View Details">
                                        <i class="bi bi-eye"></i> View
                                    </a>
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
@endsection
