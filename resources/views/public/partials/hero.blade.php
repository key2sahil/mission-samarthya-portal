<section class="hero-section" id="hero" aria-label="Introduction to Mission Samarthya">
    <div class="hero-pattern"></div>
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <div class="hero-badge-group">
                    <span class="hero-tagline-badge">
                        <i class="bi bi-star-fill text-warning"></i>
                        <span>स्वस्थ बचपन • समर्थ युवा • सक्षम सखी — समृद्ध बारां</span>
                    </span>
                    <span class="hero-sub-pill">
                        {{ app()->getLocale() === 'hi' ? 'ग्रामीण युवाओं एवं बालिकाओं हेतु डिजिटल शिक्षा व सशक्तिकरण' : 'Digital Learning & Career Advancement Program for Rural Youth & Girls' }}
                    </span>
                </div>

                <h1 class="hero-title">
                    {{ app()->getLocale() === 'hi' ? 'मिशन' : 'MISSION' }}
                    <span class="highlight-text">{{ app()->getLocale() === 'hi' ? 'सामर्थ्य' : 'SAMARTHYA' }}</span>
                </h1>

                <div class="hero-mantra">
                    <span>{{ app()->getLocale() === 'hi' ? 'सीखें' : 'Learn' }}</span>
                    <span class="dot"></span>
                    <span>{{ app()->getLocale() === 'hi' ? 'प्रतिस्पर्धा करें' : 'Compete' }}</span>
                    <span class="dot"></span>
                    <span>{{ app()->getLocale() === 'hi' ? 'सफल हों' : 'Succeed' }}</span>
                </div>

                <p class="hero-description">
                    {{ app()->getLocale() === 'hi' 
                        ? 'जिला प्रशासन, बारां की अनूठी पहल — स्वस्थ बचपन, समर्थ युवा एवं सक्षम सखी के माध्यम से जिले के बच्चों, युवाओं और महिलाओं को कौशल, स्वास्थ्य और आत्मनिर्भरता के नए अवसर प्रदान करना।' 
                        : 'A flagship initiative of District Administration, Baran — empowering rural children, youth and women with foundational health, cutting-edge digital learning, career readiness, and self-help group livelihoods.' }}
                </p>

                <div class="hero-cta-group">
                    <a href="#domains" class="btn-primary-gradient">
                        <span>{{ app()->getLocale() === 'hi' ? 'मिशन को जानें' : 'Explore Mission' }}</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-secondary-outline">
                            <i class="bi bi-speedometer2"></i>
                            <span>{{ app()->getLocale() === 'hi' ? 'पोर्टल डैशबोर्ड' : 'Portal Dashboard' }}</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary-outline">
                            <i class="bi bi-lock-fill"></i>
                            <span>{{ app()->getLocale() === 'hi' ? 'लॉगिन / पोर्टल' : 'Portal Login' }}</span>
                        </a>
                    @endauth
                </div>
            </div>

            <div class="hero-visual-card">
                <img src="{{ asset('images/landing/samarth_yuva_students.jpg') }}" alt="Mission Samarthya Rural Students in Baran Smart Classroom" width="600" height="380" loading="eager">
                
                <div class="hero-floating-badge badge-top-right">
                    <i class="bi bi-heart-fill"></i>
                    <span>{{ app()->getLocale() === 'hi' ? 'सशक्त बेटियां, समृद्ध बारां' : 'Stronger Girls, Stronger Baran' }}</span>
                </div>

                <div class="hero-floating-badge badge-bottom-left">
                    <i class="bi bi-patch-check-fill text-primary"></i>
                    <span>{{ app()->getLocale() === 'hi' ? '12 सामर्थ्य केंद्र • 8 ब्लॉक' : '12 Samarthya Centres • 8 Blocks' }}</span>
                </div>
            </div>
        </div>
    </div>
</section>
