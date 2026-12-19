import './bootstrap';

import Alpine from 'alpinejs';
import {
    THEME_VALUES,
    createThemePreferenceController,
    normalizeThemePreference,
    resolveThemePreference,
} from './theme-preference';

window.Alpine = Alpine;

Alpine.start();

const THEME_PORTALS = ['admin', 'student', 'teacher'];

function applyThemePreference(preference) {
    const normalized = normalizeThemePreference(preference);
    const root = document.documentElement;
    const systemDark = typeof window.matchMedia === 'function'
        && window.matchMedia('(prefers-color-scheme: dark)').matches;
    const resolved = resolveThemePreference(normalized, systemDark);

    root.classList.toggle('dark', resolved === 'dark');
    root.style.colorScheme = resolved;
    root.dataset.themePreference = normalized;

    document.querySelectorAll('[data-theme-choice]').forEach((button) => {
        const active = button.dataset.themeChoice === normalized;
        button.setAttribute('aria-pressed', active ? 'true' : 'false');
        button.classList.toggle('is-active', active);
    });
}

function initThemeManager() {
    const root = document.documentElement;

    // Theme controls and initialization belong only to role portal layouts.
    if (!THEME_PORTALS.includes(root.dataset.themePortal ?? '')) {
        return;
    }

    const themeCacheKey = `sms.portal.${root.dataset.themePortal}.theme`;
    const status = document.querySelector('[data-theme-status]');
    const initial = normalizeThemePreference(root.dataset.themePreference);

    const readCachedPreference = () => {
        try {
            const cached = window.sessionStorage.getItem(themeCacheKey);

            return THEME_VALUES.includes(cached) ? cached : null;
        } catch (error) {
            return null;
        }
    };

    const cachePreference = (preference) => {
        try {
            window.sessionStorage.setItem(themeCacheKey, preference);
        } catch (error) {
            // Theme saving still works when browser storage is unavailable.
        }
    };

    const setStatus = (message) => {
        if (!status) {
            return;
        }

        status.textContent = message;
        status.classList.toggle('hidden', !message);
    };

    applyThemePreference(initial);
    cachePreference(initial);

    const controller = createThemePreferenceController({
        initialPreference: initial,
        updateUrl: root.dataset.themeUpdateUrl ?? '',
        csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '',
        applyPreference: applyThemePreference,
        onSelect: () => setStatus(''),
        onSuccess: (preference) => {
            setStatus('');
            cachePreference(preference);
        },
        onError: (error, { stale = false } = {}) => {
            console.error(error);

            if (!stale) {
                setStatus('Could not save your theme preference. Please try again.');
            }
        },
    });

    document.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        const button = target?.closest('[data-theme-choice]');
        if (!button || !THEME_VALUES.includes(button.dataset.themeChoice)) {
            return;
        }

        controller.select(button.dataset.themeChoice);
    });

    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) {
            return;
        }

        const cached = readCachedPreference();
        if (cached) {
            controller.sync(cached);
        }
    });

    if (typeof window.matchMedia === 'function') {
        const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
        const handleSystemChange = () => {
            if (root.dataset.themePreference === 'system') {
                applyThemePreference('system');
            }
        };

        if (typeof mediaQuery.addEventListener === 'function') {
            mediaQuery.addEventListener('change', handleSystemChange);
        } else if (typeof mediaQuery.addListener === 'function') {
            mediaQuery.addListener(handleSystemChange);
        }
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initThemeManager);
} else {
    initThemeManager();
}



        const navHeader = document.querySelector('header nav');
        const moreDropdown = document.getElementById('more-dropdown');
        const moreBtn = document.getElementById('more-btn');
        const moreMenu = document.getElementById('more-menu');
        const moreArrow = document.getElementById('more-arrow');

        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileIconOpen = document.getElementById('mobile-icon-open');
        const mobileIconClose = document.getElementById('mobile-icon-close');

        function setDropdownOpen(isOpen) {
            if (!moreMenu || !moreArrow || !moreBtn || !moreDropdown) {
                return;
            }
            moreMenu.classList.toggle('hidden', !isOpen);
            moreArrow.classList.toggle('rotate-180', isOpen);
            moreDropdown.classList.toggle('is-open', isOpen);
            moreBtn.setAttribute('aria-expanded', String(isOpen));
        }

        function setMobileMenuOpen(isOpen) {
            if (!mobileMenu || !mobileIconOpen || !mobileIconClose || !mobileMenuBtn) {
                return;
            }
            mobileMenu.classList.toggle('hidden', !isOpen);
            mobileIconOpen.classList.toggle('hidden', isOpen);
            mobileIconClose.classList.toggle('hidden', !isOpen);
            mobileMenuBtn.setAttribute('aria-expanded', String(isOpen));
        }

        if (moreBtn && moreMenu) {
            moreBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                setDropdownOpen(moreMenu.classList.contains('hidden'));
            });
        }

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                setMobileMenuOpen(mobileMenu.classList.contains('hidden'));
            });
        }

        document.addEventListener('click', (e) => {
            if (moreDropdown && !moreDropdown.contains(e.target)) {
                setDropdownOpen(false);
            }
            if (navHeader && !navHeader.contains(e.target)) {
                setMobileMenuOpen(false);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                setDropdownOpen(false);
                setMobileMenuOpen(false);
            }
        });

        function initMacDockNavbar() {
            const dock = document.getElementById('mac-dock-items');
            const indicator = document.getElementById('dock-active-indicator');
            if (!dock || !indicator) {
                return;
            }

            const dockTargets = Array.from(dock.querySelectorAll('[data-dock-item]'));
            if (!dockTargets.length) {
                return;
            }

            const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
            let activeTarget = dockTargets.find((el) => el.dataset.dockActive === 'true') || null;
            let rafId = null;

            const getSlot = (el) => el.closest('.dock-item-slot') || el;

            const positionIndicator = (target, animate = true) => {
                if (!target || dock.offsetParent === null) {
                    indicator.style.opacity = '0';
                    return;
                }

                const slot = getSlot(target);
                const width = Math.max(22, Math.round(slot.offsetWidth * 0.62));
                const left = Math.round(slot.offsetLeft + (slot.offsetWidth - width) / 2);

                if (!animate) {
                    indicator.classList.remove('is-ready');
                }

                indicator.style.width = `${width}px`;
                indicator.style.transform = `translate3d(${left}px, 0, 0)`;
                indicator.style.opacity = '1';

                if (!animate) {
                    window.requestAnimationFrame(() => {
                        indicator.classList.add('is-ready');
                    });
                }
            };

            const resetMagnification = () => {
                if (rafId !== null) {
                    window.cancelAnimationFrame(rafId);
                    rafId = null;
                }
                dockTargets.forEach((target) => {
                    target.style.transform = '';
                    getSlot(target).style.zIndex = '';
                });
            };

            const applyMagnification = (pointerX) => {
                const radius = 135;
                const maxScale = 1.13;
                const maxLift = 4;

                dockTargets.forEach((target) => {
                    const slot = getSlot(target);
                    const rect = slot.getBoundingClientRect();
                    const centerX = rect.left + rect.width / 2;
                    const dist = Math.abs(pointerX - centerX);
                    const influence = dist < radius
                        ? Math.pow(Math.cos((dist / radius) * (Math.PI / 2)), 2)
                        : 0;

                    const scale = 1 + (maxScale - 1) * influence;
                    const liftY = -(maxLift * influence);

                    target.style.transform = influence > 0.01
                        ? `translate3d(0, ${liftY.toFixed(2)}px, 0) scale(${scale.toFixed(4)})`
                        : '';
                    slot.style.zIndex = influence > 0.35 ? '20' : '';
                });
            };

            dock.addEventListener('pointermove', (e) => {
                if (reducedMotionQuery.matches || e.pointerType === 'touch') {
                    return;
                }
                const pointerX = e.clientX;
                if (rafId !== null) {
                    window.cancelAnimationFrame(rafId);
                }
                rafId = window.requestAnimationFrame(() => {
                    applyMagnification(pointerX);
                    rafId = null;
                });
            });

            dock.addEventListener('pointerleave', resetMagnification);

            dockTargets.forEach((target) => {
                target.addEventListener('click', () => {
                    activeTarget = target;
                    dockTargets.forEach((el) => el.removeAttribute('data-dock-active'));
                    target.setAttribute('data-dock-active', 'true');
                    positionIndicator(target, true);
                });
            });

            dock.querySelectorAll('[data-dock-more-link]').forEach((subLink) => {
                subLink.addEventListener('click', () => {
                    if (moreBtn) {
                        activeTarget = moreBtn;
                        dockTargets.forEach((el) => el.removeAttribute('data-dock-active'));
                        moreBtn.setAttribute('data-dock-active', 'true');
                        positionIndicator(moreBtn, true);
                    }
                });
            });

            positionIndicator(activeTarget, false);

            window.addEventListener('resize', () => {
                positionIndicator(activeTarget, false);
            });

            if (typeof ResizeObserver !== 'undefined') {
                const observer = new ResizeObserver(() => {
                    positionIndicator(activeTarget, false);
                });
                observer.observe(dock);
            }

            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(() => {
                    positionIndicator(activeTarget, false);
                });
            }

            reducedMotionQuery.addEventListener('change', (event) => {
                if (event.matches) {
                    resetMagnification();
                }
            });
        }

        function initEntranceAnimations() {
            const revealElements = Array.from(document.querySelectorAll('[data-reveal]'));
            if (!revealElements.length) {
                return;
            }

            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (prefersReducedMotion || typeof IntersectionObserver === 'undefined') {
                revealElements.forEach((el) => {
                    el.classList.add('is-revealed', 'reveal-done');
                });
                return;
            }

            const markRevealed = (el) => {
                if (el.classList.contains('is-revealed')) {
                    return;
                }
                el.classList.add('is-revealed');

                const delayMs = parseFloat(window.getComputedStyle(el).getPropertyValue('--reveal-delay')) || 0;
                window.setTimeout(() => {
                    el.classList.add('reveal-done');
                }, delayMs + 680);
            };

            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            markRevealed(entry.target);
                            observer.unobserve(entry.target);
                        }
                    });
                },
                {
                    threshold: 0.08,
                    rootMargin: '0px 0px -20px 0px',
                }
            );

            revealElements.forEach((el) => observer.observe(el));
        }

        function initThemeToggle() {
            const toggleBtn = document.getElementById('theme-toggle-btn');
            if (!toggleBtn) {
                return;
            }

            const sunIcon = document.getElementById('theme-icon-sun');
            const moonIcon = document.getElementById('theme-icon-moon');

            const syncToggleState = (isDark) => {
                document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
                toggleBtn.setAttribute('aria-pressed', String(isDark));
                toggleBtn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
                toggleBtn.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
                if (sunIcon && moonIcon) {
                    sunIcon.classList.toggle('hidden', !isDark);
                    moonIcon.classList.toggle('hidden', isDark);
                }
            };

            syncToggleState(document.documentElement.classList.contains('dark'));

            toggleBtn.addEventListener('click', () => {
                const isDark = document.documentElement.classList.toggle('dark');
                try {
                    localStorage.setItem('schoolms-theme', isDark ? 'dark' : 'light');
                } catch (e) {}
                syncToggleState(isDark);
            });
        }

        initThemeToggle();
        initMacDockNavbar();
        initEntranceAnimations();

        // School Carousel
        const carousel = document.getElementById('school-carousel');
        const carouselTrack = document.getElementById('carousel-track');
        const carouselPrev = document.getElementById('carousel-prev');
        const carouselNext = document.getElementById('carousel-next');
        const carouselDots = document.querySelectorAll('.carousel-dot');
        const totalSlides = carouselDots.length;

        if (carousel && carouselTrack && carouselPrev && carouselNext && totalSlides > 0) {
            let currentSlide = 0;
            let autoSlideTimer = null;

            function goToSlide(index) {
                currentSlide = (index + totalSlides) % totalSlides;
                carouselTrack.style.transform = `translateX(-${currentSlide * 100}%)`;

                carouselDots.forEach((dot, i) => {
                    const isActive = i === currentSlide;
                    dot.classList.toggle('w-7', isActive);
                    dot.classList.toggle('bg-sky-500', isActive);
                    dot.classList.toggle('dark:bg-cyan-400', isActive);
                    dot.classList.toggle('w-2.5', !isActive);
                    dot.classList.toggle('bg-white/80', !isActive);
                    dot.classList.toggle('dark:bg-slate-600', !isActive);
                });
            }

            function startAutoSlide() {
                stopAutoSlide();
                autoSlideTimer = setInterval(() => goToSlide(currentSlide + 1), 5000);
            }

            function stopAutoSlide() {
                if (autoSlideTimer) {
                    clearInterval(autoSlideTimer);
                    autoSlideTimer = null;
                }
            }

            carouselPrev.addEventListener('click', () => {
                goToSlide(currentSlide - 1);
                startAutoSlide();
            });

            carouselNext.addEventListener('click', () => {
                goToSlide(currentSlide + 1);
                startAutoSlide();
            });

            carouselDots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    goToSlide(Number(dot.dataset.slide));
                    startAutoSlide();
                });
            });

            carousel.addEventListener('mouseenter', stopAutoSlide);
            carousel.addEventListener('mouseleave', startAutoSlide);

            startAutoSlide();
        }
