import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();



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
            moreMenu.classList.toggle('hidden', !isOpen);
            moreArrow.classList.toggle('rotate-180', isOpen);
            moreBtn.setAttribute('aria-expanded', String(isOpen));
        }

        function setMobileMenuOpen(isOpen) {
            mobileMenu.classList.toggle('hidden', !isOpen);
            mobileIconOpen.classList.toggle('hidden', isOpen);
            mobileIconClose.classList.toggle('hidden', !isOpen);
            mobileMenuBtn.setAttribute('aria-expanded', String(isOpen));
        }

        moreBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            setDropdownOpen(moreMenu.classList.contains('hidden'));
        });

        mobileMenuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            setMobileMenuOpen(mobileMenu.classList.contains('hidden'));
        });

        document.addEventListener('click', (e) => {
            if (!moreDropdown.contains(e.target)) {
                setDropdownOpen(false);
            }
            if (!navHeader.contains(e.target)) {
                setMobileMenuOpen(false);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                setDropdownOpen(false);
                setMobileMenuOpen(false);
            }
        });

        // School Carousel
        const carousel = document.getElementById('school-carousel');
        const carouselTrack = document.getElementById('carousel-track');
        const carouselPrev = document.getElementById('carousel-prev');
        const carouselNext = document.getElementById('carousel-next');
        const carouselDots = document.querySelectorAll('.carousel-dot');
        const totalSlides = carouselDots.length;
        let currentSlide = 0;
        let autoSlideTimer = null;

        function goToSlide(index) {
            currentSlide = (index + totalSlides) % totalSlides;
            carouselTrack.style.transform = `translateX(-${currentSlide * 100}%)`;

            carouselDots.forEach((dot, i) => {
                const isActive = i === currentSlide;
                dot.classList.toggle('w-7', isActive);
                dot.classList.toggle('bg-sky-500', isActive);
                dot.classList.toggle('w-2.5', !isActive);
                dot.classList.toggle('bg-white/80', !isActive);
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
