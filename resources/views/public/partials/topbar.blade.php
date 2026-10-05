<aside class="top-bar" aria-label="Official District Portal Header">
    <div class="container">
        <div class="top-bar-inner">
            <div class="top-bar-left">
                <img src="{{ asset('images/landing/emblem_of_india.svg') }}" alt="Emblem of India" class="gov-emblem" height="22" width="16">
                <span>{{ app()->getLocale() === 'hi' ? 'राजस्थान सरकार • ज़िला प्रशासन, बारां' : 'Government of Rajasthan • District Administration, Baran' }}</span>
            </div>
            <div class="top-bar-right">
                <a href="#mainContent" class="visually-hidden-focusable" style="color: #cbd5e1; font-size: 0.75rem;">
                    {{ app()->getLocale() === 'hi' ? 'मुख्य सामग्री पर जाएं' : 'Skip to main content' }}
                </a>
                <div class="accessibility-controls" aria-label="Text size adjustment">
                    <button type="button" id="fontDec" title="Decrease font size">A-</button>
                    <button type="button" id="fontReset" title="Reset font size">A</button>
                    <button type="button" id="fontInc" title="Increase font size">A+</button>
                </div>
                <div class="lang-switch" aria-label="Language Switcher">
                    <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                    <span style="color: rgba(255,255,255,0.3);">|</span>
                    <a href="{{ route('lang.switch', 'hi') }}" class="{{ app()->getLocale() === 'hi' ? 'active' : '' }}">हिन्दी</a>
                </div>
            </div>
        </div>
    </div>
</aside>
