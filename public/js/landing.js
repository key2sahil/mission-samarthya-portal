/**
 * Mission Samarthya — Public Website Accessibility & UI Enhancements
 * District Administration, Baran, Rajasthan
 * Vanilla JavaScript (No Frameworks)
 */

(function () {
    'use strict';

    // Accessibility: Contrast Toggle
    const contrastBtn = document.getElementById('toggle-contrast');
    if (contrastBtn) {
        contrastBtn.addEventListener('click', function () {
            document.body.classList.toggle('high-contrast');
            const isContrast = document.body.classList.contains('high-contrast');
            localStorage.setItem('ms_high_contrast', isContrast ? '1' : '0');
            this.setAttribute('aria-pressed', isContrast);
        });
        if (localStorage.getItem('ms_high_contrast') === '1') {
            document.body.classList.add('high-contrast');
            contrastBtn.setAttribute('aria-pressed', 'true');
        }
    }

    // Accessibility: Font Size Adjustment
    const fontPlusBtn = document.getElementById('font-plus');
    const fontNormalBtn = document.getElementById('font-normal');
    if (fontPlusBtn && fontNormalBtn) {
        fontPlusBtn.addEventListener('click', function () {
            document.body.classList.add('font-large');
            localStorage.setItem('ms_font_large', '1');
        });
        fontNormalBtn.addEventListener('click', function () {
            document.body.classList.remove('font-large');
            localStorage.setItem('ms_font_large', '0');
        });
        if (localStorage.getItem('ms_font_large') === '1') {
            document.body.classList.add('font-large');
        }
    }

    // Dynamic Live Counter Animation for Stats
    const statCounters = document.querySelectorAll('.counter-value');
    if (statCounters.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.getAttribute('data-target'), 10);
                    if (!isNaN(target) && target > 0) {
                        let current = 0;
                        const step = Math.max(1, Math.floor(target / 40));
                        const timer = setInterval(() => {
                            current += step;
                            if (current >= target) {
                                el.textContent = target;
                                clearInterval(timer);
                            } else {
                                el.textContent = current;
                            }
                        }, 25);
                    }
                    obs.unobserve(el);
                }
            });
        }, { threshold: 0.5 });

        statCounters.forEach(counter => observer.observe(counter));
    }
})();
