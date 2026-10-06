<section class="capabilities-section" id="capabilities" aria-label="Programme Capabilities">
    <div class="container">
        <div class="section-header" style="margin-bottom: 3rem;">
            <span class="section-subtitle">{{ app()->getLocale() === 'hi' ? 'प्रमुख क्षमताएं' : 'Key Focus Capabilities' }}</span>
            <h2 class="section-title">{{ app()->getLocale() === 'hi' ? 'मिशन सामर्थ्य के 8 सामर्थ्य क्षेत्र' : '8 Pillars of Programme Capability' }}</h2>
            <p class="section-description">
                {{ app()->getLocale() === 'hi'
                    ? 'विद्यार्थियों के सर्वांगीण विकास हेतु तैयार किए गए विशेष अधिगम व मार्गदर्शन क्षेत्र।'
                    : 'Targeted learning disciplines and modern skills cultivated through dedicated Samarthya Centres.' }}
            </p>
        </div>

        <div class="capabilities-grid">
            <!-- 1. English Proficiency -->
            <div class="capability-card">
                <div class="cap-icon" style="background: rgba(225, 29, 72, 0.12); color: #e11d48;">
                    <i class="bi bi-book"></i>
                </div>
                <h4>{{ app()->getLocale() === 'hi' ? 'अंग्रेजी भाषा दक्षता' : 'English Proficiency' }}</h4>
                <p>{{ app()->getLocale() === 'hi' ? 'दैनिक स्पोकन इंग्लिश कक्षाएं, उच्चारण सुधार एवं आत्मविश्वास से बातचीत।' : 'Daily spoken English drills, pronunciation support and conversational fluency.' }}</p>
            </div>

            <!-- 2. Digital Learning -->
            <div class="capability-card">
                <div class="cap-icon" style="background: rgba(2, 132, 199, 0.12); color: #0284c7;">
                    <i class="bi bi-laptop"></i>
                </div>
                <h4>{{ app()->getLocale() === 'hi' ? 'डिजिटल अधिगम' : 'Digital Learning' }}</h4>
                <p>{{ app()->getLocale() === 'hi' ? 'स्मार्ट क्लासरूम, हाई-स्पीड इंटरनेट व कंप्यूटर साक्षरता मॉड्यूल।' : 'Smart classroom setups, high-speed broadband and fundamental computing skills.' }}</p>
            </div>

            <!-- 3. Career Awareness -->
            <div class="capability-card">
                <div class="cap-icon" style="background: rgba(245, 158, 11, 0.15); color: #d97706;">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <h4>{{ app()->getLocale() === 'hi' ? 'करियर जागरूकता' : 'Career Awareness' }}</h4>
                <p>{{ app()->getLocale() === 'hi' ? 'नीट, जेईई, सीयूईटी व आरएएस जैसी प्रतियोगी परीक्षाओं हेतु दिशा-निर्देश।' : 'Structured exposure to higher education pathways, NEET, JEE, CUET & RAS exams.' }}</p>
            </div>

            <!-- 4. AI & Tech Awareness -->
            <div class="capability-card">
                <div class="cap-icon" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                    <i class="bi bi-cpu"></i>
                </div>
                <h4>{{ app()->getLocale() === 'hi' ? 'तकनीक व एआई जागरूकता' : 'AI & Tech Awareness' }}</h4>
                <p>{{ app()->getLocale() === 'hi' ? 'आधुनिक तकनीकों व आर्टिफिशियल इंटेलिजेंस के उपयोग से प्रारंभिक परिचय।' : 'Introduction to modern emerging technologies, AI tools and digital safety.' }}</p>
            </div>

            <!-- 5. Expert Masterclasses -->
            <div class="capability-card">
                <div class="cap-icon" style="background: rgba(107, 33, 168, 0.12); color: #6b21a8;">
                    <i class="bi bi-people"></i>
                </div>
                <h4>{{ app()->getLocale() === 'hi' ? 'विशेषज्ञ मास्टरक्लास' : 'Expert Masterclasses' }}</h4>
                <p>{{ app()->getLocale() === 'hi' ? 'प्रशासनिक अधिकारियों व विषय-विशेषज्ञों द्वारा प्रेरणादायक व्याख्यान।' : 'Live interactive masterclasses conducted by civil officers and academic subject experts.' }}</p>
            </div>

            <!-- 6. Life Skills & Health -->
            <div class="capability-card">
                <div class="cap-icon" style="background: rgba(217, 70, 239, 0.12); color: #c026d3;">
                    <i class="bi bi-heart-pulse"></i>
                </div>
                <h4>{{ app()->getLocale() === 'hi' ? 'जीवन कौशल व स्वास्थ्य' : 'Life Skills & Health' }}</h4>
                <p>{{ app()->getLocale() === 'hi' ? 'स्वस्थ जीवनशैली, स्वच्छता जागरूकता, मानसिक संबल व पोषण मार्गदर्शन।' : 'Nutrition awareness, hygiene practices, mental resilience and wellness education.' }}</p>
            </div>

            <!-- 7. Community Engagement -->
            <div class="capability-card">
                <div class="cap-icon" style="background: rgba(14, 165, 233, 0.12); color: #0284c7;">
                    <i class="bi bi-diagram-3"></i>
                </div>
                <h4>{{ app()->getLocale() === 'hi' ? 'सामुदायिक सहभागिता' : 'Community Engagement' }}</h4>
                <p>{{ app()->getLocale() === 'hi' ? 'अभिभावक-शिक्षक संवाद, स्थानीय मार्गदर्शन व ग्रामीण युवाओं का जुड़ाव।' : 'Active dialogue with parents, community mentors, and local village leaders.' }}</p>
            </div>

            <!-- 8. Global Opportunities -->
            <div class="capability-card">
                <div class="cap-icon" style="background: rgba(234, 88, 12, 0.12); color: #ea580c;">
                    <i class="bi bi-globe2"></i>
                </div>
                <h4>{{ app()->getLocale() === 'hi' ? 'वैश्विक अवसर' : 'Global Opportunities' }}</h4>
                <p>{{ app()->getLocale() === 'hi' ? 'ग्रामीण पृष्ठभूमि के युवाओं को आधुनिक ज्ञान व संभावनाओं से जोड़ना।' : 'Connecting rural talent to state-of-the-art educational repositories and careers.' }}</p>
            </div>
        </div>
    </div>
</section>
