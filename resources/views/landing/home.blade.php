@extends('landing.layouts.landing')

@section('title', 'Empowering Learning. Building Opportunities.')

@section('content')
{{-- 1. Hero Section --}}
<section class="hero-section" aria-label="Hero Introduction">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-badge">
                    <i class="bi bi-award-fill"></i>
                    <span>District Administration Baran Initiative</span>
                </div>
                <h1 class="hero-title">
                    Mission Samarthya<br>
                    <span class="highlight">Empowering Learning.</span><br>
                    Building Opportunities.
                </h1>
                <p class="hero-lead">
                    An affirmative initiative of the District Administration, Baran, providing quality educational guidance, competitive examination support, and skill development through dedicated Samarthya Centers established across the district.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('landing.centers.index') }}" class="btn-hero-primary">
                        <i class="bi bi-geo-alt-fill"></i> Explore Samarthya Centers
                    </a>
                    <a href="{{ route('landing.courses.index') }}" class="btn-hero-secondary">
                        <i class="bi bi-journal-bookmark-fill"></i> Explore Courses
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-visual-card">
                    <div class="hero-visual-header">
                        <div class="icon-circle">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Samarthya Pillars</h5>
                            <small class="text-white-50">District Baran Educational Framework</small>
                        </div>
                    </div>
                    <div class="hero-pill-list">
                        <div class="hero-pill-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <div>
                                <div class="fw-bold small">Exam Preparation</div>
                                <div class="text-white-50" style="font-size: 0.72rem;">Competitive guidance</div>
                            </div>
                        </div>
                        <div class="hero-pill-item">
                            <i class="bi bi-laptop"></i>
                            <div>
                                <div class="fw-bold small">Digital Skills</div>
                                <div class="text-white-50" style="font-size: 0.72rem;">Modern literacy</div>
                            </div>
                        </div>
                        <div class="hero-pill-item">
                            <i class="bi bi-chat-quote-fill"></i>
                            <div>
                                <div class="fw-bold small">Communication</div>
                                <div class="text-white-50" style="font-size: 0.72rem;">Spoken English & GK</div>
                            </div>
                        </div>
                        <div class="hero-pill-item">
                            <i class="bi bi-compass-fill"></i>
                            <div>
                                <div class="fw-bold small">Career Guidance</div>
                                <div class="text-white-50" style="font-size: 0.72rem;">Mentorship & pathways</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-top border-white border-opacity-10 d-flex justify-content-between align-items-center">
                        <span class="small text-white-50"><i class="bi bi-building me-1"></i> Public Centers Across Baran</span>
                        <a href="{{ route('about') }}" class="small text-warning text-decoration-none fw-semibold">
                            Learn more <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. Quick Information / Impact Stats Bar --}}
<div class="container">
    <div class="stats-ribbon" role="region" aria-label="Key Statistics">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="stat-item">
                    <div class="stat-icon primary">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">
                            @if($stats['centers_count'] > 0)
                                <span class="counter-value" data-target="{{ $stats['centers_count'] }}">{{ $stats['centers_count'] }}</span>+
                            @else
                                <span>[XX]+</span>
                            @endif
                        </div>
                        <div class="stat-label">Samarthya Centers</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-item">
                    <div class="stat-icon accent">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">
                            @if($stats['courses_count'] > 0)
                                <span class="counter-value" data-target="{{ $stats['courses_count'] }}">{{ $stats['courses_count'] }}</span>+
                            @else
                                <span>[XX]+</span>
                            @endif
                        </div>
                        <div class="stat-label">Active Courses</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-item">
                    <div class="stat-icon green">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">
                            @if($stats['participants_count'] > 0)
                                <span class="counter-value" data-target="{{ $stats['participants_count'] }}">{{ $stats['participants_count'] }}</span>+
                            @else
                                <span>[XX]+</span>
                            @endif
                        </div>
                        <div class="stat-label">Participants Enrolled</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-item">
                    <div class="stat-icon purple">
                        <i class="bi bi-calendar2-week"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">
                            @if($stats['batches_count'] > 0)
                                <span class="counter-value" data-target="{{ $stats['batches_count'] }}">{{ $stats['batches_count'] }}</span>+
                            @else
                                <span>[XX]+</span>
                            @endif
                        </div>
                        <div class="stat-label">Active Batches</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 3. About Mission Samarthya Section --}}
<section class="public-section bg-white" aria-labelledby="about-title">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="pe-lg-4">
                    <span class="section-tag">District Initiative</span>
                    <h2 id="about-title" class="section-title">Bridging Opportunity Through Community Learning</h2>
                    <p class="text-secondary mt-3" style="line-height: 1.75;">
                        Mission Samarthya is an initiative conceptualized and driven by the <strong>District Administration, Baran</strong>. The mission establishes community-level Samarthya Centers to deliver structured learning assistance, competitive examination mentoring, digital empowerment, and career-oriented skill development to the youth of Baran.
                    </p>
                    <p class="text-secondary" style="line-height: 1.75;">
                        Through transparent management, standardized curricula, and accountable tracking, Mission Samarthya ensures equitable access to modern educational resources for students across all blocks of the district.
                    </p>

                    <div class="official-callout">
                        <div class="official-callout-title">
                            <i class="bi bi-patch-check-fill text-primary"></i> District Administration Mandate
                        </div>
                        <p class="small text-secondary mb-0">
                            Dedicated to fostering youth empowerment, academic readiness, and self-reliance through grassroots educational centers.
                        </p>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('about') }}" class="btn btn-outline-primary px-4 py-2 fw-semibold">
                            Read Complete Overview <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="gov-card">
                            <div class="gov-card-body">
                                <div class="card-icon-box">
                                    <i class="bi bi-mortarboard"></i>
                                </div>
                                <h3 class="gov-card-title fs-5">Academic Support</h3>
                                <p class="gov-card-text small">
                                    Targeted coaching in reasoning, mental ability, general knowledge, and spoken English for competitive exams.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="gov-card">
                            <div class="gov-card-body">
                                <div class="card-icon-box" style="background: #eaf6ee; color: var(--gov-green);">
                                    <i class="bi bi-laptop"></i>
                                </div>
                                <h3 class="gov-card-title fs-5">Digital Literacy</h3>
                                <p class="gov-card-text small">
                                    Fundamental computer knowledge, internet navigation, and basic digital competencies for modern employment.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="gov-card">
                            <div class="gov-card-body">
                                <div class="card-icon-box" style="background: #fff3e0; color: var(--gov-accent);">
                                    <i class="bi bi-compass"></i>
                                </div>
                                <h3 class="gov-card-title fs-5">Career Guidance</h3>
                                <p class="gov-card-text small">
                                    Structured career counseling to guide students toward higher education pathways and government opportunities.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="gov-card">
                            <div class="gov-card-body">
                                <div class="card-icon-box" style="background: #f3e8ff; color: #7e22ce;">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <h3 class="gov-card-title fs-5">Local Access</h3>
                                <p class="gov-card-text small">
                                    Centers established right within blocks and villages so learners do not face geographical hurdles.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. How It Works (Citizen Process) --}}
<section class="public-section bg-alt" aria-labelledby="process-title">
    <div class="container">
        <div class="section-header text-center mx-auto" style="max-width: 720px;">
            <span class="section-tag">Citizen Guide</span>
            <h2 id="process-title" class="section-title">How To Join & Learn</h2>
            <p class="section-subtitle mx-auto">
                A simple, transparent 5-step process designed for students and citizens across Baran District to access Samarthya Centers.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4 col-lg-2-4 col-sm-6">
                <div class="step-card">
                    <div class="step-number">01</div>
                    <h3 class="step-title">Locate Center</h3>
                    <p class="step-desc">Find your nearest Samarthya Center in your block or village.</p>
                </div>
            </div>

            <div class="col-md-4 col-lg-2-4 col-sm-6">
                <div class="step-card">
                    <div class="step-number">02</div>
                    <h3 class="step-title">Choose Course</h3>
                    <p class="step-desc">Select a course tailored to your educational goals or exam focus.</p>
                </div>
            </div>

            <div class="col-md-4 col-lg-2-4 col-sm-6">
                <div class="step-card">
                    <div class="step-number">03</div>
                    <h3 class="step-title">Register & Enroll</h3>
                    <p class="step-desc">Visit the center and register with the Center Coordinator for an active batch.</p>
                </div>
            </div>

            <div class="col-md-4 col-lg-2-4 col-sm-6">
                <div class="step-card">
                    <div class="step-number">04</div>
                    <h3 class="step-title">Attend Sessions</h3>
                    <p class="step-desc">Participate in regular timetable sessions and practical workshops.</p>
                </div>
            </div>

            <div class="col-md-4 col-lg-2-4 col-sm-6">
                <div class="step-card">
                    <div class="step-number">05</div>
                    <h3 class="step-title">Learn & Excel</h3>
                    <p class="step-desc">Gain skills, track your progress, and build a brighter career foundation.</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('how-it-works') }}" class="btn btn-link text-decoration-none fw-semibold">
                View detailed step instructions <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    </div>
</section>

{{-- 5. Courses Showcase Section --}}
<section class="public-section bg-white" aria-labelledby="courses-title">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end section-header">
            <div>
                <span class="section-tag">Learning Pathways</span>
                <h2 id="courses-title" class="section-title">Official Courses Offered</h2>
                <p class="section-subtitle mb-0">Curated curricula aimed at skill enhancement and competitive readiness.</p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('landing.courses.index') }}" class="btn btn-outline-primary fw-semibold">
                    View All Courses <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            @forelse($featuredCourses as $course)
                <div class="col-md-6 col-lg-3">
                    <div class="gov-card">
                        <div class="gov-card-body">
                            <div class="card-icon-box">
                                <i class="bi bi-book-half"></i>
                            </div>
                            <h3 class="gov-card-title fs-5">{{ $course->course_name }}</h3>
                            <p class="gov-card-text small">
                                {{ $course->description ?: '[OFFICIAL_DESCRIPTION: Course details provided at Samarthya Centers]' }}
                            </p>
                            <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top border-light-subtle">
                                <span class="badge bg-primary-subtle text-primary">
                                    <i class="bi bi-calendar3 me-1"></i> {{ $course->batches_count }} Batches
                                </span>
                                <a href="{{ route('landing.courses.show', $course) }}" class="text-primary fw-semibold small text-decoration-none">
                                    Details <i class="bi bi-chevron-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="gov-placeholder-box text-center">
                        <i class="bi bi-info-circle me-1"></i>
                        [COURSES_CATALOGUE_INITIALIZING]: Course masters are currently being configured in the system.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 6. Samarthya Centers Preview --}}
<section class="public-section bg-alt" aria-labelledby="centers-preview-title">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end section-header">
            <div>
                <span class="section-tag">District Network</span>
                <h2 id="centers-preview-title" class="section-title">Samarthya Centers Across Baran</h2>
                <p class="section-subtitle mb-0">Established across blocks to serve rural and urban youth alike.</p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('landing.centers.index') }}" class="btn btn-outline-primary fw-semibold">
                    Search All Centers <i class="bi bi-geo-alt ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            @forelse($featuredCenters as $center)
                <div class="col-lg-4 col-md-6">
                    <div class="gov-card">
                        <div class="gov-card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    <i class="bi bi-check-circle me-1"></i> Active Center
                                </span>
                                <span class="badge bg-light text-secondary border">
                                    {{ $center->center_code }}
                                </span>
                            </div>
                            <h3 class="gov-card-title fs-5 mt-2">{{ $center->center_name }}</h3>
                            <p class="text-secondary small mb-2">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                {{ $center->village ? $center->village . ', ' : '' }}Block: {{ $center->block ?? 'Baran' }}, District: Baran
                            </p>
                            @if($center->address)
                                <p class="text-muted small mb-3">
                                    {{ Str::limit($center->address, 90) }}
                                </p>
                            @endif

                            <div class="mt-auto pt-3 border-top border-light-subtle d-flex justify-content-between align-items-center">
                                <span class="small text-muted">
                                    <i class="bi bi-layers me-1"></i> {{ $center->activeBatches->count() }} Active Batches
                                </span>
                                <a href="{{ route('landing.centers.show', $center->center_code) }}" class="btn btn-sm btn-outline-primary">
                                    View Center <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="gov-placeholder-box text-center">
                        <i class="bi bi-info-circle me-1"></i>
                        [SAMARTHYA_CENTERS_DIRECTORY]: Centers are actively being onboarded across Baran District blocks.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 7. Call To Action Banner --}}
<section class="public-section py-5" aria-label="Call to Action">
    <div class="container">
        <div class="gov-cta-section text-center p-5">
            <div class="mx-auto" style="max-width: 680px;">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3">
                    <i class="bi bi-flag-fill me-1"></i> Government of Rajasthan
                </span>
                <h2 class="text-white fw-bold mb-3 fs-1">Explore Learning Opportunities at Samarthya Centers</h2>
                <p class="text-white-50 mb-4 fs-6">
                    Connect with your nearest Samarthya Center to access structured learning, competitive test support, and digital career readiness.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('landing.centers.index') }}" class="btn-hero-primary">
                        <i class="bi bi-geo-alt-fill"></i> Find Nearest Center
                    </a>
                    <a href="{{ route('landing.courses.index') }}" class="btn-hero-secondary">
                        <i class="bi bi-book"></i> Browse All Courses
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
