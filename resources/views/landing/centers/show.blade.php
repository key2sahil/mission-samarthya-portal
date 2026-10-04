@extends('landing.layouts.landing')

@section('title', $center->center_name . ' — Samarthya Center')
@section('meta_description', 'Public center information for ' . $center->center_name . ', Block ' . ($center->block ?? 'Baran') . ', Baran District, Rajasthan.')

@section('content')
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('landing.centers.index') }}" class="text-decoration-none">Samarthya Centers</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $center->center_name }}</li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <span class="badge bg-success-subtle text-success border border-success-subtle">
                <i class="bi bi-check-circle me-1"></i> Active Center
            </span>
            <span class="badge bg-light text-secondary border">Code: {{ $center->center_code }}</span>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">District: Baran</span>
        </div>
        <h1 class="section-title mb-2">{{ $center->center_name }}</h1>
        <p class="text-muted fs-6 mb-0">
            <i class="bi bi-geo-alt-fill text-danger me-1"></i>
            {{ $center->village ? $center->village . ', ' : '' }}Block: {{ $center->block ?? 'Baran' }}, Baran, Rajasthan
        </p>
    </div>
</section>

<section class="public-section bg-alt">
    <div class="container">
        <div class="row g-4">
            {{-- Main Column --}}
            <div class="col-lg-8">
                {{-- Address & Facilities Card --}}
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-white mb-4">
                    <h2 class="fs-4 fw-bold text-dark mb-3">Center Details & Location</h2>
                    
                    @if($center->building_name)
                        <div class="mb-3">
                            <span class="text-muted small d-block">Facility / Building:</span>
                            <span class="fw-semibold fs-6 text-dark">{{ $center->building_name }}</span>
                        </div>
                    @endif

                    <div class="mb-3">
                        <span class="text-muted small d-block">Official Address:</span>
                        <p class="text-secondary mb-0">
                            {{ $center->address ?: '[OFFICIAL_ADDRESS: Samarthya Center, ' . ($center->village ? $center->village . ', ' : '') . 'Block ' . ($center->block ?? 'Baran') . ', District Baran, Rajasthan]' }}
                        </p>
                    </div>

                    <div class="official-callout my-3">
                        <div class="official-callout-title">
                            <i class="bi bi-clock-history text-primary"></i> Operating Hours & Registration
                        </div>
                        <p class="small text-secondary mb-0">
                            For course admissions and timetable inquiries, please visit this center during scheduled session hours or contact the District Administration helpdesk.
                        </p>
                    </div>
                </div>

                {{-- Courses Conducted at This Center --}}
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-white mb-4">
                    <h3 class="fs-4 fw-bold text-dark mb-3">Courses Conducted at this Center</h3>
                    
                    @if($courses->count() > 0)
                        <div class="row g-3">
                            @foreach($courses as $course)
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-3 h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <i class="bi bi-book-half text-primary fs-5"></i>
                                                <h4 class="fs-6 fw-bold mb-0 text-dark">{{ $course->course_name }}</h4>
                                            </div>
                                            <p class="small text-muted mb-3">
                                                {{ Str::limit($course->description, 80) ?: '[OFFICIAL_DESCRIPTION]' }}
                                            </p>
                                        </div>
                                        <a href="{{ route('landing.courses.show', $course) }}" class="btn btn-sm btn-outline-primary">
                                            Course Details <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-4 bg-light rounded-3 text-center text-muted small">
                            [BATCHES_SCHEDULE]: Course batches are currently being organized for this center. Please check back for updated schedules.
                        </div>
                    @endif
                </div>

                {{-- Citizen Registration Guide --}}
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                    <h3 class="fs-5 fw-bold text-dark mb-3">
                        <i class="bi bi-person-check-fill text-success me-1"></i> How to Enroll at this Center
                    </h3>
                    <ol class="text-secondary small mb-0 ps-3" style="line-height: 1.8;">
                        <li>Visit the Samarthya Center in person during operational hours.</li>
                        <li>Meet the designated Center Coordinator.</li>
                        <li>Submit your basic educational details for participant registration.</li>
                        <li>Receive batch allocation and scheduled session timetable.</li>
                    </ol>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-white sticky-top" style="top: 90px;">
                    <h4 class="fw-bold fs-5 text-dark mb-3">Center Overview</h4>
                    <ul class="list-group list-group-flush small mb-4">
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Center Code:</span>
                            <span class="fw-semibold text-primary">{{ $center->center_code }}</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Block:</span>
                            <span class="fw-semibold">{{ $center->block ?? 'Baran' }}</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Village / Ward:</span>
                            <span class="fw-semibold">{{ $center->village ?? 'Baran City' }}</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">District:</span>
                            <span class="fw-semibold">Baran, Rajasthan</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">Status:</span>
                            <span class="badge bg-success-subtle text-success">Active & Operational</span>
                        </li>
                    </ul>

                    <div class="gov-placeholder-box mb-3">
                        <div class="fw-semibold small text-dark"><i class="bi bi-shield-exclamation me-1"></i> Public Notice:</div>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            Coordinator private phone numbers and personal student records are protected in compliance with privacy guidelines.
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('landing.centers.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> All Centers
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-primary fw-semibold">
                            <i class="bi bi-headset me-1"></i> Contact Administration
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
