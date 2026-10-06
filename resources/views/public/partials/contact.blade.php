<section class="contact-section" id="contact" aria-label="Official Contact and Office Location">
    <div class="container">
        <div class="contact-card-box">
            <div class="contact-info-col">
                <span style="display: inline-block; font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-saffron); margin-bottom: 0.5rem;">
                    {{ app()->getLocale() === 'hi' ? 'संपर्क एवं कार्यालय' : 'Official Secretariat & Contact' }}
                </span>
                <h3 class="contact-info-title">
                    {{ app()->getLocale() === 'hi' ? 'मिशन सामर्थ्य सेल, जिला प्रशासन' : 'Mission Samarthya Secretariat' }}
                </h3>
                <p class="contact-info-desc">
                    {{ app()->getLocale() === 'hi'
                        ? 'मिशन सामर्थ्य के संचालन, सामर्थ्य केंद्रों, स्वास्थ्य कार्यक्रमों अथवा राजीविका स्वयं सहायता समूहों से संबंधित किसी भी जानकारी व समन्वय हेतु संपर्क करें।'
                        : 'For inquiries regarding Samarthya smart classrooms, child health screening campaigns, or Rajeevika SHG product procurement, reach out to the District Cell.' }}
                </p>

                <div class="contact-details-list">
                    <div class="contact-detail-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <div>
                            <strong>{{ app()->getLocale() === 'hi' ? 'कार्यालय पता:' : 'Office Address:' }}</strong><br>
                            {{ app()->getLocale() === 'hi' ? 'जिला कलक्टर कार्यालय परिसर, मिनी सचिवालय, बारां, राजस्थान — 325205' : 'District Collectorate Campus, Mini Secretariat, Baran, Rajasthan — 325205' }}
                        </div>
                    </div>

                    <div class="contact-detail-item">
                        <i class="bi bi-telephone-fill"></i>
                        <div>
                            <strong>{{ app()->getLocale() === 'hi' ? 'दूरभाष (हेल्पलाइन):' : 'Telephone / Control Room:' }}</strong><br>
                            07453-237001 <span style="font-size: 0.8rem; color: #94a3b8;">({{ app()->getLocale() === 'hi' ? 'कलेक्ट्रेट कंट्रोल रूम' : 'Collectorate Control Room' }})</span>
                        </div>
                    </div>

                    <div class="contact-detail-item">
                        <i class="bi bi-envelope-fill"></i>
                        <div>
                            <strong>{{ app()->getLocale() === 'hi' ? 'आधिकारिक ईमेल:' : 'Official Email:' }}</strong><br>
                            dm-baran-rj@nic.in / info@missionsamarthya.gov.in
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-actions-col">
                <div class="contact-actions-box">
                    <div style="width: 60px; height: 60px; background: rgba(245, 158, 11, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; color: var(--color-saffron); font-size: 1.75rem;">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h4>{{ app()->getLocale() === 'hi' ? 'पोर्टल लॉगिन' : 'Authorized Portal Access' }}</h4>
                    <p>
                        {{ app()->getLocale() === 'hi'
                            ? 'जिला प्रशासक एवं केंद्र समन्वयकों हेतु आंतरिक मॉनिटरिंग व रिपोर्टिंग सिस्टम।'
                            : 'Internal management gateway for District Administrators and Center Coordinators.' }}
                    </p>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary-gradient" style="width: 100%; justify-content: center;">
                            <i class="bi bi-speedometer2"></i>
                            <span>{{ app()->getLocale() === 'hi' ? 'डैशबोर्ड खोलें' : 'Open Dashboard' }}</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary-gradient" style="width: 100%; justify-content: center;">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <span>{{ app()->getLocale() === 'hi' ? 'पोर्टल में प्रवेश करें' : 'Login to Portal' }}</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>
