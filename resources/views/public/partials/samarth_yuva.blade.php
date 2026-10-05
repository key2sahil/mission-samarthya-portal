<section class="program-feature-section" id="samarth-yuva" style="background: #f8fafc;" aria-label="Samarth Yuva Initiative">
    <div id="centres" style="position: relative; top: -85px;"></div>
    <div class="container">
        <div class="program-feature-grid reverse">
            <div class="program-feature-text">
                <span class="program-badge-tag" style="background: #e0f2fe; color: #0284c7;">
                    <i class="bi bi-laptop-fill"></i>
                    <span>{{ app()->getLocale() === 'hi' ? 'स्तंभ 02: समर्थ युवा' : 'Pillar 02: Samarth Yuva' }}</span>
                </span>
                <h3 class="program-title">
                    {{ app()->getLocale() === 'hi' ? 'सामर्थ्य केंद्र — स्मार्ट लर्निंग व करियर निर्माण' : 'Samarthya Kendra: Smart Digital Learning' }}
                </h3>
                <p class="program-description">
                    {{ app()->getLocale() === 'hi'
                        ? 'जिले के सभी 8 ब्लॉकों के 12 राजकीय उच्च माध्यमिक विद्यालयों में सामर्थ्य केंद्र स्थापित किए गए हैं। एनटीपीसी सीएसआर सहयोग से एलईडी स्क्रीन, हाई-स्पीड इंटरनेट और टू-वे वीडियो कॉन्फ्रेंसिंग द्वारा ग्रामीण विद्यार्थियों को सीधे विशेषज्ञ कक्षाएं उपलब्ध कराई जा रही हैं।'
                        : 'Established across 12 Government Senior Secondary Schools spanning all 8 blocks of Baran district. Supported by NTPC CSR for smart classroom infrastructure, connecting rural and tribal students to high-quality interactive online coaching.' }}
                </p>

                <ul class="program-bullets">
                    <li>
                        <i class="bi bi-check2-circle text-primary"></i>
                        <span><strong>{{ app()->getLocale() === 'hi' ? 'दैनिक कक्षाएं व विषय:' : 'Daily Schedule & Subjects:' }}</strong> {{ app()->getLocale() === 'hi' ? 'सोमवार से शुक्रवार (11:45 AM से 1:15 PM) — उत्कर्ष सीएसआर द्वारा स्पोकन इंग्लिश व रीजनिंग की दोहरी कक्षाएं।' : 'Monday to Friday (11:45 AM – 1:15 PM) — Spoken English and Logical Reasoning delivered via VC.' }}</span>
                    </li>
                    <li>
                        <i class="bi bi-check2-circle text-primary"></i>
                        <span><strong>{{ app()->getLocale() === 'hi' ? 'सक्रिय सहभागिता:' : 'Student Participation:' }}</strong> {{ app()->getLocale() === 'hi' ? 'प्रतिदिन 275 से अधिक विद्यार्थी ऑनलाइन उपस्थित; 25 से अधिक लाइव कक्षाएं सफलतापूर्वक संचालित।' : '275+ students connected daily across smart classrooms with over 25 live interactive sessions held.' }}</span>
                    </li>
                    <li>
                        <i class="bi bi-check2-circle text-primary"></i>
                        <span><strong>{{ app()->getLocale() === 'hi' ? 'कंट्रोल रूम व मॉनिटरिंग:' : 'Centralized Oversight:' }}</strong> {{ app()->getLocale() === 'hi' ? 'बारां कलेक्ट्रेट में स्थापित कंट्रोल रूम एवं एनआईसी समर्थित ऑनलाइन पोर्टल से वास्तविक समय में कक्षाओं की निगरानी।' : 'Live class monitoring conducted from District Collectorate Control Room and online portal.' }}</span>
                    </li>
                </ul>

                <div style="background: #e0f2fe; border-radius: 12px; padding: 1.25rem 1.5rem; border-left: 4px solid #0284c7;">
                    <div style="font-weight: 800; color: #0284c7; font-size: 0.88rem; text-transform: uppercase;">
                        {{ app()->getLocale() === 'hi' ? 'भागीदार एवं सहयोगी' : 'Key Infrastructure & Knowledge Partners' }}
                    </div>
                    <div style="color: #334155; font-size: 0.95rem; font-weight: 600; margin-top: 0.25rem;">
                        {{ app()->getLocale() === 'hi'
                            ? 'एनटीपीसी (सीएसआर स्मार्ट क्लासरूम हार्डवेयर) • उत्कर्ष (शैक्षणिक पाठ्यक्रम) • जिला प्रशासन, बारां'
                            : 'NTPC (CSR Smart Hardware & High-Speed Connectivity) • Utkarsh (CSR Academic Faculty) • District Administration Baran' }}
                    </div>
                </div>
            </div>

            <div class="program-feature-media">
                <div class="program-media-card">
                    <img src="{{ asset('images/landing/samarth_yuva_classroom.jpeg') }}" alt="Samarthya Kendra Live Two-Way VC Class" width="600" height="380" loading="lazy">
                    <div class="program-media-caption">
                        {{ app()->getLocale() === 'hi' ? 'सामर्थ्य केंद्र: स्मार्ट एलईडी स्क्रीन द्वारा लाइव कक्षा में उपस्थित ग्रामीण विद्यार्थी' : 'Samarthya Kendra: Rural students attending live two-way VC instruction in Baran' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
