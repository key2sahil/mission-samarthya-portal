<section class="domains-section" id="programs" aria-label="Mission Samarthya Three Core Domains">
    <div id="domains" style="position: relative; top: -85px;"></div>
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">{{ app()->getLocale() === 'hi' ? 'तीन प्रमुख स्तंभ' : 'Three Major Pillars' }}</span>
            <h2 class="section-title">{{ app()->getLocale() === 'hi' ? 'मिशन सामर्थ्य के तीन आयाम' : 'Three Pillars of Mission Samarthya' }}</h2>
            <p class="section-description">
                {{ app()->getLocale() === 'hi' 
                    ? 'बारां जिले के सर्वांगीण विकास हेतु बचपन के पोषण, युवा शिक्षा एवं महिला स्वावलंबन को एकीकृत करने वाला त्रि-आयामी मॉडल।' 
                    : 'A comprehensive, unified district ecosystem bridging early childhood health, youth educational empowerment, and women-led rural enterprises.' }}
            </p>
        </div>

        <div class="domain-cards-grid">
            <!-- Domain 01: Swastha Bachpan -->
            <article class="domain-card" style="--card-accent: #be185d;">
                <div class="domain-card-header">
                    <span class="domain-number">01</span>
                    <div class="domain-avatar-circle">
                        <img src="{{ asset('images/landing/pillar_swastha_bachpan.jpg') }}" alt="Swastha Bachpan Illustration" width="90" height="90" loading="lazy">
                    </div>
                </div>
                <h3 class="domain-card-title-hi">स्वस्थ बचपन</h3>
                <h4 class="domain-card-title-en">Swastha Bachpan</h4>
                <p class="domain-card-desc">
                    {{ app()->getLocale() === 'hi'
                        ? 'माँ-बाड़ी केंद्रों पर बच्चों की व्यापक स्वास्थ्य जाँच, एनीमिया मुक्ति, नियमित कृमिनाशन एवं पोषण अनुपूरण द्वारा सुपोषित व स्वस्थ बचपन का निर्माण।'
                        : 'Focused on comprehensive child screening, nutritional assessment, anemia eradication, and weekly Shakti Diwas monitoring across rural and tribal blocks.' }}
                </p>
                <ul class="domain-features-list">
                    <li><i class="bi bi-check-circle-fill"></i> {{ app()->getLocale() === 'hi' ? '4,917+ बच्चों की सीबीसी व बीएमआई जाँच' : '4,917+ Child Screenings Completed' }}</li>
                    <li><i class="bi bi-check-circle-fill"></i> {{ app()->getLocale() === 'hi' ? 'दैनिक आईएफए पिंक व बी12 अनुपूरण' : 'IFA Pink & Vitamin B12 Regimen' }}</li>
                    <li><i class="bi bi-check-circle-fill"></i> {{ app()->getLocale() === 'hi' ? 'शक्ति दिवस पर एएनएम/सीएचओ सतत निगरानी' : 'Weekly Shakti Diwas Field Oversight' }}</li>
                </ul>
                <a href="#swastha-bachpan" class="domain-card-btn">
                    <span>{{ app()->getLocale() === 'hi' ? 'विस्तार से जानें' : 'Know More' }}</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </article>

            <!-- Domain 02: Samarth Yuva -->
            <article class="domain-card" style="--card-accent: #0284c7;">
                <div class="domain-card-header">
                    <span class="domain-number">02</span>
                    <div class="domain-avatar-circle">
                        <img src="{{ asset('images/landing/pillar_samarth_yuva.jpg') }}" alt="Samarth Yuva Illustration" width="90" height="90" loading="lazy">
                    </div>
                </div>
                <h3 class="domain-card-title-hi">समर्थ युवा</h3>
                <h4 class="domain-card-title-en">Samarth Yuva / Samarthya Kendra</h4>
                <p class="domain-card-desc">
                    {{ app()->getLocale() === 'hi'
                        ? 'सरकारी स्कूलों में आधुनिक तकनीक युक्त सामर्थ्य केंद्र, लाइव वीडियो कॉन्फ्रेंसिंग द्वारा स्पोकन इंग्लिश, रीजनिंग व प्रतियोगी परीक्षा तैयारी।'
                        : 'Smart learning centres across Government Senior Secondary Schools connecting rural youth to digital classes, competitive exam guidance, and Spoken English.' }}
                </p>
                <ul class="domain-features-list">
                    <li><i class="bi bi-check-circle-fill"></i> {{ app()->getLocale() === 'hi' ? '12 सामर्थ्य केंद्र (8 ब्लॉकों में स्थापित)' : '12 Smart Centres Across 8 Blocks' }}</li>
                    <li><i class="bi bi-check-circle-fill"></i> {{ app()->getLocale() === 'hi' ? 'एनटीपीसी सीएसआर स्मार्ट इन्फ्रास्ट्रक्चर' : 'NTPC CSR Technology Setup' }}</li>
                    <li><i class="bi bi-check-circle-fill"></i> {{ app()->getLocale() === 'hi' ? '275+ विद्यार्थी प्रतिदिन ऑनलाइन उपस्थित' : '275+ Daily Active Online Learners' }}</li>
                </ul>
                <a href="#samarth-yuva" class="domain-card-btn">
                    <span>{{ app()->getLocale() === 'hi' ? 'विस्तार से जानें' : 'Know More' }}</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </article>

            <!-- Domain 03: Saksham Sakhi -->
            <article class="domain-card" style="--card-accent: #7e22ce;">
                <div class="domain-card-header">
                    <span class="domain-number">03</span>
                    <div class="domain-avatar-circle">
                        <img src="{{ asset('images/landing/pillar_saksham_sakhi.jpg') }}" alt="Saksham Sakhi Illustration" width="90" height="90" loading="lazy">
                    </div>
                </div>
                <h3 class="domain-card-title-hi">सक्षम सखी</h3>
                <h4 class="domain-card-title-en">Saksham Sakhi</h4>
                <p class="domain-card-desc">
                    {{ app()->getLocale() === 'hi'
                        ? 'राजीविका स्वयं सहायता समूहों व वन धन विकास केंद्रों की सहरिया व ग्रामीण महिलाओं को स्वरोजगार, स्थानीय उत्पाद प्रसंस्करण एवं ग्रामश्री मार्ट से सशक्तिकरण।'
                        : 'Economic self-reliance for Sahariya tribal and rural women through Rajeevika SHGs, value addition to local forest/agri produce, and direct market linkage.' }}
                </p>
                <ul class="domain-features-list">
                    <li><i class="bi bi-check-circle-fill"></i> {{ app()->getLocale() === 'hi' ? '33 वीडीवीके टूल-किट व 18 मशीनें सत्यापित' : '33 VDVKs & 18 Processing Units' }}</li>
                    <li><i class="bi bi-check-circle-fill"></i> {{ app()->getLocale() === 'hi' ? 'ग्रामश्री मार्ट (मुख्यमंत्री महोदय द्वारा उद्घाटित)' : 'Gram Shri Mart Retail Network' }}</li>
                    <li><i class="bi bi-check-circle-fill"></i> {{ app()->getLocale() === 'hi' ? 'मसाले, शहद व चिरौंजी का संस्थागत बाजार' : 'Mid-Day Meal & Institutional Procurement' }}</li>
                </ul>
                <a href="#saksham-sakhi" class="domain-card-btn">
                    <span>{{ app()->getLocale() === 'hi' ? 'विस्तार से जानें' : 'Know More' }}</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </article>
        </div>
    </div>
</section>
