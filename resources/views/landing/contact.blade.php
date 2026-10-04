@extends('landing.layouts.landing')

@section('title', 'Contact & Helpdesk')
@section('meta_description', 'Official contact information and administrative address for Mission Samarthya, District Administration, Baran, Rajasthan.')

@section('content')
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contact</li>
            </ol>
        </nav>
        <span class="section-tag">District Administration Baran</span>
        <h1 class="section-title mb-2">Contact & Information Desk</h1>
        <p class="text-muted fs-6 mb-0" style="max-width: 720px;">
            Get in touch with the District Administration, Baran for queries regarding Mission Samarthya programs and centers.
        </p>
    </div>
</section>

<section class="public-section bg-alt">
    <div class="container">
        <div class="row g-4">
            {{-- Contact Information Cards --}}
            <div class="col-lg-5">
                {{-- Card 1: Official Secretariat --}}
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="card-icon-box mb-0" style="background: #eef4ff; color: var(--gov-primary);">
                            <i class="bi bi-building"></i>
                        </div>
                        <div>
                            <h2 class="fs-5 fw-bold text-dark mb-0">District Collectorate</h2>
                            <small class="text-muted">Nodal Administrative Headquarters</small>
                        </div>
                    </div>
                    <p class="text-secondary small mb-3" style="line-height: 1.7;">
                        <strong>District Administration, Baran</strong><br>
                        Mini Secretariat, Baran,<br>
                        Rajasthan — 325205, India
                    </p>

                    <div class="border-top pt-3 small text-secondary">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-clock text-primary"></i>
                            <span>Office Hours: Monday - Friday (09:30 AM to 06:00 PM)</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-calendar-x text-muted"></i>
                            <span>Closed on Saturdays, Sundays & Gazetted Holidays</span>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Contact Placeholders per Section 2 & 22 --}}
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h3 class="fs-5 fw-bold text-dark mb-3">Direct Communication Channels</h3>
                    
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-3 text-secondary">
                        <li class="d-flex align-items-start gap-3">
                            <i class="bi bi-envelope-at-fill text-warning fs-5"></i>
                            <div>
                                <span class="d-block fw-semibold text-dark">Official Email</span>
                                <span class="text-muted">[OFFICIAL_EMAIL]</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <i class="bi bi-telephone-fill text-success fs-5"></i>
                            <div>
                                <span class="d-block fw-semibold text-dark">Administrative Helpline</span>
                                <span class="text-muted">[OFFICIAL_CONTACT_NUMBER]</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <i class="bi bi-info-circle-fill text-info fs-5"></i>
                            <div>
                                <span class="d-block fw-semibold text-dark">Local Center Queries</span>
                                <span class="text-muted">Inquire directly at your nearest Samarthya Center Coordinator office</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Form or Citizen Inquiry Guide --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <h3 class="fs-4 fw-bold text-dark mb-2">Citizen Inquiry & Guidance</h3>
                    <p class="text-secondary small mb-4">
                        For questions concerning admission into Mission Samarthya batches, please consult the steps below or visit the Mini Secretariat, Baran.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <h4 class="fs-6 fw-bold text-primary mb-1"><i class="bi bi-1-circle-fill me-1"></i> Center Locations</h4>
                                <p class="small text-muted mb-2">Looking for a center in your block or village?</p>
                                <a href="{{ route('landing.centers.index') }}" class="btn btn-sm btn-outline-primary">
                                    Search Centers Directory
                                </a>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <h4 class="fs-6 fw-bold text-primary mb-1"><i class="bi bi-2-circle-fill me-1"></i> Course Offerings</h4>
                                <p class="small text-muted mb-2">Need details on subjects and batch capacities?</p>
                                <a href="{{ route('landing.courses.index') }}" class="btn btn-sm btn-outline-primary">
                                    View Approved Courses
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="official-callout my-2">
                        <div class="official-callout-title">
                            <i class="bi bi-shield-check text-primary"></i> Verification Notice
                        </div>
                        <p class="small text-secondary mb-0">
                            Mission Samarthya is a public initiative organized by the District Administration, Baran. All inquiries regarding coordinator assignments, batch admissions, and center inspections are handled under administrative supervision.
                        </p>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span class="small text-muted">
                            <i class="bi bi-link-45deg me-1"></i> Official Portal:
                            <a href="https://baran.rajasthan.gov.in" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                                baran.rajasthan.gov.in
                            </a>
                        </span>
                        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-house-door me-1"></i> Return Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
