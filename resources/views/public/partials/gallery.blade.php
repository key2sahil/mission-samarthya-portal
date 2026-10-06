<section class="gallery-section" id="gallery" aria-label="Photo Gallery and Field Glimpses">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">{{ app()->getLocale() === 'hi' ? 'फील्ड झलकियां' : 'Visual Glimpses' }}</span>
            <h2 class="section-title">{{ app()->getLocale() === 'hi' ? 'मिशन सामर्थ्य फोटो गैलरी' : 'Mission Samarthya Field Gallery' }}</h2>
            <p class="section-description">
                {{ app()->getLocale() === 'hi'
                    ? 'बारां जिले के विभिन्न विकासखंडों में संचालित कक्षाओं, स्वास्थ्य शिविरों व महिला स्वयं सहायता समूह गतिविधियों की वास्तविक तस्वीरें।'
                    : 'Authentic photographs documenting ongoing smart classrooms, health monitoring, and women-led rural initiatives across Baran district.' }}
            </p>
        </div>

        <div class="gallery-filters" role="tablist" aria-label="Gallery category filters">
            <button type="button" class="filter-btn active" data-filter="all">{{ app()->getLocale() === 'hi' ? 'सभी' : 'All Glimpses' }}</button>
            <button type="button" class="filter-btn" data-filter="samarth-yuva">Samarth Yuva</button>
            <button type="button" class="filter-btn" data-filter="swastha-bachpan">Swastha Bachpan</button>
            <button type="button" class="filter-btn" data-filter="saksham-sakhi">Saksham Sakhi</button>
            <button type="button" class="filter-btn" data-filter="media">{{ app()->getLocale() === 'hi' ? 'समाचार कतरनें' : 'Media Clippings' }}</button>
        </div>

        <div class="gallery-grid">
            @foreach($gallery as $item)
                <div class="gallery-item" data-category="{{ $item['category'] }}" data-caption="{{ app()->getLocale() === 'hi' ? $item['caption_hi'] : $item['caption'] }}" tabindex="0" role="button" aria-label="Open image: {{ app()->getLocale() === 'hi' ? $item['caption_hi'] : $item['caption'] }}">
                    <img src="{{ asset($item['image']) }}" alt="{{ app()->getLocale() === 'hi' ? $item['caption_hi'] : $item['caption'] }}" loading="lazy">
                    <div class="gallery-overlay">
                        <h5>{{ app()->getLocale() === 'hi' ? $item['caption_hi'] : $item['caption'] }}</h5>
                        <span>{{ $item['domain'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
