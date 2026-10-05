<section class="leadership-section" id="leadership" aria-label="Leadership and Institutional Vision">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">{{ app()->getLocale() === 'hi' ? 'मार्गदर्शन एवं नेतृत्व' : 'Leadership & Inspiration' }}</span>
            <h2 class="section-title">{{ app()->getLocale() === 'hi' ? 'मार्गदर्शक नेतृत्व' : 'Guiding Leadership' }}</h2>
            <p class="section-description">
                {{ app()->getLocale() === 'hi'
                    ? 'सशक्त, आत्मनिर्भर एवं विकसित भारत और राजस्थान के निर्माण की दिशा में लोक-कल्याणकारी विज़न।'
                    : 'Visionary governance driving equitable growth, youth skilling, and citizen empowerment.' }}
            </p>
        </div>

        <div class="leadership-grid">
            <!-- Hon'ble Prime Minister of India -->
            <div class="leader-card">
                <div class="leader-photo-container">
                    <img src="{{ asset('images/landing/pm_modi.jpg') }}" alt="Shri Narendra Modi, Hon'ble Prime Minister of India" width="160" height="160" loading="lazy">
                </div>
                <h3 class="leader-name">
                    {{ app()->getLocale() === 'hi' ? 'श्री नरेन्द्र मोदी' : 'Shri Narendra Modi' }}
                </h3>
                <div class="leader-title">
                    {{ app()->getLocale() === 'hi' ? 'माननीय प्रधानमंत्री, भारत' : 'Hon’ble Prime Minister of India' }}
                </div>
                <div class="leader-sub">
                    {{ app()->getLocale() === 'hi' ? 'भारत सरकार' : 'Government of India' }}
                </div>
            </div>

            <!-- Hon'ble Chief Minister of Rajasthan -->
            <div class="leader-card">
                <div class="leader-photo-container">
                    <img src="{{ asset('images/landing/cm_bhajanlal.jpg') }}" alt="Shri Bhajan Lal Sharma, Hon'ble Chief Minister of Rajasthan" width="160" height="160" loading="lazy">
                </div>
                <h3 class="leader-name">
                    {{ app()->getLocale() === 'hi' ? 'श्री भजन लाल शर्मा' : 'Shri Bhajan Lal Sharma' }}
                </h3>
                <div class="leader-title">
                    {{ app()->getLocale() === 'hi' ? 'माननीय मुख्यमंत्री, राजस्थान' : 'Hon’ble Chief Minister of Rajasthan' }}
                </div>
                <div class="leader-sub">
                    {{ app()->getLocale() === 'hi' ? 'राजस्थान सरकार' : 'Government of Rajasthan' }}
                </div>
            </div>
        </div>

        <!-- District Leadership Representation -->
        <div style="max-width: 600px; margin: 3rem auto 0; text-align: center; background: #fff; border-radius: var(--radius-md); padding: 1.5rem 2rem; border: 1px solid var(--color-border); box-shadow: var(--shadow-sm);">
            <div style="font-size: 0.78rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-saffron-dark); margin-bottom: 0.25rem;">
                {{ app()->getLocale() === 'hi' ? 'जिला स्तरीय पहल एवं समन्वय' : 'District Administration Initiative' }}
            </div>
            <div style="font-size: 1.15rem; font-weight: 800; color: var(--color-primary);">
                {{ app()->getLocale() === 'hi' ? 'ज़िला प्रशासन, बारां (राजस्थान)' : 'District Administration, Baran (Rajasthan)' }}
            </div>
            <div style="font-size: 0.88rem; color: var(--color-text-muted); margin-top: 0.25rem;">
                {{ app()->getLocale() === 'hi' ? 'मार्गदर्शन: जिला कलक्टर एवं जिला मजिस्ट्रेट, बारां' : 'Under the guidance of District Collector & District Magistrate, Baran' }}
            </div>
        </div>
    </div>
</section>
