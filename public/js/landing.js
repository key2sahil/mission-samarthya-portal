/**
 * MISSION SAMARTHYA — PUBLIC LANDING SITE SCRIPT
 * Lightweight, vanilla JavaScript for accessibility, interactions, and counters.
 */

document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // 1. Mobile Menu Toggle
    // -------------------------------------------------------------
    const mobileToggle = document.getElementById('mobileToggle');
    const navMenu = document.getElementById('navMenu');

    if (mobileToggle && navMenu) {
        const closeMobileMenu = () => {
            navMenu.classList.remove('show');
            mobileToggle.setAttribute('aria-expanded', 'false');
            const icon = mobileToggle.querySelector('i');
            if (icon) {
                icon.className = 'bi bi-list';
            }
        };

        mobileToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const isExpanded = navMenu.classList.toggle('show');
            mobileToggle.setAttribute('aria-expanded', isExpanded);
            const icon = mobileToggle.querySelector('i');
            if (icon) {
                icon.className = isExpanded ? 'bi bi-x-lg' : 'bi bi-list';
            }
        });

        // Close on link click
        navMenu.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', closeMobileMenu);
        });

        // Close when clicking outside of nav menu
        document.addEventListener('click', (e) => {
            if (navMenu.classList.contains('show') && !navMenu.contains(e.target) && !mobileToggle.contains(e.target)) {
                closeMobileMenu();
            }
        });

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && navMenu.classList.contains('show')) {
                closeMobileMenu();
            }
        });
    }

    // -------------------------------------------------------------
    // Nav Link Active ScrollSpy & Click Handler
    // -------------------------------------------------------------
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = [];
    let isClickScrolling = false;
    let clickScrollTimer = null;

    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href && href.startsWith('#')) {
            const sec = document.querySelector(href);
            if (sec) {
                sections.push({ el: sec, link: link });
            }

            link.addEventListener('click', () => {
                isClickScrolling = true;
                navLinks.forEach(l => l.classList.remove('active'));
                link.classList.add('active');

                clearTimeout(clickScrollTimer);
                clickScrollTimer = setTimeout(() => {
                    isClickScrolling = false;
                }, 900);
            });
        }
    });

    const updateScrollSpy = () => {
        if (isClickScrolling || sections.length === 0) return;

        // Ensure sections are checked in document top-to-bottom order
        sections.sort((a, b) => a.el.offsetTop - b.el.offsetTop);

        const scrollPos = window.scrollY + 140;
        let activeLink = null;

        for (let i = 0; i < sections.length; i++) {
            const item = sections[i];
            const top = item.el.offsetTop;
            const bottom = top + item.el.offsetHeight;

            if (scrollPos >= top && scrollPos < bottom) {
                activeLink = item.link;
                break;
            } else if (scrollPos >= top) {
                activeLink = item.link;
            }
        }

        if (activeLink) {
            navLinks.forEach(l => l.classList.remove('active'));
            activeLink.classList.add('active');
        }
    };

    if (sections.length > 0) {
        window.addEventListener('scroll', updateScrollSpy, { passive: true });
        window.addEventListener('resize', updateScrollSpy, { passive: true });
        window.addEventListener('load', updateScrollSpy, { passive: true });

        // If URL has a specific hash on page load (e.g. #about)
        if (window.location.hash) {
            const initialLink = document.querySelector(`.nav-link[href="${window.location.hash}"]`);
            if (initialLink) {
                isClickScrolling = true;
                navLinks.forEach(l => l.classList.remove('active'));
                initialLink.classList.add('active');
                setTimeout(() => {
                    isClickScrolling = false;
                }, 1000);
            }
        }
    }

    // -------------------------------------------------------------
    // 2. Accessibility Font Size Controls
    // -------------------------------------------------------------
    let currentZoom = 100;
    const btnDecrease = document.getElementById('fontDec');
    const btnReset = document.getElementById('fontReset');
    const btnIncrease = document.getElementById('fontInc');

    if (btnDecrease && btnReset && btnIncrease) {
        btnDecrease.addEventListener('click', () => {
            if (currentZoom > 85) {
                currentZoom -= 5;
                document.documentElement.style.fontSize = `${(currentZoom / 100) * 16}px`;
            }
        });
        btnReset.addEventListener('click', () => {
            currentZoom = 100;
            document.documentElement.style.fontSize = '16px';
        });
        btnIncrease.addEventListener('click', () => {
            if (currentZoom < 125) {
                currentZoom += 5;
                document.documentElement.style.fontSize = `${(currentZoom / 100) * 16}px`;
            }
        });
    }

    // -------------------------------------------------------------
    // 3. Animated Statistics Counters
    // -------------------------------------------------------------
    const statCounters = document.querySelectorAll('.stat-number[data-target]');
    if ('IntersectionObserver' in window && statCounters.length > 0) {
        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.getAttribute('data-target'), 10) || 0;
                    animateValue(counter, 0, target, 1500);
                    observer.unobserve(counter);
                }
            });
        }, { threshold: 0.25 });

        statCounters.forEach(counter => counterObserver.observe(counter));
    }

    function animateValue(obj, start, end, duration) {
        if (end === 0) {
            obj.textContent = '0';
            return;
        }
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            obj.textContent = Math.floor(progress * (end - start) + start).toLocaleString('en-IN');
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                obj.textContent = end.toLocaleString('en-IN');
            }
        };
        window.requestAnimationFrame(step);
    }

    // -------------------------------------------------------------
    // 4. Gallery Filter Tabs
    // -------------------------------------------------------------
    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');
            galleryItems.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // -------------------------------------------------------------
    // 5. Gallery Lightbox Modal
    // -------------------------------------------------------------
    const modal = document.getElementById('galleryModal');
    const modalImg = document.getElementById('modalImg');
    const modalCaption = document.getElementById('modalCaption');
    const modalClose = document.getElementById('modalClose');

    if (modal && modalImg && modalCaption) {
        galleryItems.forEach(item => {
            item.addEventListener('click', () => {
                const img = item.querySelector('img');
                const caption = item.getAttribute('data-caption');
                if (img) {
                    modalImg.src = img.src;
                    modalCaption.textContent = caption || '';
                    modal.classList.add('show');
                    document.body.style.overflow = 'hidden';
                }
            });
        });

        const closeModal = () => {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        };

        if (modalClose) {
            modalClose.addEventListener('click', closeModal);
        }

        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('show')) {
                closeModal();
            }
        });
    }
});
