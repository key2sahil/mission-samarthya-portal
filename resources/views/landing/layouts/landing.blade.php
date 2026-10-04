<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    {{-- SEO Foundations --}}
    <title>@yield('title', 'Empowering Learning & Building Opportunities') | Mission Samarthya — District Administration, Baran</title>
    <meta name="description" content="@yield('meta_description', 'Mission Samarthya is an initiative of the District Administration, Baran, Rajasthan, providing quality educational support, competitive examination guidance, and skill development through Samarthya Centers.')">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph & Twitter Cards --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Mission Samarthya | District Administration, Baran')">
    <meta property="og:description" content="@yield('meta_description', 'Quality educational support and competitive exam guidance through dedicated Samarthya Centers in Baran, Rajasthan.')">
    <meta property="og:image" content="{{ asset('images/logo.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3.3 & Bootstrap Icons CDN (Zero build dependencies) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Centralized Landing Design System CSS --}}
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">

    @stack('styles')
</head>
<body>
    {{-- WCAG Accessibility Skip Link --}}
    <a href="#main-content" class="skip-to-content">Skip to main content</a>

    {{-- Header --}}
    @include('landing.partials.header')

    {{-- Main Content Target --}}
    <main id="main-content" role="main">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('landing.partials.footer')

    {{-- Bootstrap 5.3.3 JS Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    {{-- Landing Page Vanilla JS --}}
    <script src="{{ asset('js/landing.js') }}"></script>

    @stack('scripts')
</body>
</html>
