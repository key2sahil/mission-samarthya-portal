@extends('landing.layouts.landing')

@section('title', 'Announcements & Circulars')
@section('meta_description', 'Official announcements, admission schedules, and circulars for Mission Samarthya from District Administration, Baran.')

@section('content')
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Announcements</li>
            </ol>
        </nav>
        <span class="section-tag">Official Notices</span>
        <h1 class="section-title mb-2">Announcements & Circulars</h1>
        <p class="text-muted fs-6 mb-0" style="max-width: 720px;">
            Official circulars, batch commencement schedules, and notifications issued by the District Administration, Baran regarding Mission Samarthya.
        </p>
    </div>
</section>

<section class="public-section bg-alt">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                {{-- Polished Official Empty State per Section 18 --}}
                <div class="card border-0 shadow-sm rounded-4 p-5 bg-white text-center">
                    <div class="gov-empty-icon mx-auto mb-3" style="width: 72px; height: 72px; font-size: 2rem; background: #eff6ff; color: var(--gov-primary);">
                        <i class="bi bi-bell-slash"></i>
                    </div>
                    <h2 class="fs-4 fw-bold text-dark mb-2">No announcements available at this time.</h2>
                    <p class="text-secondary small mx-auto mb-4" style="max-width: 480px; line-height: 1.7;">
                        Official press releases, admission cycles, and special notices issued by the District Collectorate / District Administration Baran will be published directly on this notice board.
                    </p>

                    <div class="p-4 bg-light rounded-3 text-start small mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-semibold">
                            <i class="bi bi-info-circle-fill"></i> Upcoming Information Channels
                        </div>
                        <ul class="mb-0 ps-3 text-secondary" style="line-height: 1.8;">
                            <li>Batch commencement schedules will be posted here and at respective Samarthya Centers.</li>
                            <li>For immediate inquiries about course schedules in your block, visit your nearest center or contact the District Administration helpline.</li>
                        </ul>
                    </div>

                    <div>
                        <a href="{{ route('landing.centers.index') }}" class="btn btn-primary fw-semibold px-4">
                            <i class="bi bi-geo-alt-fill me-1"></i> View Samarthya Centers
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-secondary px-4 ms-2">
                            Contact Administration
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
