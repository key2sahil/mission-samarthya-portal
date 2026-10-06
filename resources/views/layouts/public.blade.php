<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title>@yield('title', 'Mission Samarthya | District Administration, Baran, Rajasthan')</title>
    <meta name="description" content="Mission Samarthya is an initiative of the District Administration, Baran, Rajasthan, driving transformative development across three pillars: Swastha Bachpan (child health), Samarth Yuva (digital learning & career guidance), and Saksham Sakhi (women SHG entrepreneurship).">
    <meta name="keywords" content="Mission Samarthya, Baran, Rajasthan, Swastha Bachpan, Samarth Yuva, Saksham Sakhi, District Administration Baran, Samarthya Kendra, स्वस्थ बचपन, समर्थ युवा, सक्षम सखी, समृद्ध बारां">
    <meta name="author" content="District Administration, Baran, Rajasthan">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph Metadata -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Mission Samarthya — स्वस्थ बचपन • समर्थ युवा • सक्षम सखी — समृद्ध बारां">
    <meta property="og:description" content="District Baran Initiative for Child Health, Youth Digital Education and Women-led Livelihoods.">
    <meta property="og:image" content="{{ asset('images/landing/mission_samarthya_banner.jpeg') }}">
    <meta property="og:url" content="{{ url()->current() }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Mission Samarthya | District Administration, Baran">
    <meta name="twitter:description" content="Empowering children, youth and women across Baran, Rajasthan.">
    <meta name="twitter:image" content="{{ asset('images/landing/mission_samarthya_banner.jpeg') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom Landing Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">

    <!-- Schema.org GovernmentService JSON-LD -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "GovernmentService",
      "name": "Mission Samarthya",
      "alternateName": "मिशन सामर्थ्य",
      "serviceType": "Public Welfare & Education Initiative",
      "provider": {
        "@type": "GovernmentOrganization",
        "name": "District Administration, Baran, Government of Rajasthan",
        "areaServed": "Baran, Rajasthan, India"
      },
      "description": "District-level flagship initiative covering Swastha Bachpan (child healthcare), Samarth Yuva (digital learning in schools), and Saksham Sakhi (women SHG entrepreneurship)."
    }
    </script>
</head>
<body class="{{ app()->getLocale() === 'hi' ? 'devanagari' : '' }}">
    <!-- Top Utility Bar -->
    @include('public.partials.topbar')

    <!-- Top Government Dignitary Masthead (Hon'ble PM & Hon'ble CM) -->
    @include('public.partials.masthead')

    <!-- Main Navigation Header -->
    @include('public.partials.header')

    <!-- Main Content Area -->
    <main id="mainContent">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('public.partials.footer')

    <!-- Lightbox Modal for Gallery with Carousel -->
    <div id="galleryModal" class="gallery-modal" role="dialog" aria-modal="true" aria-hidden="true" aria-label="Image Preview Carousel">
        <button id="modalClose" class="gallery-modal-close" aria-label="Close Preview">
            <i class="bi bi-x-lg"></i>
        </button>

        <button id="modalPrev" class="gallery-modal-nav modal-prev" aria-label="Previous Image" title="Previous Image (Left Arrow)">
            <i class="bi bi-chevron-left"></i>
        </button>

        <div class="gallery-modal-content">
            <div class="gallery-modal-media-wrapper">
                <img id="modalImg" src="" alt="Enlarged view">
            </div>
            <div class="gallery-modal-footer">
                <div class="gallery-modal-info">
                    <span id="modalCategory" class="gallery-modal-category"></span>
                    <div id="modalCaption" class="gallery-modal-caption"></div>
                </div>
                <div id="modalCounter" class="gallery-modal-counter"></div>
            </div>
        </div>

        <button id="modalNext" class="gallery-modal-nav modal-next" aria-label="Next Image" title="Next Image (Right Arrow)">
            <i class="bi bi-chevron-right"></i>
        </button>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/landing.js') }}?v={{ filemtime(public_path('js/landing.js')) }}" defer></script>
</body>
</html>
