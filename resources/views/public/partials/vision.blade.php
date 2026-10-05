<section class="vision-section" id="vision" aria-label="Vision of Mission Samarthya">
    <div id="about" style="position: relative; top: -85px;"></div>
    <div class="container">
        <div class="vision-card-container">
            <!-- Left Quotation Card (Preserving client exact wording) -->
            <div class="vision-quote-box">
                <i class="bi bi-quote quote-icon"></i>
                <blockquote class="vision-quote-text">
                    “Clean Children, Skilled Girls, Confident Youth for a Stronger Baran.”
                </blockquote>
                <div class="vision-quote-author">
                    {{ app()->getLocale() === 'hi' ? '— मिशन सामर्थ्य संकल्पना' : '— Mission Samarthya Guiding Vision' }}
                </div>
            </div>

            <!-- Right Content -->
            <div class="vision-content">
                <span class="section-subtitle">{{ app()->getLocale() === 'hi' ? 'हमारा विज़न' : 'Our Vision' }}</span>
                <h3>
                    {{ app()->getLocale() === 'hi' 
                        ? 'आत्मविश्वासी बालिकाएं। समर्थ युवा। एक सशक्त और समृद्ध बारां।' 
                        : 'Confident Girls. Capable Youth. A Stronger Baran.' }}
                </h3>
                <p>
                    {{ app()->getLocale() === 'hi'
                        ? 'मिशन सामर्थ्य का उद्देश्य ग्रामीण बच्चों, बालिकाओं और युवाओं में अंग्रेजी भाषा दक्षता, डिजिटल साक्षरता, प्रतियोगी परीक्षा तैयारी, स्वास्थ्य जागरूकता और जीवन कौशल को सुव्यवस्थित ऑनलाइन कक्षाओं व विशेषज्ञ मार्गदर्शन द्वारा सशक्त बनाना है।'
                        : 'Mission Samarthya aims to strengthen English proficiency, digital skills, career awareness, health and life skills among rural children, girls and youth through structured learning, expert sessions and community-driven resources.' }}
                </p>

                <!-- Impact Areas Badges -->
                <div class="vision-pill-list">
                    <span class="vision-pill-badge">
                        <i class="bi bi-mortarboard-fill text-primary"></i>
                        {{ app()->getLocale() === 'hi' ? 'शिक्षा एवं डिजिटल कौशल' : 'Education & Digital Skills' }}
                    </span>
                    <span class="vision-pill-badge">
                        <i class="bi bi-heart-pulse-fill text-danger"></i>
                        {{ app()->getLocale() === 'hi' ? 'स्वास्थ्य एवं पोषण' : 'Health & Hygiene' }}
                    </span>
                    <span class="vision-pill-badge">
                        <i class="bi bi-person-workspace text-info"></i>
                        {{ app()->getLocale() === 'hi' ? 'कौशल विकास व करियर मार्गदर्शन' : 'Skill Development & Career' }}
                    </span>
                    <span class="vision-pill-badge">
                        <i class="bi bi-gender-female text-warning"></i>
                        {{ app()->getLocale() === 'hi' ? 'महिला स्वावलंबन' : 'Women Empowerment' }}
                    </span>
                    <span class="vision-pill-badge">
                        <i class="bi bi-people-fill text-success"></i>
                        {{ app()->getLocale() === 'hi' ? 'सशक्त समुदाय' : 'Stronger Communities' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>
