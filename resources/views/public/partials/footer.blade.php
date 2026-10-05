<footer class="site-footer" role="contentinfo" aria-label="District Portal Footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Brand Column -->
            <div class="footer-brand">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.85rem;">
                    <img src="{{ asset('images/logo.png') }}" alt="Mission Samarthya Logo" width="44" height="44" style="object-fit: contain;">
                    <div>
                        <h4 style="margin: 0; line-height: 1.2;">{{ app()->getLocale() === 'hi' ? 'मिशन सामर्थ्य' : 'MISSION SAMARTHYA' }}</h4>
                        <span style="font-size: 0.75rem; color: var(--color-saffron); font-weight: 700;">स्वस्थ बचपन • समर्थ युवा • सक्षम सखी — समृद्ध बारां</span>
                    </div>
                </div>
                <p>
                    {{ app()->getLocale() === 'hi'
                        ? 'जिला प्रशासन, बारां (राजस्थान) की अनूठी पहल — स्वस्थ बचपन, समर्थ युवा एवं सक्षम सखी के माध्यम से जिले के सर्वांगीण विकास हेतु समर्पित।'
                        : 'A multi-sectoral initiative by District Administration, Baran, Rajasthan, advancing early child health, digital school learning, and women rural livelihoods.' }}
                </p>
                <div style="font-size: 0.82rem; color: #cbd5e1;">
                    <i class="bi bi-geo-alt-fill text-warning me-1"></i>
                    {{ app()->getLocale() === 'hi' ? 'जिला कलेक्ट्रेट, बारां — 325205, राजस्थान' : 'District Collectorate, Baran — 325205, Rajasthan, India' }}
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h5>{{ app()->getLocale() === 'hi' ? 'त्वरित लिंक' : 'Quick Links' }}</h5>
                <ul class="footer-links">
                    <li><a href="#hero">{{ app()->getLocale() === 'hi' ? 'होम' : 'Home' }}</a></li>
                    <li><a href="#domains">{{ app()->getLocale() === 'hi' ? 'तीन प्रमुख स्तंभ' : 'Three Domains' }}</a></li>
                    <li><a href="#statistics">{{ app()->getLocale() === 'hi' ? 'लाइव पोर्टल आंकड़े' : 'Live Statistics' }}</a></li>
                    <li><a href="#vision">{{ app()->getLocale() === 'hi' ? 'मार्गदर्शक विज़न' : 'Guiding Vision' }}</a></li>
                    <li><a href="#capabilities">{{ app()->getLocale() === 'hi' ? 'प्रमुख क्षमताएं' : 'Capabilities' }}</a></li>
                </ul>
            </div>

            <!-- Program Focus -->
            <div class="footer-col">
                <h5>{{ app()->getLocale() === 'hi' ? 'कार्यक्रम आयाम' : 'Three Pillars' }}</h5>
                <ul class="footer-links">
                    <li><a href="#swastha-bachpan">{{ app()->getLocale() === 'hi' ? 'स्वस्थ बचपन' : 'Swastha Bachpan' }}</a></li>
                    <li><a href="#samarth-yuva">{{ app()->getLocale() === 'hi' ? 'समर्थ युवा / सामर्थ्य केंद्र' : 'Samarth Yuva' }}</a></li>
                    <li><a href="#saksham-sakhi">{{ app()->getLocale() === 'hi' ? 'सक्षम सखी' : 'Saksham Sakhi' }}</a></li>
                    <li><a href="#stories">{{ app()->getLocale() === 'hi' ? 'सफलताएं व समाचार' : 'Success Stories' }}</a></li>
                    <li><a href="#gallery">{{ app()->getLocale() === 'hi' ? 'फील्ड फोटो गैलरी' : 'Field Gallery' }}</a></li>
                </ul>
            </div>

            <!-- Portal Login & Legal -->
            <div class="footer-col">
                <h5>{{ app()->getLocale() === 'hi' ? 'पोर्टल एक्सेस' : 'Portal Access' }}</h5>
                <ul class="footer-links">
                    @auth
                        <li><a href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-1"></i> {{ app()->getLocale() === 'hi' ? 'डैशबोर्ड' : 'Dashboard' }}</a></li>
                    @else
                        <li><a href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-1"></i> {{ app()->getLocale() === 'hi' ? 'पोर्टल लॉगिन' : 'Portal Login' }}</a></li>
                    @endauth
                    <li><a href="#leadership">{{ app()->getLocale() === 'hi' ? 'मार्गदर्शक नेतृत्व' : 'Leadership' }}</a></li>
                    <li><a href="#contact">{{ app()->getLocale() === 'hi' ? 'संपर्क सूत्र' : 'Contact Us' }}</a></li>
                </ul>
                <div style="margin-top: 1.25rem;">
                    <img src="{{ asset('images/landing/emblem_of_india.svg') }}" alt="Emblem of India" height="34" width="24" style="filter: brightness(0) invert(1); opacity: 0.75;">
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div>
                &copy; {{ date('Y') }} {{ app()->getLocale() === 'hi' ? 'मिशन सामर्थ्य • जिला प्रशासन, बारां (राजस्थान)' : 'Mission Samarthya • District Administration, Baran, Rajasthan' }}. All rights reserved.
            </div>
            <div style="color: #64748b;">
                {{ app()->getLocale() === 'hi' ? 'तकनीकी संचालन: राष्ट्रीय सूचना विज्ञान केंद्र (NIC) व जिला प्रशासन बारां' : 'Designed & Developed for District Administration, Baran' }}
            </div>
        </div>
    </div>
</footer>
