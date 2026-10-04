@extends('landing.layouts.landing')

@section('title', 'About Mission Samarthya')
@section('meta_description', 'Learn about Mission Samarthya, an initiative of the District Administration, Baran, Rajasthan, providing educational support and competitive exam coaching.')

@section('content')
{{-- Page Header --}}
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About Mission Samarthya</li>
            </ol>
        </nav>
        <span class="section-tag">District Administration, Baran</span>
        <h1 class="section-title mb-2">About Mission Samarthya</h1>
        <p class="text-muted fs-6 mb-0" style="max-width: 720px;">
            A dedicated district initiative conceptualized to empower students and youth across Baran with quality learning, competitive examination guidance, and career development.
        </p>
    </div>
</section>

{{-- Editorial Narrative --}}
<section class="public-section bg-white">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-7">
                <h2 class="fs-3 fw-bold text-dark mb-3">Initiative Background & Purpose</h2>
                <p class="text-secondary" style="line-height: 1.8;">
                    <strong>Mission Samarthya</strong> is an initiative of the <strong>District Administration, Baran, Rajasthan</strong>, aimed at providing quality educational support, competitive examination guidance, skill development, and career-oriented learning opportunities through dedicated Samarthya Centers established across the district.
                </p>
                <p class="text-secondary" style="line-height: 1.8;">
                    The program is designed to bridge educational disparities by bringing structured mentoring and training closer to students living in rural, semi-urban, and underserved blocks of Baran. Through accountable monitoring, digital records, and standardized course deliveries, Mission Samarthya ensures that every registered participant receives impactful learning.
                </p>

                <div class="official-callout my-4">
                    <div class="official-callout-title">
                        <i class="bi bi-shield-check text-primary"></i> Official Mandate
                    </div>
                    <p class="small text-secondary mb-0">
                        Content authorized and supervised under the auspices of the District Administration, Baran. All activities and courses are tailored to serve citizens seeking career growth and competitive preparedness.
                    </p>
                </div>

                <h3 class="fs-4 fw-bold text-dark mt-4 mb-3">Core Strategic Objectives</h3>
                <ul class="list-unstyled d-flex flex-column gap-3 text-secondary">
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span><strong>Equal Opportunity in Education:</strong> Ensuring access to coaching and skill building regardless of socio-economic background or geographical location.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span><strong>Competitive Exam Guidance:</strong> Strengthening reasoning, mental ability, general awareness, and language skills for state and national examinations.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span><strong>Digital Empowerment:</strong> Imparting essential computer literacy and digital tools required for modern employment and administrative literacy.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span><strong>Community-Rooted Learning:</strong> Transforming local center infrastructure into dynamic hubs of lifelong learning and peer collaboration.</span>
                    </li>
                </ul>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4 bg-light rounded-4">
                    <div class="text-center mb-3">
                        <img src="{{ asset('images/logo.png') }}" alt="Mission Samarthya" class="img-fluid" style="max-height: 120px;">
                    </div>
                    <h4 class="fw-bold text-center fs-5 text-primary mb-3">Key Information</h4>
                    <ul class="list-group list-group-flush bg-transparent small">
                        <li class="list-group-item bg-transparent d-flex justify-content-between px-0">
                            <span class="text-muted">Initiative:</span>
                            <span class="fw-semibold">Mission Samarthya</span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between px-0">
                            <span class="text-muted">Nodal Authority:</span>
                            <span class="fw-semibold text-end">District Administration, Baran</span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between px-0">
                            <span class="text-muted">State:</span>
                            <span class="fw-semibold">Rajasthan</span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between px-0">
                            <span class="text-muted">Target Group:</span>
                            <span class="fw-semibold text-end">Students, Job Aspirants & Youth</span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between px-0">
                            <span class="text-muted">Delivery Mode:</span>
                            <span class="fw-semibold text-end">Samarthya Centers (In-Person & Mentored)</span>
                        </li>
                    </ul>

                    <div class="gov-placeholder-box mt-3 mb-0">
                        <small class="d-block fw-semibold text-dark"><i class="bi bi-info-circle me-1"></i> Official Document Citation:</small>
                        <small class="text-muted">[OFFICIAL_DESCRIPTION_REF: FRS Version 1.0 & Project Charter, District Administration Baran]</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- How Centers Operate --}}
<section class="public-section bg-alt">
    <div class="container">
        <div class="section-header text-center mx-auto" style="max-width: 720px;">
            <span class="section-tag">Operation Model</span>
            <h2 class="section-title">The Role of Samarthya Centers</h2>
            <p class="section-subtitle mx-auto">
                Samarthya Centers are the operational anchors of this mission, providing physical learning spaces and coordinator mentorship.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="gov-card">
                    <div class="gov-card-body">
                        <div class="card-icon-box">
                            <i class="bi bi-people"></i>
                        </div>
                        <h3 class="gov-card-title fs-5">Dedicated Coordinators</h3>
                        <p class="gov-card-text small">
                            Each center is managed by an assigned Center Coordinator responsible for student enrollment, timetable planning, daily sessions, and attendance tracking.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="gov-card">
                    <div class="gov-card-body">
                        <div class="card-icon-box" style="background: #eaf6ee; color: var(--gov-green);">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <h3 class="gov-card-title fs-5">Structured Batches</h3>
                        <p class="gov-card-text small">
                            Academic sessions are conducted through pre-planned batches with defined capacities, approved timetables, and structured completion goals.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="gov-card">
                    <div class="gov-card-body">
                        <div class="card-icon-box" style="background: #fff3e0; color: var(--gov-accent);">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h3 class="gov-card-title fs-5">Administrative Oversight</h3>
                        <p class="gov-card-text small">
                            The District Administration monitors center performance, batch completions, and attendance compliance via a centralized administrative portal.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
