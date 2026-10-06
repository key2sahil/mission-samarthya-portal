<section class="program-feature-section" id="saksham-sakhi" aria-label="Saksham Sakhi Initiative">
    <div class="container">
        <div class="program-feature-grid">
            <div class="program-feature-text">
                <span class="program-badge-tag" style="background: #f3e8ff; color: #7e22ce;">
                    <i class="bi bi-gender-female"></i>
                    <span>{{ app()->getLocale() === 'hi' ? 'स्तंभ 03: सक्षम सखी' : 'Pillar 03: Saksham Sakhi' }}</span>
                </span>
                <h3 class="program-title">
                    {{ app()->getLocale() === 'hi' ? 'सक्षम सखी — स्वरोजगार से महिला सशक्तिकरण' : 'Saksham Sakhi: Women-Led Livelihoods' }}
                </h3>
                <p class="program-description">
                    {{ app()->getLocale() === 'hi'
                        ? 'राजीविका स्वयं सहायता समूहों (SHGs) एवं वन धन विकास केंद्रों (VDVKs) के माध्यम से विशेष रूप से सहरिया जनजाति की महिलाओं को आत्मनिर्भर बनाना। स्थानीय कृषि व वनोपज का वैज्ञानिक प्रसंस्करण, ब्रांडिंग और सीधा बाजार जुड़ाव।'
                        : 'Fostering economic independence among rural and Sahariya tribal women through Rajeevika Self-Help Groups (SHGs) and Van Dhan Vikas Kendras (VDVKs) with modernized processing, packaging, and institutional market access.' }}
                </p>

                <ul class="program-bullets">
                    <li>
                        <i class="bi bi-check2-circle text-purple" style="color: #7e22ce;"></i>
                        <span><strong>{{ app()->getLocale() === 'hi' ? 'प्रमुख स्थानीय उत्पाद:' : 'Key Value-Added Products:' }}</strong> {{ app()->getLocale() === 'hi' ? 'शुद्ध लाल मिर्च, धनिया व हल्दी पाउडर, प्राकृतिक वन शहद तथा चिरौंजी का मानकीकृत प्रसंस्करण।' : 'Pure red chilli, coriander, turmeric powder, natural forest honey, and chironji seeds.' }}</span>
                    </li>
                    <li>
                        <i class="bi bi-check2-circle text-purple" style="color: #7e22ce;"></i>
                        <span><strong>{{ app()->getLocale() === 'hi' ? 'ग्रामश्री राजसखी मार्ट:' : 'Gram Shri Rajsakhi Mart:' }}</strong> {{ app()->getLocale() === 'hi' ? '17 अगस्त 2026 को माननीय मुख्यमंत्री, राजस्थान द्वारा भव्य उद्घाटन; जिला मुख्यालय पर स्वयं सहायता समूह उत्पादों का स्थायी रिटेल केंद्र।' : 'Formally inaugurated on 17 August 2026 by Hon’ble Chief Minister, Rajasthan as a retail hub.' }}</span>
                    </li>
                    <li>
                        <i class="bi bi-check2-circle text-purple" style="color: #7e22ce;"></i>
                        <span><strong>{{ app()->getLocale() === 'hi' ? 'संस्थागत खरीद (MDM):' : 'Institutional Market Linkage:' }}</strong> {{ app()->getLocale() === 'hi' ? 'मिड-डे मील (MDM) योजना एवं सहकारी भंडारों के माध्यम से मसालों की थोक आपूर्ति व महिला समूहों को नियमित आय।' : 'Integration with Mid-Day Meal scheme and cooperative stores ensuring sustained collective revenue.' }}</span>
                    </li>
                </ul>

                <div style="background: #f3e8ff; border-radius: 12px; padding: 1.25rem 1.5rem; border-left: 4px solid #7e22ce;">
                    <div style="font-weight: 800; color: #7e22ce; font-size: 0.88rem; text-transform: uppercase;">
                        {{ app()->getLocale() === 'hi' ? 'समर्थ सखी लोन योजना' : 'Samarth Sakhi Loan Support' }}
                    </div>
                    <div style="color: #334155; font-size: 0.95rem; font-weight: 600; margin-top: 0.25rem;">
                        {{ app()->getLocale() === 'hi'
                            ? 'सक्रिय महिला कार्यकर्ताओं को फील्ड आवागमन हेतु ₹1 लाख तक का आसान ऋण और स्कूटी वितरण से गतिशीलता प्रोत्साहन।'
                            : 'Concessional mobility credit up to ₹1 Lakh enabling two-wheeler access for active village women entrepreneurs.' }}
                    </div>
                </div>
            </div>

            <div class="program-feature-media">
                <div class="program-media-card">
                    <img src="{{ asset('images/landing/saksham_sakhi_mart.png') }}" alt="Gram Shri Rajsakhi Mart in Baran" width="600" height="380" loading="lazy">
                    <div class="program-media-caption">
                        {{ app()->getLocale() === 'hi' ? 'ग्रामश्री राजसखी मार्ट: स्वयं सहायता समूहों के उत्पादों का विक्रय केंद्र, बारां' : 'Gram Shri Rajsakhi Mart: Dedicated retail outlet for SHG products in Baran' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
