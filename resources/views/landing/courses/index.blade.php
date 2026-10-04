@extends('landing.layouts.landing')

@section('title', 'Course Masters & Learning Opportunities')
@section('meta_description', 'Explore official courses offered under Mission Samarthya by District Administration, Baran, including Spoken English, Reasoning, General Knowledge, and Computer Skills.')

@section('content')
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Courses</li>
            </ol>
        </nav>
        <span class="section-tag">Academic Curricula</span>
        <h1 class="section-title mb-2">Courses & Learning Programs</h1>
        <p class="text-muted fs-6 mb-0" style="max-width: 720px;">
            Standardized course offerings delivered across Samarthya Centers to prepare students for competitive examinations and digital competence.
        </p>
    </div>
</section>

{{-- Course Grid --}}
<section class="public-section bg-alt">
    <div class="container">
        <div class="row g-4">
            @forelse($courses as $course)
                <div class="col-lg-6">
                    <div class="gov-card">
                        <div class="gov-card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="card-icon-box mb-0">
                                    <i class="bi bi-book-half"></i>
                                </div>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    <i class="bi bi-check-circle me-1"></i> Active Course
                                </span>
                            </div>

                            <h2 class="gov-card-title fs-4 mb-2">{{ $course->course_name }}</h2>
                            <p class="gov-card-text text-secondary">
                                {{ $course->description ?: '[OFFICIAL_DESCRIPTION: Course curriculum and study modules are administered at authorized Samarthya Centers]' }}
                            </p>

                            <div class="p-3 bg-light rounded-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                                <div>
                                    <span class="text-muted d-block">Batches Running:</span>
                                    <strong class="text-primary fs-6">{{ $course->batches_count }} Active Batch{{ $course->batches_count === 1 ? '' : 'es' }}</strong>
                                </div>
                                <div>
                                    <span class="text-muted d-block">Delivery Mode:</span>
                                    <strong class="text-dark">Samarthya Centers</strong>
                                </div>
                                <div>
                                    <span class="text-muted d-block">District:</span>
                                    <strong class="text-dark">Baran</strong>
                                </div>
                            </div>

                            <div class="mt-auto d-flex justify-content-between align-items-center pt-2">
                                <a href="{{ route('landing.courses.show', $course) }}" class="btn btn-primary fw-semibold px-4">
                                    View Course Details <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                                <a href="{{ route('landing.centers.index') }}" class="btn btn-link text-decoration-none small text-muted">
                                    Find Centers Offering This <i class="bi bi-geo-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="gov-empty-state">
                        <div class="gov-empty-icon">
                            <i class="bi bi-journal-x"></i>
                        </div>
                        <h3 class="gov-empty-title">No Courses Displayed</h3>
                        <p class="gov-empty-text">
                            No active courses are currently available for public view. Please check back shortly or visit your nearest Samarthya Center.
                        </p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
