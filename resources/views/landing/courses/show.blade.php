@extends('landing.layouts.landing')

@section('title', $course->course_name)
@section('meta_description', 'Course overview for ' . $course->course_name . ' under Mission Samarthya, District Administration, Baran.')

@section('content')
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('landing.courses.index') }}" class="text-decoration-none">Courses</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $course->course_name }}</li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <span class="badge bg-success-subtle text-success border border-success-subtle">Active Program</span>
            <span class="badge bg-light text-secondary border">Mission Samarthya Course Master</span>
        </div>
        <h1 class="section-title mb-2">{{ $course->course_name }}</h1>
        <p class="text-muted fs-6 mb-0" style="max-width: 720px;">
            Official course curriculum conducted across participating Samarthya Centers in Baran District.
        </p>
    </div>
</section>

<section class="public-section bg-alt">
    <div class="container">
        <div class="row g-4">
            {{-- Main Details --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-white mb-4">
                    <h2 class="fs-4 fw-bold text-dark mb-3">Course Overview</h2>
                    <p class="text-secondary" style="line-height: 1.8;">
                        {{ $course->description ?: '[OFFICIAL_DESCRIPTION: Detailed syllabus guidelines, practical manuals, and lecture materials are coordinated directly by Center Coordinators across Samarthya Centers]' }}
                    </p>

                    <h3 class="fs-5 fw-bold text-dark mt-4 mb-3">Program Highlights</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 d-flex align-items-center gap-3">
                                <i class="bi bi-clock-history fs-3 text-primary"></i>
                                <div>
                                    <div class="small text-muted">Timetable Planning</div>
                                    <div class="fw-semibold">Structured Sessions</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 d-flex align-items-center gap-3">
                                <i class="bi bi-person-video3 fs-3 text-primary"></i>
                                <div>
                                    <div class="small text-muted">Mentorship</div>
                                    <div class="fw-semibold">Center Coordinator Led</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="official-callout my-4">
                        <div class="official-callout-title">
                            <i class="bi bi-info-circle-fill text-primary"></i> Enrollment Information
                        </div>
                        <p class="small text-secondary mb-0">
                            Enrollment into batches for this course is conducted directly at your local Samarthya Center upon verification of student details.
                        </p>
                    </div>
                </div>

                {{-- Centers Offering this Course --}}
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                    <h3 class="fs-5 fw-bold text-dark mb-3">
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i> Centers Offering Active Batches
                    </h3>
                    @if($centers->count() > 0)
                        <div class="row g-3">
                            @foreach($centers as $center)
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-3 h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="fw-bold text-primary">{{ $center->center_name }}</div>
                                            <div class="small text-muted">Block: {{ $center->block ?? 'Baran' }}</div>
                                        </div>
                                        <div class="mt-3">
                                            <a href="{{ route('landing.centers.show', $center->center_code) }}" class="btn btn-sm btn-outline-primary">
                                                View Center <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-4 bg-light rounded-3 text-center text-muted small">
                            [CENTERS_LISTING]: Currently, new batches are being formulated for this course. Please contact your nearest Samarthya Center for schedule announcements.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-white sticky-top" style="top: 90px;">
                    <h4 class="fw-bold fs-5 text-dark mb-3">Course Snapshot</h4>
                    <ul class="list-group list-group-flush small mb-4">
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Course Name:</span>
                            <span class="fw-semibold text-end">{{ $course->course_name }}</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Status:</span>
                            <span class="badge bg-success-subtle text-success">Active</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Location:</span>
                            <span class="fw-semibold">Baran, Rajasthan</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Administration:</span>
                            <span class="fw-semibold">District Admin</span>
                        </li>
                    </ul>

                    <div class="d-grid gap-2">
                        <a href="{{ route('landing.centers.index') }}" class="btn btn-primary fw-semibold">
                            <i class="bi bi-geo-alt-fill me-1"></i> Locate a Center
                        </a>
                        <a href="{{ route('landing.courses.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> All Courses
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
