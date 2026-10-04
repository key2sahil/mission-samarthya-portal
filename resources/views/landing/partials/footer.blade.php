<footer class="gov-footer" role="contentinfo">
    <div class="container">
        <div class="row g-4 justify-content-between">
            {{-- Column 1: Official Identity --}}
            <div class="col-lg-4 col-md-6">
                <div class="gov-footer-brand">
                    <img src="{{ asset('images/logo.png') }}" alt="Mission Samarthya Emblem">
                    <div>
                        <div class="gov-footer-title">Mission Samarthya</div>
                        <div class="gov-footer-sub">District Administration, Baran</div>
                    </div>
                </div>
                <p class="text-secondary small mt-3 pe-lg-3" style="line-height: 1.65;">
                    An affirmative initiative by the District Administration, Baran (Rajasthan), establishing dedicated Samarthya Centers to provide quality educational support, competitive examination guidance, and digital skill empowerment for youth and citizens.
                </p>
                <div class="d-flex gap-2 mt-3">
                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                        <i class="bi bi-geo-alt-fill me-1"></i> Baran, Rajasthan
                    </span>
                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                        <i class="bi bi-shield-check me-1"></i> Official Initiative
                    </span>
                </div>
            </div>

            {{-- Column 2: Navigation --}}
            <div class="col-lg-2 col-md-6 col-6">
                <h3 class="gov-footer-heading">Navigation</h3>
                <ul class="gov-footer-links">
                    <li><a href="{{ route('home') }}"><i class="bi bi-chevron-right small"></i> Home</a></li>
                    <li><a href="{{ route('about') }}"><i class="bi bi-chevron-right small"></i> About Initiative</a></li>
                    <li><a href="{{ route('landing.centers.index') }}"><i class="bi bi-chevron-right small"></i> Samarthya Centers</a></li>
                    <li><a href="{{ route('landing.courses.index') }}"><i class="bi bi-chevron-right small"></i> Course Offerings</a></li>
                    <li><a href="{{ route('how-it-works') }}"><i class="bi bi-chevron-right small"></i> How It Works</a></li>
                    <li><a href="{{ route('contact') }}"><i class="bi bi-chevron-right small"></i> Contact & Helpdesk</a></li>
                </ul>
            </div>

            {{-- Column 3: Government Portals --}}
            <div class="col-lg-3 col-md-6 col-6">
                <h3 class="gov-footer-heading">Government Links</h3>
                <ul class="gov-footer-links">
                    <li>
                        <a href="https://baran.rajasthan.gov.in" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-box-arrow-up-right small"></i> District Baran Portal
                        </a>
                    </li>
                    <li>
                        <a href="https://rajasthan.gov.in" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-box-arrow-up-right small"></i> Government of Rajasthan
                        </a>
                    </li>
                    <li>
                        <a href="https://janchoochana.rajasthan.gov.in" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-box-arrow-up-right small"></i> Jan Soochna Portal
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}">
                            <i class="bi bi-lock small"></i> Portal Staff Login
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Column 4: Official Administration Notice --}}
            <div class="col-lg-3 col-md-6">
                <h3 class="gov-footer-heading">Administration</h3>
                <div class="text-secondary small">
                    <p class="mb-2">
                        <strong class="text-light">District Collectorate</strong><br>
                        District Administration, Baran<br>
                        Mini Secretariat, Baran, Rajasthan - 325205
                    </p>
                    <p class="mb-2">
                        <i class="bi bi-envelope text-warning me-1"></i> [OFFICIAL_EMAIL]<br>
                        <i class="bi bi-telephone text-warning me-1"></i> [OFFICIAL_HELPDESK_PHONE]
                    </p>
                    <p class="text-muted small">
                        Office Hours: Monday - Friday (09:30 AM - 06:00 PM)
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Bar --}}
    <div class="gov-footer-bottom">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div>
                © {{ date('Y') }} District Administration, Baran, Rajasthan. All Rights Reserved.
            </div>
            <div class="text-md-end text-muted small">
                Content Owned, Updated & Maintained by District Administration, Baran
            </div>
        </div>
    </div>
</footer>
