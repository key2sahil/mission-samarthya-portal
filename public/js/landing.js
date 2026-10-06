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
    // 4. Gallery Filter Tabs & Carousel State
    // -------------------------------------------------------------
    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = Array.from(document.querySelectorAll('.gallery-item'));
    let activeCategory = 'all';

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            activeCategory = btn.getAttribute('data-filter') || 'all';
            galleryItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category');
                if (activeCategory === 'all' || itemCategory === activeCategory) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // -------------------------------------------------------------
    // 5. Gallery Lightbox Carousel Modal
    // -------------------------------------------------------------
    const modal = document.getElementById('galleryModal');
    const modalImg = document.getElementById('modalImg');
    const modalCaption = document.getElementById('modalCaption');
    const modalCategory = document.getElementById('modalCategory');
    const modalCounter = document.getElementById('modalCounter');
    const modalClose = document.getElementById('modalClose');
    const modalPrev = document.getElementById('modalPrev');
    const modalNext = document.getElementById('modalNext');

    let currentPlaylist = [];
    let currentIndex = 0;

    const isHindi = document.documentElement.lang === 'hi' || document.body.classList.contains('devanagari');

    const categoryLabels = {
        'all': isHindi ? 'सभी झलकियां' : 'All Glimpses',
        'samarth-yuva': 'Samarth Yuva',
        'swastha-bachpan': 'Swastha Bachpan',
        'saksham-sakhi': 'Saksham Sakhi',
        'media': isHindi ? 'समाचार कतरनें' : 'Media Clippings'
    };

    function getFilteredItems() {
        const visible = galleryItems.filter(item => {
            const cat = item.getAttribute('data-category');
            if (activeCategory === 'all') return true;
            return cat === activeCategory;
        });

        return visible.map(item => {
            const img = item.querySelector('img');
            const cat = item.getAttribute('data-category') || 'all';
            const domainSpan = item.querySelector('.gallery-overlay span');
            return {
                el: item,
                src: img ? img.src : '',
                alt: img ? img.alt : '',
                caption: item.getAttribute('data-caption') || '',
                category: cat,
                domain: domainSpan ? domainSpan.textContent.trim() : (categoryLabels[cat] || cat)
            };
        });
    }

    function renderSlide(index) {
        if (!currentPlaylist.length) return;

        currentIndex = (index + currentPlaylist.length) % currentPlaylist.length;
        const currentItem = currentPlaylist[currentIndex];

        if (modalImg) {
            modalImg.classList.add('fade-out');
            setTimeout(() => {
                modalImg.src = currentItem.src;
                modalImg.alt = currentItem.alt || currentItem.caption;
                modalImg.classList.remove('fade-out');
            }, 120);
        }

        if (modalCaption) {
            modalCaption.textContent = currentItem.caption || '';
        }

        if (modalCategory) {
            modalCategory.textContent = currentItem.domain || categoryLabels[currentItem.category] || currentItem.category;
        }

        if (modalCounter) {
            modalCounter.textContent = `${currentIndex + 1} / ${currentPlaylist.length}`;
        }

        if (modalPrev && modalNext) {
            if (currentPlaylist.length <= 1) {
                modalPrev.style.display = 'none';
                modalNext.style.display = 'none';
            } else {
                modalPrev.style.display = 'flex';
                modalNext.style.display = 'flex';
            }
        }
    }

    function openModalWithItem(item) {
        currentPlaylist = getFilteredItems();

        let foundIdx = currentPlaylist.findIndex(p => p.el === item);
        if (foundIdx === -1) {
            const img = item.querySelector('img');
            const cat = item.getAttribute('data-category') || 'all';
            currentPlaylist = [{
                el: item,
                src: img ? img.src : '',
                alt: img ? img.alt : '',
                caption: item.getAttribute('data-caption') || '',
                category: cat,
                domain: categoryLabels[cat] || cat
            }];
            foundIdx = 0;
        }

        renderSlide(foundIdx);
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    if (modal && modalImg) {
        galleryItems.forEach(item => {
            item.addEventListener('click', () => openModalWithItem(item));
            item.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openModalWithItem(item);
                }
            });
        });

        if (modalClose) modalClose.addEventListener('click', closeModal);

        if (modalPrev) {
            modalPrev.addEventListener('click', (e) => {
                e.stopPropagation();
                renderSlide(currentIndex - 1);
            });
        }

        if (modalNext) {
            modalNext.addEventListener('click', (e) => {
                e.stopPropagation();
                renderSlide(currentIndex + 1);
            });
        }

        modal.addEventListener('click', (e) => {
            if (e.target === modal || e.target.classList.contains('gallery-modal-media-wrapper')) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (!modal.classList.contains('show')) return;

            if (e.key === 'Escape') {
                closeModal();
            } else if (e.key === 'ArrowLeft') {
                renderSlide(currentIndex - 1);
            } else if (e.key === 'ArrowRight') {
                renderSlide(currentIndex + 1);
            }
        });

        // Touch Swipe Gestures for Mobile
        let touchStartX = 0;
        let touchEndX = 0;

        modal.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        modal.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            const threshold = 40;
            if (touchEndX < touchStartX - threshold) {
                renderSlide(currentIndex + 1);
            } else if (touchEndX > touchStartX + threshold) {
                renderSlide(currentIndex - 1);
            }
        }, { passive: true });
    }
});
