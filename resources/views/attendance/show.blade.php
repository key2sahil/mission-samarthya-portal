@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Attendance Details</h2>
        <div class="d-flex gap-2">
            @if(auth()->user()->isDistrictAdmin())
                <form method="POST" action="{{ route('attendance.destroy', $attendance->id) }}" onsubmit="confirmSwal(event, 'Are you sure you want to permanently delete this attendance record? Once deleted, this record cannot be retrieved back.', this)">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash"></i> Delete Permanently
                    </button>
                </form>
            @endif
            <a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to History
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Left Side: Metadata and Photo -->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Session Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <img src="{{ Storage::url($attendance->photograph_path) }}" alt="Group Photo" class="img-fluid rounded border w-100" style="max-height: 300px; object-fit: cover;">
                        <p class="text-muted text-center small mt-2 mb-0">Captured at: {{ $attendance->created_at->format('d M Y, h:i A') }}</p>
                    </div>

                    <table class="table table-borderless table-sm">
                        <tr>
                            <td class="text-muted">Date</td>
                            <th>{{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d M Y') }}</th>
                        </tr>
                        <tr>
                            <td class="text-muted">Batch</td>
                            <th>{{ $attendance->batch?->batch_name ?? 'N/A' }}</th>
                        </tr>
                        <tr>
                            <td class="text-muted">Course</td>
                            <th>{{ $attendance->batch?->course?->course_name ?? 'N/A' }}</th>
                        </tr>
                        <tr>
                            <td class="text-muted">Topic</td>
                            <th>{{ $attendance->timetable?->topic_details ?? 'N/A' }}</th>
                        </tr>
                        <tr>
                            <td class="text-muted">Time</td>
                            <th>
                                @if($attendance->timetable)
                                    {{ \Carbon\Carbon::parse($attendance->timetable->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($attendance->timetable->end_time)->format('h:i A') }}
                                @else
                                    N/A
                                @endif
                            </th>
                        </tr>
                        <tr>
                            <td class="text-muted">Submitted By</td>
                            <th>{{ $attendance->submittedBy?->name ?? 'Deleted User' }} (Coordinator)</th>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Side: Records -->
        <div class="col-md-7 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Participant Records</h5>
                    <div>
                        <span class="badge bg-success fs-6 me-2">{{ $attendance->present_count }} Present</span>
                        <span class="badge bg-danger fs-6">{{ $attendance->absent_count }} Absent</span>
                    </div>
                </div>
                <div class="card-body p-0" style="max-height: 600px; overflow-y: auto;">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Status</th>
                                    <th>Participant Name</th>
                                    <th>Aadhaar Number</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attendance->records as $record)
                                    <tr>
                                        <td>
                                            @if($record->is_present)
                                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Present</span>
                                            @else
                                                <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Absent</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $record->participant->name }}</strong><br>
                                            <small class="text-muted"><i class="bi bi-telephone"></i> {{ $record->participant->mobile_number }}</small>
                                        </td>
                                        <td>{{ 'XXXX-XXXX-' . substr($record->participant->aadhaar_number, -4) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
