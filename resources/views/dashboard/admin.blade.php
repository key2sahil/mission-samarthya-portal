@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</h1>
        <p>Welcome back, <strong>{{ auth()->user()->name }}</strong> &mdash; {{ now()->format('l, d F Y') }}</p>
    </div>
</div>

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-building"></i></div>
            <div class="stat-info">
                <h3>{{ $stats['total_centers'] }}</h3>
                <p>Total Centers<br><small>{{ $stats['active_centers'] }} Active</small></p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-people"></i></div>
            <div class="stat-info">
                <h3>{{ $stats['active_coordinators'] }}</h3>
                <p>Active Coordinators<br><small>{{ $stats['total_admins'] }} District Admins</small></p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-collection"></i></div>
            <div class="stat-info">
                <h3>{{ $stats['active_batches'] }}</h3>
                <p>Active Batches<br><small>{{ $stats['total_courses'] }} Courses</small></p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-info">
                <h3>{{ $stats['batches_due'] }}</h3>
                <p>Due for Completion<br><small>Require attention</small></p>
            </div>
        </div>
    </div>
</div>

{{-- Phase 3 Stage 4: Compliance Overlay --}}
@if(env('DEMO_PHASE', 1) > 3 || (env('DEMO_PHASE', 1) == 3 && env('DEMO_STAGE', 1) >= 4))
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 bg-light shadow-sm">
            <div class="card-body">
                <h6 class="mb-3 text-uppercase fw-bold text-muted"><i class="bi bi-shield-check me-2"></i>Compliance & Monitoring</h6>
                <div class="row g-3 text-center">
                    <div class="col-md-3">
                        <div class="p-3 bg-white rounded border {{ $compliance['overdue_batches'] > 0 ? 'border-danger text-danger' : 'border-success text-success' }}">
                            <h3 class="mb-0">{{ $compliance['overdue_batches'] }}</h3>
                            <small>Overdue Batch Closures (>7 Days)</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-white rounded border {{ $compliance['pending_timetables'] > 0 ? 'border-warning text-warning' : 'border-success text-success' }}">
                            <h3 class="mb-0">{{ $compliance['pending_timetables'] }}</h3>
                            <small>Active Batches Missing Timetables</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-white rounded border {{ $compliance['pending_coordinators'] > 0 ? 'border-danger text-danger' : 'border-success text-success' }}">
                            <h3 class="mb-0">{{ $compliance['pending_coordinators'] }}</h3>
                            <small>Centers Missing Coordinators</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-primary text-white rounded border border-primary">
                            <h3 class="mb-0">{{ $compliance['todays_attendance'] }}</h3>
                            <small>Total Participants Present Today</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Phase 2 Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-person-badge"></i></div>
            <div class="stat-info">
                <h3>{{ $stats['total_participants'] }}</h3>
                <p>Total Participants<br><small>{{ $stats['draft_participants'] }} in Draft</small></p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="bi bi-person-check"></i></div>
            <div class="stat-info">
                <h3>{{ $stats['active_enrollments'] }}</h3>
                <p>Active Enrollments<br><small>Across all batches</small></p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-calendar-event"></i></div>
            <div class="stat-info">
                <h3>{{ count($upcomingBatches) }}</h3>
                <p>Upcoming Batches<br><small>Starting soon</small></p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-clipboard-check"></i></div>
            <div class="stat-info">
                <h3>{{ $stats['pending_approvals'] }}</h3>
                <p>Pending Approvals<br><small>Require your review</small></p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Batches Due for Completion --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-600"><i class="bi bi-hourglass-split me-2 text-warning"></i>Batches Due for Completion</h6>
                <a href="{{ route('batches.index', ['status' => 'due_for_completion']) }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                @if($batchesDue->isEmpty())
                    <div class="text-center py-4 text-muted"><i class="bi bi-check-circle fs-2 d-block mb-2 text-success"></i>No batches pending completion</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Batch</th><th>Center</th><th>Course</th><th>End Date</th></tr></thead>
                            <tbody>
                                @foreach($batchesDue as $batch)
                                <tr>
                                    <td><a href="{{ route('batches.show', $batch) }}" class="text-primary fw-500">{{ $batch->batch_name }}</a></td>
                                    <td>{{ $batch->center?->center_name ?? '-' }}</td>
                                    <td>{{ $batch->course?->course_name ?? '-' }}</td>
                                    <td><span class="text-danger">{{ $batch->end_date?->format('d M Y') }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
        {{-- Upcoming Batches (Phase 2) --}}
        <div class="card mt-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-600"><i class="bi bi-calendar-event me-2 text-info"></i>Upcoming Batches</h6>
                <a href="{{ route('batches.index', ['status' => 'active']) }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                @if($upcomingBatches->isEmpty())
                    <div class="text-center py-4 text-muted"><i class="bi bi-calendar-x fs-2 d-block mb-2 text-secondary"></i>No upcoming batches</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Batch</th><th>Center</th><th>Course</th><th>Start Date</th></tr></thead>
                            <tbody>
                                @foreach($upcomingBatches as $batch)
                                <tr>
                                    <td><a href="{{ route('batches.show', $batch) }}" class="text-primary fw-500">{{ $batch->batch_name }}</a></td>
                                    <td>{{ $batch->center?->center_name ?? '-' }}</td>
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

    {{-- Recent Notifications --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0"><i class="bi bi-bell me-2 text-primary"></i>Recent Notifications</h6>
                <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                @if($recentNotifications->isEmpty())
                    <div class="text-center py-4 text-muted"><i class="bi bi-bell-slash fs-2 d-block mb-2"></i>No notifications</div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($recentNotifications as $notif)
                        <li class="list-group-item {{ $notif->is_read ? '' : 'bg-light' }}">
                            <div class="d-flex gap-2">
                                <i class="bi bi-{{ $notif->is_read ? 'circle' : 'circle-fill' }} text-{{ $notif->type === 'warning' ? 'warning' : 'primary' }} mt-1 flex-shrink-0" style="font-size: 0.5rem;"></i>
                                <div>
                                    <div class="fw-500 small">{{ $notif->title }}</div>
                                    <div class="text-muted" style="font-size: 0.78rem;">{{ Str::limit($notif->message, 60) }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $notif->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
