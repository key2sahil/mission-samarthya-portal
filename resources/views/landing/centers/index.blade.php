@extends('landing.layouts.landing')

@section('title', 'Samarthya Centers Directory')
@section('meta_description', 'Locate Samarthya Centers across Baran District, Rajasthan. Search centers by block and village to find accessible learning facilities.')

@section('content')
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Samarthya Centers</li>
            </ol>
        </nav>
        <span class="section-tag">District Learning Network</span>
        <h1 class="section-title mb-2">Find a Samarthya Center</h1>
        <p class="text-muted fs-6 mb-0" style="max-width: 720px;">
            Search and locate dedicated Samarthya Centers across the blocks and villages of Baran District, Rajasthan.
        </p>
    </div>
</section>

{{-- Filter & Search Form --}}
<section class="py-4 bg-light border-bottom">
    <div class="container">
        <form method="GET" action="{{ route('landing.centers.index') }}" class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Search by Center Name, Village, Code..." aria-label="Search Centers">
                </div>
            </div>

            <div class="col-md-4">
                <select name="block" class="form-select" aria-label="Filter by Block">
                    <option value="">All Blocks in Baran</option>
                    @foreach($blocks as $blk)
                        <option value="{{ $blk }}" {{ request('block') == $blk ? 'selected' : '' }}>Block: {{ $blk }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary fw-semibold flex-grow-1">
                    <i class="bi bi-funnel-fill me-1"></i> Filter
                </button>
                @if(request()->filled('search') || request()->filled('block'))
                    <a href="{{ route('landing.centers.index') }}" class="btn btn-outline-secondary" title="Reset Filters">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</section>

{{-- Centers Cards --}}
<section class="public-section bg-alt">
    <div class="container">
        <div class="row g-4">
            @forelse($centers as $center)
                <div class="col-lg-4 col-md-6">
                    <div class="gov-card">
                        <div class="gov-card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    <i class="bi bi-check-circle me-1"></i> Active Center
                                </span>
                                <span class="badge bg-light text-secondary border">
                                    {{ $center->center_code }}
                                </span>
                            </div>

                            <h2 class="gov-card-title fs-5 mt-2 mb-1">{{ $center->center_name }}</h2>
                            <p class="text-secondary small mb-3">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                {{ $center->village ? $center->village . ', ' : '' }}Block: {{ $center->block ?? 'Baran' }}, Baran (Raj.)
                            </p>

                            @if($center->building_name)
                                <div class="small text-muted mb-2">
                                    <i class="bi bi-building me-1"></i> {{ $center->building_name }}
                                </div>
                            @endif

                            @if($center->address)
                                <p class="text-muted small mb-3">
                                    {{ Str::limit($center->address, 80) }}
                                </p>
                            @endif

                            <div class="mt-auto pt-3 border-top border-light-subtle d-flex justify-content-between align-items-center">
                                <span class="badge bg-primary-subtle text-primary">
                                    <i class="bi bi-layers me-1"></i> {{ $center->activeBatches->count() }} Batches Running
                                </span>
                                <a href="{{ route('landing.centers.show', $center->center_code) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="gov-empty-state">
                        <div class="gov-empty-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h3 class="gov-empty-title">No Samarthya Centers Found</h3>
                        <p class="gov-empty-text">
                            @if(request()->filled('search') || request()->filled('block'))
                                No centers matched your filter criteria. Try adjusting the block or clearing the search terms.
                            @else
                                [SAMARTHYA_CENTERS_DIRECTORY]: Centers are actively being configured by the District Administration.
                            @endif
                        </p>
                        @if(request()->filled('search') || request()->filled('block'))
                            <div class="mt-3">
                                <a href="{{ route('landing.centers.index') }}" class="btn btn-outline-primary btn-sm">Clear All Filters</a>
                            </div>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($centers->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $centers->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</section>
@endsection
