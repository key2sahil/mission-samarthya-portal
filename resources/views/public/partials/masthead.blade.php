<section class="top-dignitary-masthead" aria-label="Official Government Leadership and Portal Identification">
    <div class="tricolor-accent-strip"></div>
    <div class="container">
        <div class="masthead-wrapper">
            <!-- Left: National Emblem, State Administration & Mission Identity -->
            <div class="masthead-brand-block">
                <div class="emblem-container" title="State Emblem of India">
                    <img src="{{ asset('images/landing/emblem_of_india.svg') }}" 
                         alt="National Emblem of India" 
                         class="emblem-img" 
                         width="48" 
                         height="68"
                         loading="eager">
                </div>

                <div class="brand-separator" aria-hidden="true"></div>

                <div class="mission-identity">
                    <div class="govt-subline">
                        <span class="state-name">{{ app()->getLocale() === 'hi' ? 'राजस्थान सरकार' : 'Government of Rajasthan' }}</span>
                        <span class="bullet-sep">•</span>
                        <span class="district-name">{{ app()->getLocale() === 'hi' ? 'ज़िला प्रशासन, बारां' : 'District Administration, Baran' }}</span>
                    </div>

                    <a href="{{ route('home') }}" class="portal-heading-link" aria-label="Mission Samarthya Homepage">
                        <img src="{{ asset('images/logo.png') }}" 
                             alt="Mission Samarthya Logo" 
                             class="mission-logo-symbol" 
                             width="56" 
                             height="56">
                        <div class="title-text-group">
                            <span class="main-portal-title">
                                {{ app()->getLocale() === 'hi' ? 'मिशन सामर्थ्य' : 'MISSION SAMARTHYA' }}
                            </span>
                            <span class="main-portal-motto">
                                {{ app()->getLocale() === 'hi' ? 'स्वस्थ बचपन • समर्थ युवा • सक्षम सखी — समृद्ध बारां' : 'स्वस्थ बचपन • समर्थ युवा • सक्षम सखी — समृद्ध बारां' }}
                            </span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Right: Hon'ble Prime Minister & Hon'ble Chief Minister Dignitary Cards -->
            <div class="masthead-leaders-block">
                <!-- 1. Hon'ble Prime Minister -->
                <div class="top-leader-card">
                    <div class="leader-portrait-frame">
                        <img src="{{ asset('images/landing/pm_modi.jpg') }}" 
                             alt="Shri Narendra Modi, Hon'ble Prime Minister of India" 
                             class="leader-portrait-img" 
                             width="74" 
                             height="92"
                             loading="eager">
                        <span class="leader-gold-ring" aria-hidden="true"></span>
                    </div>
                    <div class="leader-details">
                        <span class="leader-designation-badge national-badge">
                            {{ app()->getLocale() === 'hi' ? 'माननीय प्रधानमंत्री' : 'Hon’ble Prime Minister' }}
                        </span>
                        <h2 class="leader-display-name">
                            {{ app()->getLocale() === 'hi' ? 'श्री नरेन्द्र मोदी' : 'Shri Narendra Modi' }}
                        </h2>
                        <span class="leader-jurisdiction">
                            {{ app()->getLocale() === 'hi' ? 'भारत सरकार' : 'Government of India' }}
                        </span>
                    </div>
                </div>

                <div class="leaders-divider" aria-hidden="true"></div>

                <!-- 2. Hon'ble Chief Minister of Rajasthan -->
                <div class="top-leader-card">
                    <div class="leader-portrait-frame">
                        <img src="{{ asset('images/landing/cm_bhajanlal.jpg') }}" 
                             alt="Shri Bhajan Lal Sharma, Hon'ble Chief Minister of Rajasthan" 
                             class="leader-portrait-img" 
                             width="74" 
                             height="92"
                             loading="eager">
                        <span class="leader-gold-ring state-ring" aria-hidden="true"></span>
                    </div>
                    <div class="leader-details">
                        <span class="leader-designation-badge state-badge">
                            {{ app()->getLocale() === 'hi' ? 'माननीय मुख्यमंत्री' : 'Hon’ble Chief Minister' }}
                        </span>
                        <h2 class="leader-display-name">
                            {{ app()->getLocale() === 'hi' ? 'श्री भजन लाल शर्मा' : 'Shri Bhajan Lal Sharma' }}
                        </h2>
                        <span class="leader-jurisdiction">
                            {{ app()->getLocale() === 'hi' ? 'राजस्थान सरकार' : 'Government of Rajasthan' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
