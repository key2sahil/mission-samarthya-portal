<section class="program-feature-section" id="swastha-bachpan" aria-label="Swastha Bachpan Initiative">
    <div class="container">
        <div class="program-feature-grid">
            <div class="program-feature-text">
                <span class="program-badge-tag" style="background: #fdf2f8; color: #be185d;">
                    <i class="bi bi-heart-pulse-fill"></i>
                    <span>{{ app()->getLocale() === 'hi' ? 'स्तंभ 01: स्वस्थ बचपन' : 'Pillar 01: Swastha Bachpan' }}</span>
                </span>
                <h3 class="program-title">
                    {{ app()->getLocale() === 'hi' ? 'स्वस्थ बचपन — सुपोषित एवं सशक्त भविष्य' : 'Swastha Bachpan: Child Health & Nutrition' }}
                </h3>
                <p class="program-description">
                    {{ app()->getLocale() === 'hi'
                        ? 'किशनगंज व शाहबाद ब्लॉक के माँ-बाड़ी केंद्रों पर चिकित्सा एवं स्वास्थ्य विभाग, बारां द्वारा संचालित विशेष स्वास्थ्य अभियान। बच्चों की संपूर्ण स्वास्थ्य जाँच, पोषण अनुपूरण और नियमित फील्ड पर्यवेक्षण द्वारा एनीमिया मुक्ति का सफल प्रयास।'
                        : 'A dedicated health intervention by District Administration and the Department of Medical & Health across Maa-Badi centres in Kishanganj and Shahbad blocks, targeting malnutrition, early anemia screening, and continuous clinical oversight.' }}
                </p>

                <ul class="program-bullets">
                    <li>
                        <i class="bi bi-check2-circle text-danger"></i>
                        <span><strong>{{ app()->getLocale() === 'hi' ? '4,917 बच्चों की स्क्रीनिंग:' : '4,917 Child Screenings:' }}</strong> {{ app()->getLocale() === 'hi' ? 'सीबीसी, वजन, ऊंचाई एवं बीएमआई परीक्षण द्वारा स्वास्थ्य स्थिति का विस्तृत विश्लेषण।' : 'Comprehensive CBC blood tests, weight, height, and Mentzer Index assessment.' }}</span>
                    </li>
                    <li>
                        <i class="bi bi-check2-circle text-danger"></i>
                        <span><strong>{{ app()->getLocale() === 'hi' ? 'कृमिनाशन व अनुपूरण:' : 'Deworming & Regimen:' }}</strong> {{ app()->getLocale() === 'hi' ? 'अल्बेंडाजोल कृमिनाशन व मिथाइलकोबालामिन (बी12) 6-सप्ताह का कोर्स शत-प्रतिशत पूर्ण; आईएफए पिंक दैनिक जारी।' : '100% Albendazole deworming completed; 6-week Methylcobalamin completed; daily IFA Pink ongoing.' }}</span>
                    </li>
                    <li>
                        <i class="bi bi-check2-circle text-danger"></i>
                        <span><strong>{{ app()->getLocale() === 'hi' ? 'शक्ति दिवस पर्यवेक्षण:' : 'Shakti Diwas Oversight:' }}</strong> {{ app()->getLocale() === 'hi' ? 'प्रत्येक मंगलवार को एएनएम, सीएचओ एवं आरबीएसके टीमों द्वारा दवा वितरण व स्वास्थ्य की सतत निगरानी।' : 'Weekly field verification by block ANMs, CHOs, and RBSK mobile healthcare teams.' }}</span>
                    </li>
                </ul>

                <div style="background: #fdf2f8; border-radius: 12px; padding: 1.25rem 1.5rem; border-left: 4px solid #be185d;">
                    <div style="font-weight: 800; color: #be185d; font-size: 0.88rem; text-transform: uppercase;">
                        {{ app()->getLocale() === 'hi' ? 'आगामी माइलस्टोन' : 'Upcoming Milestone' }}
                    </div>
                    <div style="color: #334155; font-size: 0.95rem; font-weight: 600; margin-top: 0.25rem;">
                        {{ app()->getLocale() === 'hi' 
                            ? '03 नवंबर 2026: 90 दिवस पूर्ण होने पर 7,164 बच्चों की सम्पूर्ण पुनः स्क्रीनिंग (Re-screening) निर्धारित।' 
                            : '03 November 2026: Comprehensive 90-day impact re-screening across target 7,164 children.' }}
                    </div>
                </div>
            </div>

            <div class="program-feature-media">
                <div class="program-media-card">
                    <img src="{{ asset('images/landing/swastha_bachpan_2.jpg') }}" alt="Maa-Badi Health Screening Activity in Baran" width="600" height="380" loading="lazy">
                    <div class="program-media-caption">
                        {{ app()->getLocale() === 'hi' ? 'माँ-बाड़ी केंद्र पर स्वास्थ्य परीक्षण एवं पोषण मार्गदर्शन सत्र, बारां' : 'Maa-Badi centre pediatric health check & nutrition activity in Baran' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
