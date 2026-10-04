@extends('landing.layouts.landing')

@section('title', 'Activities & Workshops')
@section('meta_description', 'Academic activities, special workshops, and career readiness events organized at Samarthya Centers in Baran District.')

@section('content')
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Activities</li>
            </ol>
        </nav>
        <span class="section-tag">Center Engagement</span>
        <h1 class="section-title mb-2">Activities & Learning Events</h1>
        <p class="text-muted fs-6 mb-0" style="max-width: 720px;">
            Workshops, peer group sessions, and career guidance events organized across Samarthya Centers under Mission Samarthya.
        </p>
    </div>
</section>

<section class="public-section bg-alt">
    <div class="container">
        {{-- CMS Future Integration Notice per Section 17 --}}
        <div class="alert alert-info border-0 shadow-sm rounded-4 p-4 mb-4 d-flex align-items-start gap-3">
            <i class="bi bi-info-circle-fill fs-3 text-primary mt-1"></i>
            <div>
                <h2 class="fs-6 fw-bold mb-1">Administrative Note — Activities Module</h2>
                <p class="small mb-0 text-secondary">
                    Official activities are organized locally by Center Coordinators and supervised by the District Administration. The activity feed below represents the approved structural event types. Scheduled activities will be updated via the upcoming administrative management portal.
                </p>
            </div>
        </div>

        <div class="row g-4">
            {{-- Activity Card 1 --}}
            <div class="col-lg-4 col-md-6">
                <div class="gov-card">
                    <div class="gov-card-body p-4">
                        <div class="card-icon-box" style="background: #eef4ff; color: var(--gov-primary);">
                            <i class="bi bi-person-workspace"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary mb-2">Academic Workshop</span>
                        <h3 class="gov-card-title fs-5">Competitive Exam Mentoring Sessions</h3>
                        <p class="gov-card-text small">
                            Intensive doubt-clearing sessions focused on logical reasoning, analytical aptitude, and time management strategies for public competitive tests.
                        </p>
                        <div class="mt-auto pt-3 border-top border-light-subtle d-flex justify-content-between text-muted small">
                            <span><i class="bi bi-geo-alt me-1"></i> Samarthya Centers</span>
                            <span>[SCHEDULED_EVENT]</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Activity Card 2 --}}
            <div class="col-lg-4 col-md-6">
                <div class="gov-card">
                    <div class="gov-card-body p-4">
                        <div class="card-icon-box" style="background: #eaf6ee; color: var(--gov-green);">
                            <i class="bi bi-laptop"></i>
                        </div>
                        <span class="badge bg-success-subtle text-success mb-2">Digital Literacy</span>
                        <h3 class="gov-card-title fs-5">Hands-on Computer Literacy Labs</h3>
                        <p class="gov-card-text small">
                            Interactive practical lab exercises covering office tools, internet searching, online government application portals, and cyber safety basics.
                        </p>
                        <div class="mt-auto pt-3 border-top border-light-subtle d-flex justify-content-between text-muted small">
                            <span><i class="bi bi-geo-alt me-1"></i> Computer Labs</span>
                            <span>[SCHEDULED_EVENT]</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Activity Card 3 --}}
            <div class="col-lg-4 col-md-6">
                <div class="gov-card">
                    <div class="gov-card-body p-4">
                        <div class="card-icon-box" style="background: #fff3e0; color: var(--gov-accent);">
                            <i class="bi bi-chat-quote"></i>
                        </div>
                        <span class="badge bg-warning-subtle text-warning-emphasis mb-2">Language & Soft Skills</span>
                        <h3 class="gov-card-title fs-5">Spoken English & Communication Circles</h3>
                        <p class="gov-card-text small">
                            Peer dialogue exercises, vocabulary building, and conversational practice to foster public speaking confidence among rural and semi-urban learners.
                        </p>
                        <div class="mt-auto pt-3 border-top border-light-subtle d-flex justify-content-between text-muted small">
                            <span><i class="bi bi-geo-alt me-1"></i> Center Hall</span>
                            <span>[SCHEDULED_EVENT]</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Activity Card 4 --}}
            <div class="col-lg-4 col-md-6">
                <div class="gov-card">
                    <div class="gov-card-body p-4">
                        <div class="card-icon-box" style="background: #f3e8ff; color: #7e22ce;">
                            <i class="bi bi-compass"></i>
                        </div>
                        <span class="badge bg-secondary-subtle text-secondary mb-2">Career Counseling</span>
                        <h3 class="gov-card-title fs-5">Higher Education & Career Guidance</h3>
                        <p class="gov-card-text small">
                            Special seminars highlighting higher education scholarships, vocational pathways, state employment schemes, and career planning.
                        </p>
                        <div class="mt-auto pt-3 border-top border-light-subtle d-flex justify-content-between text-muted small">
                            <span><i class="bi bi-geo-alt me-1"></i> Baran Blocks</span>
                            <span>[SCHEDULED_EVENT]</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Activity Card 5 --}}
            <div class="col-lg-4 col-md-6">
                <div class="gov-card">
                    <div class="gov-card-body p-4">
                        <div class="card-icon-box" style="background: #e0f2fe; color: #0369a1;">
                            <i class="bi bi-clipboard2-check"></i>
                        </div>
                        <span class="badge bg-info-subtle text-info-emphasis mb-2">Assessment</span>
                        <h3 class="gov-card-title fs-5">Periodic Knowledge Mock Tests</h3>
                        <p class="gov-card-text small">
                            Structured mock examinations to measure student progress in general knowledge, reasoning, and grammar under real test conditions.
                        </p>
                        <div class="mt-auto pt-3 border-top border-light-subtle d-flex justify-content-between text-muted small">
                            <span><i class="bi bi-geo-alt me-1"></i> All Centers</span>
                            <span>[SCHEDULED_EVENT]</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Activity Card 6 --}}
            <div class="col-lg-4 col-md-6">
                <div class="gov-card">
                    <div class="gov-card-body p-4">
                        <div class="card-icon-box" style="background: #fee2e2; color: #b91c1c;">
                            <i class="bi bi-people"></i>
                        </div>
                        <span class="badge bg-danger-subtle text-danger mb-2">Community Engagement</span>
                        <h3 class="gov-card-title fs-5">Parent & Youth Motivation Meets</h3>
                        <p class="gov-card-text small">
                            Community interactive meetings to inform parents about educational opportunities and encourage sustained student participation.
                        </p>
                        <div class="mt-auto pt-3 border-top border-light-subtle d-flex justify-content-between text-muted small">
                            <span><i class="bi bi-geo-alt me-1"></i> Village Centers</span>
                            <span>[SCHEDULED_EVENT]</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
