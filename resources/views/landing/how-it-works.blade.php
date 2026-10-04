@extends('landing.layouts.landing')

@section('title', 'How It Works — Citizen Process')
@section('meta_description', 'Understand how students and aspirants in Baran District can find, join, and learn at Samarthya Centers.')

@section('content')
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">How It Works</li>
            </ol>
        </nav>
        <span class="section-tag">Citizen Guide</span>
        <h1 class="section-title mb-2">How Mission Samarthya Works</h1>
        <p class="text-muted fs-6 mb-0" style="max-width: 720px;">
            A step-by-step roadmap for students, parents, and candidates to access training at Samarthya Centers in Baran District.
        </p>
    </div>
</section>

<section class="public-section bg-alt">
    <div class="container">
        <div class="row g-4 justify-content-center">
            {{-- Step 1 --}}
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 bg-white">
                    <div class="d-flex align-items-start gap-4">
                        <div class="step-number flex-shrink-0">01</div>
                        <div>
                            <h2 class="fs-4 fw-bold text-dark mb-2">Locate & Visit Your Nearest Samarthya Center</h2>
                            <p class="text-secondary mb-2" style="line-height: 1.7;">
                                Samarthya Centers are located across various administrative blocks and village clusters in Baran District. You can use our online directory to find the center nearest to your home.
                            </p>
                            <a href="{{ route('landing.centers.index') }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                <i class="bi bi-geo-alt-fill me-1"></i> Browse Center Locations
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 2 --}}
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 bg-white">
                    <div class="d-flex align-items-start gap-4">
                        <div class="step-number flex-shrink-0">02</div>
                        <div>
                            <h2 class="fs-4 fw-bold text-dark mb-2">Select Your Target Course</h2>
                            <p class="text-secondary mb-2" style="line-height: 1.7;">
                                Review the official courses available, including Spoken English, Reasoning & Mental Ability, General Knowledge, and Basic Computer Skills. Choose the track aligned with your competitive exam preparation or career aspirations.
                            </p>
                            <a href="{{ route('landing.courses.index') }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                <i class="bi bi-book-half me-1"></i> Explore Available Courses
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 3 --}}
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 bg-white">
                    <div class="d-flex align-items-start gap-4">
                        <div class="step-number flex-shrink-0">03</div>
                        <div>
                            <h2 class="fs-4 fw-bold text-dark mb-2">Register & Enroll in an Active Batch</h2>
                            <p class="text-secondary mb-0" style="line-height: 1.7;">
                                Meet the designated Center Coordinator at the Samarthya Center with your basic identification and educational background. The coordinator registers your participant profile and assigns you to an upcoming academic batch with designated seats.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 4 --}}
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 bg-white">
                    <div class="d-flex align-items-start gap-4">
                        <div class="step-number flex-shrink-0">04</div>
                        <div>
                            <h2 class="fs-4 fw-bold text-dark mb-2">Attend Scheduled Timetable Sessions</h2>
                            <p class="text-secondary mb-0" style="line-height: 1.7;">
                                Each batch follows an administratively approved weekly timetable. Attend your scheduled classroom lectures, practical labs, and interactive doubt-clearing sessions regularly. Daily attendance is systematically logged by the coordinator.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 5 --}}
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <div class="d-flex align-items-start gap-4">
                        <div class="step-number flex-shrink-0" style="background: var(--gov-green);">05</div>
                        <div>
                            <h2 class="fs-4 fw-bold text-dark mb-2">Build Capability & Track Your Growth</h2>
                            <p class="text-secondary mb-0" style="line-height: 1.7;">
                                Acquire practical confidence in competitive problem-solving, digital applications, and communication. Upon successful batch completion, students gain strong foundations to pursue competitive examinations and modern employment opportunities.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
