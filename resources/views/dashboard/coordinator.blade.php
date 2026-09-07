@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-speedometer2 me-2 text-primary"></i>My Dashboard</h1>
        <p>Welcome, <strong>{{ auth()->user()->name }}</strong>
            @if($center) &mdash; <span class="text-muted">{{ $center->center_name }}</span> @endif
        </p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-collection"></i></div>
            <div class="stat-info"><h3>{{ $stats['total_batches'] }}</h3><p>Total Batches</p></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-play-circle"></i></div>
            <div class="stat-info"><h3>{{ $stats['active_batches'] }}</h3><p>Active Batches</p></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-info"><h3>{{ $stats['batches_due'] }}</h3><p>Due for Completion</p></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-check2-all"></i></div>
            <div class="stat-info"><h3>{{ $stats['completed_batches'] }}</h3><p>Completed Batches</p></div>
        </div>
    </div>
</div>
{{-- Participant & Enrollment Stats --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-person-badge"></i></div>
            <div class="stat-info"><h3>{{ $stats['total_participants'] }}</h3><p>Total Participants<br><small>{{ $stats['draft_participants'] }} in Draft</small></p></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="bi bi-person-check"></i></div>
            <div class="stat-info"><h3>{{ $stats['active_enrollments'] }}</h3><p>Active Enrollments<br><small>Across all batches</small></p></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-calendar-event"></i></div>
            <div class="stat-info"><h3>{{ count($upcomingBatches) }}</h3><p>Upcoming Batches<br><small>Starting soon</small></p></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <!-- Placeholder for future stats -->
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0"><i class="bi bi-collection me-2"></i>My Active Batches</h6>
                <a href="{{ route('batches.create') }}" class="btn-primary-custom btn-sm-action">
                    <i class="bi bi-plus-lg"></i> New Batch
                </a>
            </div>
            <div class="card-body p-0">
                @if($myBatches->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-collection fs-2 d-block mb-2"></i>No active batches
                        <div><a href="{{ route('batches.create') }}" class="btn-primary-custom mt-2">Create First Batch</a></div>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Batch Name</th><th>Course</th><th>End Date</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach($myBatches as $batch)
                                <tr>
                                    <td><a href="{{ route('batches.show', $batch) }}" class="text-primary fw-500">{{ $batch->batch_name }}</a></td>
                                    <td>{{ $batch->course?->course_name }}</td>
                                    <td>{{ $batch->end_date?->format('d M Y') }}</td>
                                    <td><span class="badge bg-{{ $batch->getStatusBadgeClass() }} badge-status">{{ $batch->getStatusLabel() }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- Upcoming Batches --}}
        <div class="card mt-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-600"><i class="bi bi-calendar-event me-2 text-info"></i>Upcoming Batches</h6>
            </div>
            <div class="card-body p-0">
                @if($upcomingBatches->isEmpty())
                    <div class="text-center py-4 text-muted"><i class="bi bi-calendar-x fs-2 d-block mb-2 text-secondary"></i>No upcoming batches</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Batch</th><th>Course</th><th>Start Date</th></tr></thead>
                            <tbody>
                                @foreach($upcomingBatches as $batch)
                                <tr>
                                    <td><a href="{{ route('batches.show', $batch) }}" class="text-primary fw-500">{{ $batch->batch_name }}</a></td>
                                    <td>{{ $batch->course?->course_name ?? '-' }}</td>
                                    <td><span class="text-success">{{ $batch->start_date?->format('d M Y') }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-bell me-2 text-primary"></i>Recent Notifications</h6>
            </div>
            <div class="card-body p-0">
                @if($recentNotifications->isEmpty())
                    <div class="text-center py-4 text-muted"><i class="bi bi-bell-slash fs-2 d-block mb-2"></i>No notifications</div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($recentNotifications as $notif)
                        <li class="list-group-item {{ $notif->is_read ? '' : 'bg-light' }}">
                            <div class="fw-500 small">{{ $notif->title }}</div>
                            <div class="text-muted" style="font-size:0.78rem;">{{ Str::limit($notif->message, 60) }}</div>
                            <div class="text-muted" style="font-size:0.72rem;">{{ $notif->created_at->diffForHumans() }}</div>
                        </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
