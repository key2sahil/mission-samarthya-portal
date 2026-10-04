{{-- Government Utility Bar --}}
<div class="gov-utility-bar">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2 text-truncate">
            <span class="fw-semibold"><i class="bi bi-shield-check text-warning me-1"></i>District Administration, Baran</span>
            <span class="text-white-50 d-none d-sm-inline">|</span>
            <span class="d-none d-sm-inline text-white-50">Government of Rajasthan</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            {{-- Accessibility controls --}}
            <div class="gov-accessibility-controls d-none d-md-flex align-items-center" aria-label="Accessibility Controls">
                <span class="me-1 text-white-50">Text:</span>
                <button type="button" id="font-normal" title="Normal Font Size" aria-label="Standard Font Size">A</button>
                <button type="button" id="font-plus" title="Large Font Size" aria-label="Increase Font Size">A+</button>
                <button type="button" id="toggle-contrast" title="Toggle High Contrast" aria-label="Toggle High Contrast" class="ms-2">
                    <i class="bi bi-circle-half"></i> Contrast
                </button>
            </div>
            {{-- Language indicator --}}
            <div class="dropdown">
                <button class="btn btn-sm text-white dropdown-toggle py-0 px-1 border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.8125rem;">
                    <i class="bi bi-translate me-1"></i> {{ strtoupper(app()->getLocale() ?? 'EN') }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><a class="dropdown-item {{ app()->getLocale() === 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}">English</a></li>
                    <li><a class="dropdown-item {{ app()->getLocale() === 'hi' ? 'active' : '' }}" href="{{ route('lang.switch', 'hi') }}">हिन्दी (Hindi)</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- Main Sticky Navigation Bar --}}
<header>
    <nav class="navbar navbar-expand-lg gov-navbar" aria-label="Main Navigation">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Mission Samarthya Official Logo" class="brand-logo">
                <div class="brand-details">
                    <span class="brand-name">Mission Samarthya</span>
                    <span class="brand-sub">District Baran Initiative</span>
                    <span class="brand-district">Government of Rajasthan</span>
                </div>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLandingNav" aria-controls="navbarLandingNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list fs-2 text-primary"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarLandingNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                            About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('landing.centers.*') ? 'active' : '' }}" href="{{ route('landing.centers.index') }}">
                            Samarthya Centers
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('landing.courses.*') ? 'active' : '' }}" href="{{ route('landing.courses.index') }}">
                            Courses
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('how-it-works') ? 'active' : '' }}" href="{{ route('how-it-works') }}">
                            How It Works
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('activities') ? 'active' : '' }}" href="{{ route('activities') }}">
                            Activities
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('announcements') ? 'active' : '' }}" href="{{ route('announcements') }}">
                            Announcements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                            Contact
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-portal-login">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-portal-login">
                                <i class="bi bi-lock-fill"></i> Portal Login
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
