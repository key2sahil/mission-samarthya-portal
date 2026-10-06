<header class="main-header" role="banner">
    <div class="container">
        <nav class="navbar" role="navigation" aria-label="Main Navigation">
            <a href="{{ route('home') }}" class="brand-wrapper" aria-label="Mission Samarthya Homepage">
                <img src="{{ asset('images/logo.png') }}" alt="Mission Samarthya Portal Emblem" class="brand-logo" height="52" width="52">
                <div class="brand-text">
                    <h1>
                        {{ app()->getLocale() === 'hi' ? 'मिशन सामर्थ्य' : 'MISSION SAMARTHYA' }}
                    </h1>
                    <span class="brand-tagline">{{ app()->getLocale() === 'hi' ? 'स्वस्थ बचपन • समर्थ युवा • सक्षम सखी — समृद्ध बारां' : 'स्वस्थ बचपन • समर्थ युवा • सक्षम सखी — समृद्ध बारां' }}</span>
                    <span class="district-sub">{{ app()->getLocale() === 'hi' ? 'जिला प्रशासन, बारां (राजस्थान)' : 'District Administration, Baran, Rajasthan' }}</span>
                </div>
            </a>

            <ul class="nav-menu" id="navMenu">
                <li><a href="#hero" class="nav-link active">{{ app()->getLocale() === 'hi' ? 'होम' : 'Home' }}</a></li>
                <li><a href="#about" class="nav-link">{{ app()->getLocale() === 'hi' ? 'परिचय' : 'About' }}</a></li>
                <li><a href="#programs" class="nav-link">{{ app()->getLocale() === 'hi' ? 'कार्यक्रम' : 'Programs' }}</a></li>
                <li><a href="#statistics" class="nav-link">{{ app()->getLocale() === 'hi' ? 'आंकड़े' : 'Statistics' }}</a></li>
                <li><a href="#centres" class="nav-link">{{ app()->getLocale() === 'hi' ? 'केंद्र' : 'Centres' }}</a></li>
                <li><a href="#stories" class="nav-link">{{ app()->getLocale() === 'hi' ? 'सफलताएं' : 'Stories' }}</a></li>
                <li><a href="#gallery" class="nav-link">{{ app()->getLocale() === 'hi' ? 'गैलरी' : 'Gallery' }}</a></li>
                <li><a href="#leadership" class="nav-link">{{ app()->getLocale() === 'hi' ? 'नेतृत्व' : 'Leadership' }}</a></li>
                <li><a href="#contact" class="nav-link">{{ app()->getLocale() === 'hi' ? 'संपर्क' : 'Contact' }}</a></li>
            </ul>

            <div class="header-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-login" aria-label="Go to Portal Dashboard">
                        <i class="bi bi-speedometer2"></i>
                        <span>{{ app()->getLocale() === 'hi' ? 'डैशबोर्ड' : 'Dashboard' }}</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-login" aria-label="Portal Login">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>{{ app()->getLocale() === 'hi' ? 'लॉगिन / डैशबोर्ड' : 'Login / Dashboard' }}</span>
                    </a>
                @endauth

                <button type="button" class="mobile-toggle" id="mobileToggle" aria-label="Toggle navigation menu" aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </nav>
    </div>
</header>
