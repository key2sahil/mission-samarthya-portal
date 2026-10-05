<section class="stats-banner-section" id="statistics" aria-label="Portal Live Statistics">
    <div class="container">
        <div class="section-header" style="color: #fff; margin-bottom: 2.75rem;">
            <span class="section-subtitle" style="color: var(--color-saffron);">{{ app()->getLocale() === 'hi' ? 'लाइव पोर्टल आंकड़े' : 'Live Impact & Progress' }}</span>
            <h2 class="section-title" style="color: #fff;">{{ app()->getLocale() === 'hi' ? 'मिशन सामर्थ्य: डिजिटल पोर्टल आंकड़े' : 'Mission Samarthya: Live Portal Metrics' }}</h2>
            <p class="section-description" style="color: #cbd5e1;">
                {{ app()->getLocale() === 'hi'
                    ? 'मिशन सामर्थ्य पोर्टल डेटाबेस से सीधे प्राप्त वास्तविक एवं पारदर्शी आंकड़े — एकल आधिकारिक स्रोत।'
                    : 'Real-time aggregate data dynamically derived from the Mission Samarthya centralized portal database.' }}
            </p>
            <div class="stats-live-tag">
                <span class="live-pulse"></span>
                <span>{{ app()->getLocale() === 'hi' ? 'पोर्टल डेटाबेस से लाइव कनेक्टेड' : 'Live Portal Database Connected' }}</span>
            </div>
        </div>

        <div class="stats-grid">
            <!-- Stat 1: Samarthya Centres -->
            <div class="stat-item-box">
                <div class="stat-icon">
                    <i class="bi bi-building"></i>
                </div>
                <div class="stat-number" data-target="{{ $stats['registered_centers'] }}">
                    {{ number_format($stats['registered_centers']) }}
                </div>
                <div class="stat-label">
                    {{ app()->getLocale() === 'hi' ? 'सामर्थ्य केंद्र' : 'Samarthya Centres' }}
                </div>
                <div class="stat-meta">
                    {{ app()->getLocale() === 'hi' ? 'पोर्टल पर पंजीकृत केंद्र' : 'Portal Registered Centres' }}
                </div>
            </div>

            <!-- Stat 2: Registered Participants -->
            <div class="stat-item-box">
                <div class="stat-icon" style="background: rgba(2, 132, 199, 0.2); color: #38bdf8;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-number" data-target="{{ $stats['registered_students'] }}">
                    {{ number_format($stats['registered_students']) }}
                </div>
                <div class="stat-label">
                    {{ app()->getLocale() === 'hi' ? 'पंजीकृत विद्यार्थी / प्रतिभागी' : 'Registered Learners' }}
                </div>
                <div class="stat-meta">
                    {{ app()->getLocale() === 'hi' ? 'पोर्टल नामांकित छात्र' : 'Portal Enrolled Students' }}
                </div>
            </div>

            <!-- Stat 3: Active Courses -->
            <div class="stat-item-box">
                <div class="stat-icon" style="background: rgba(190, 24, 93, 0.2); color: #fb7185;">
                    <i class="bi bi-book-half"></i>
                </div>
                <div class="stat-number" data-target="{{ $stats['active_courses'] }}">
                    {{ number_format($stats['active_courses']) }}
                </div>
                <div class="stat-label">
                    {{ app()->getLocale() === 'hi' ? 'सक्रिय पाठ्यक्रम' : 'Active Courses' }}
                </div>
                <div class="stat-meta">
                    {{ app()->getLocale() === 'hi' ? 'स्पोकन इंग्लिश, रीजनिंग व जीके' : 'Spoken English, Reasoning, GK' }}
                </div>
            </div>

            <!-- Stat 4: Active Batches -->
            <div class="stat-item-box">
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.2); color: #34d399;">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-number" data-target="{{ $stats['active_batches'] }}">
                    {{ number_format($stats['active_batches']) }}
                </div>
                <div class="stat-label">
                    {{ app()->getLocale() === 'hi' ? 'सक्रिय बैच' : 'Active Batches' }}
                </div>
                <div class="stat-meta">
                    {{ app()->getLocale() === 'hi' ? 'कक्षा IX–XII प्रशिक्षण बैच' : 'Classes IX–XII Batches' }}
                </div>
            </div>
        </div>

        <!-- Verified Field Rollout Notice -->
        <div style="margin-top: 2.5rem; text-align: center; color: #94a3b8; font-size: 0.85rem; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 1.5rem;">
            <i class="bi bi-info-circle me-1 text-warning"></i>
            {{ app()->getLocale() === 'hi'
                ? 'नोट: उक्त संख्याएं सीधे पोर्टल डेटाबेस से संकलित हैं। जिले में 8 ब्लॉकों में 12 सामर्थ्य केंद्र व किशनगंज-शाहबाद में 4,917 बच्चों का स्वास्थ्य परीक्षण कार्यक्रम प्रगति पर है।'
                : 'Note: Metrics are dynamically computed from live portal records. Across Baran district, 12 Samarthya Centres across 8 blocks and 4,917 child health screenings represent ongoing operational milestones.' }}
        </div>
    </div>
</section>
