<section class="stories-section" id="stories" aria-label="Student Testimonials and Media Recognition">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">{{ app()->getLocale() === 'hi' ? 'धरातल से अनुभव' : 'Field Voices' }}</span>
            <h2 class="section-title">{{ app()->getLocale() === 'hi' ? 'विद्यार्थियों के अनुभव व सफलता की कहानियां' : 'Student Voices & Community Impact' }}</h2>
            <p class="section-description">
                {{ app()->getLocale() === 'hi'
                    ? 'दैनिक भास्कर एवं समाचार माध्यमों में प्रकाशित बारां के राजकीय विद्यालयों की छात्राओं के वास्तविक अनुभव।'
                    : 'Real testimonials published in press coverage (Dainik Bhaskar) reflecting the on-ground impact in rural Baran.' }}
            </p>
        </div>

        <div class="stories-grid">
            @foreach($testimonials as $story)
                <div class="story-card">
                    <div class="story-quote-mark">“</div>
                    <p class="story-quote-body">
                        {{ app()->getLocale() === 'hi' ? $story['quote_hi'] : $story['quote'] }}
                    </p>
                    <div class="story-author">
                        <div>
                            <div class="author-name">{{ app()->getLocale() === 'hi' ? $story['name_hi'] : $story['name'] }}</div>
                            <div class="author-role">{{ app()->getLocale() === 'hi' ? $story['role_hi'] : $story['role'] }}</div>
                        </div>
                        <span class="story-badge">{{ $story['badge'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Press Clippings Preview Grid -->
        <div style="margin-top: 3.5rem; background: #fff; border-radius: var(--radius-lg); padding: 2.25rem; border: 1px solid var(--color-border); box-shadow: var(--shadow-sm);">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--color-primary); margin-bottom: 0.25rem;">
                        {{ app()->getLocale() === 'hi' ? 'प्रमुख समाचार पत्रों में मिशन सामर्थ्य' : 'Published Press Coverage on Mission Samarthya' }}
                    </h3>
                    <p style="font-size: 0.88rem; color: var(--color-text-muted);">
                        {{ app()->getLocale() === 'hi' ? 'दैनिक भास्कर एवं दिशा न्यूज़ द्वारा विशेष रिपोर्टिंग' : 'Independent reporting by regional daily newspapers documenting programme progress.' }}
                    </p>
                </div>
                <span class="badge" style="background: #fef3c7; color: #b45309; padding: 0.4rem 0.85rem; border-radius: 9999px; font-weight: 700; font-size: 0.8rem;">
                    {{ app()->getLocale() === 'hi' ? 'सत्यापित समाचार कतरनें' : 'Verified Press Clippings' }}
                </span>
            </div>

            <div class="press-clippings-grid">
                <div class="gallery-item" data-category="media" data-caption="{{ app()->getLocale() === 'hi' ? 'दैनिक भास्कर: ग्रामीण क्षेत्र के सरकारी स्कूल के विद्यार्थी भी सीख रहे सामान्य ज्ञान व अंग्रेजी बोलना' : 'Dainik Bhaskar Report: Rural school students learning spoken English and general knowledge in Baran' }}" style="height: 240px; aspect-ratio: auto;">
                    <img src="{{ asset('images/landing/news_dainik_bhaskar.jpeg') }}" alt="Dainik Bhaskar News on Mission Samarthya" loading="lazy" style="object-position: top center;">
                    <div class="gallery-overlay">
                        <h5>Dainik Bhaskar — 02 September 2026</h5>
                        <span>{{ app()->getLocale() === 'hi' ? 'क्लिक कर समाचार पढ़ें' : 'Click to view full newspaper clipping' }}</span>
                    </div>
                </div>

                <div class="gallery-item" data-category="media" data-caption="{{ app()->getLocale() === 'hi' ? 'दिशा न्यूज़: बारां के सरकारी स्कूल बने स्मार्ट लर्निंग सेंटर — जिला कलक्टर बालमुकुंद असावा' : 'Disha News Report: Government schools transformed into smart learning centers under Collector guidance' }}" style="height: 240px; aspect-ratio: auto;">
                    <img src="{{ asset('images/landing/news_disha_asawa.jpeg') }}" alt="Disha News on Smart Learning Centers" loading="lazy" style="object-position: top center;">
                    <div class="gallery-overlay">
                        <h5>Disha News — Smart Learning Centers</h5>
                        <span>{{ app()->getLocale() === 'hi' ? 'क्लिक कर समाचार पढ़ें' : 'Click to view full newspaper clipping' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
