@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Submit Daily Attendance</h2>
        <a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to History
        </a>
    </div>

    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i> Attendance can only be submitted for sessions scheduled for today (<strong>{{ \Carbon\Carbon::parse($today)->format('d M Y') }}</strong>) that have been approved by the District Admin.
    </div>

    <div class="row">
        @forelse($sessions as $session)
            @php
                $isMarked = in_array($session->id, $markedSessionIds);
            @endphp
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100 {{ $isMarked ? 'border-success' : 'border-primary' }}">
                    <div class="card-header {{ $isMarked ? 'bg-success text-white' : 'bg-primary text-white' }}">
                        <h5 class="mb-0">{{ $session->batch->batch_name }}</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Course:</strong> {{ $session->batch->course->course_name }}</p>
                        <p class="mb-1"><strong>Time:</strong> {{ \Carbon\Carbon::parse($session->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($session->end_time)->format('h:i A') }}</p>
                        <p class="mb-3"><strong>Topic:</strong> {{ $session->topic_details }}</p>
                        
                        @if($isMarked)
                            <div class="alert alert-success py-2 mb-0 text-center">
                                <i class="bi bi-check-circle me-1"></i> Attendance already marked
                            </div>
                        @else
                            <a href="{{ route('attendance.create', $session->id) }}" class="btn btn-primary w-100">
                                Proceed to Mark Attendance <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="p-5 text-center text-muted bg-light rounded border">
                    <i class="bi bi-calendar-x fs-1 d-block mb-3"></i>
                    <h4>No Sessions Scheduled Today</h4>
                    <p>There are no approved timetable sessions scheduled for your center today.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
