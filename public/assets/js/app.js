document.addEventListener('DOMContentLoaded', function () {

    /* =========================================
       1. NAVIGATION SCROLL EFFECT
    ========================================= */

    const header = document.getElementById('siteHeader');

    function updateHeader() {
        if (header) {
            header.classList.toggle('scrolled', window.scrollY > 50);
        }
    }

    updateHeader();

    window.addEventListener('scroll', updateHeader, {
        passive: true
    });


    /* =========================================
       2. MOBILE NAVIGATION
    ========================================= */

    const navbarToggler = document.querySelector('.nav-toggle');
    const navbar = document.getElementById('mainNavigation');

    if (navbarToggler && navbar) {
        navbarToggler.addEventListener('click', () => {
            const isOpen = navbar.classList.toggle('is-open');
            navbarToggler.setAttribute('aria-expanded', String(isOpen));
        });

        navbar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navbar.classList.remove('is-open');
                navbarToggler.setAttribute('aria-expanded', 'false');
            });
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 991) {
                navbar.classList.remove('is-open');
                navbarToggler.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* HERO IMAGE CONTROLS */
    const heroBackground = document.querySelector('.hero-background');
    const heroDots = document.querySelectorAll('.hero-pagination button');
    let heroTransitionTimer = null;

    heroDots.forEach(dot => {
        dot.addEventListener('click', () => {
            if (!heroBackground) {
                return;
            }

            heroDots.forEach(item => {
                const isActive = item === dot;
                item.classList.toggle('active', isActive);
                item.setAttribute('aria-current', String(isActive));
            });

            window.clearTimeout(heroTransitionTimer);
            heroBackground.classList.add('is-transitioning');
            heroTransitionTimer = window.setTimeout(() => {
                heroBackground.style.backgroundImage = `url("${dot.dataset.heroImage}")`;
                heroBackground.classList.remove('is-transitioning');
            }, 180);
        });
    });
    /* =========================================
       3. SCROLL REVEAL ANIMATIONS
    ========================================= */

    const revealElements = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {

        const revealObserver = new IntersectionObserver((entries, observer) => {

            entries.forEach(entry => {

                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }

            });

        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        revealElements.forEach(element => {
            revealObserver.observe(element);
        });

    } else {

        revealElements.forEach(element => {
            element.classList.add('visible');
        });

    }


    /* =========================================
       4. SCRIPTURE & ANNOUNCEMENTS SLIDER
    ========================================= */

    const slider = document.getElementById('inspirationSlider');

    if (slider) {

        const slides = slider.querySelectorAll('.inspiration-slide');
        const dots = slider.querySelectorAll('.inspiration-dot');

        const previous = document.getElementById('inspirationPrevious');
        const next = document.getElementById('inspirationNext');
        const pause = document.getElementById('inspirationPause');
        const progress = document.getElementById('inspirationProgress');

        const duration = 7000;

        let current = Array.from(slides).findIndex(slide => slide.classList.contains('active'));
        if (current < 0) {
            current = 0;
        }
        let timer = null;
        let paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let hovering = false;

        if (slides.length > 0) {

            /* UPDATE PLAY/PAUSE BUTTON */

            function updatePauseButton() {

                if (!pause) return;

                pause.innerHTML = paused
                    ? '<i class="fas fa-play"></i>'
                    : '<i class="fas fa-pause"></i>';

                pause.setAttribute(
                    'aria-label',
                    paused ? 'Play slideshow' : 'Pause slideshow'
                );

            }


            /* RESET AND ANIMATE PROGRESS */

            function animateProgress() {

                if (!progress) return;

                progress.style.transition = 'none';
                progress.style.width = '0%';

                if (!paused && !hovering) {

                    requestAnimationFrame(() => {

                        requestAnimationFrame(() => {

                            progress.style.transition = `width ${duration}ms linear`;
                            progress.style.width = '100%';

                        });

                    });

                }

            }


            /* DISPLAY SELECTED SLIDE */

            function showSlide(index) {

                current = (index + slides.length) % slides.length;

                slides.forEach((slide, i) => {

                    const active = i === current;

                    slide.classList.toggle('active', active);
                    slide.setAttribute('aria-hidden', String(!active));

                });

                dots.forEach((dot, i) => {

                    const active = i === current;

                    dot.classList.toggle('active', active);
                    dot.setAttribute('aria-current', active ? 'true' : 'false');

                });

                animateProgress();

            }


            /* STOP AUTOMATIC SLIDING */

            function stopTimer() {

                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }

            }


            /* START AUTOMATIC SLIDING */

            function startTimer() {

                stopTimer();

                if (paused || hovering || document.hidden) return;

                animateProgress();

                timer = setInterval(() => {

                    showSlide(current + 1);

                }, duration);

            }


            /* PREVIOUS SLIDE */

            if (previous) {

                previous.addEventListener('click', () => {

                    showSlide(current - 1);
                    startTimer();

                });

            }


            /* NEXT SLIDE */

            if (next) {

                next.addEventListener('click', () => {

                    showSlide(current + 1);
                    startTimer();

                });

            }


            /* SLIDE INDICATORS */

            dots.forEach((dot, index) => {

                dot.addEventListener('click', () => {

                    showSlide(index);
                    startTimer();

                });

            });


            /* PLAY / PAUSE */

            if (pause) {

                pause.addEventListener('click', () => {

                    paused = !paused;

                    updatePauseButton();

                    if (paused) {

                        stopTimer();

                        if (progress) {
                            progress.style.transition = 'none';
                        }

                    } else {

                        startTimer();

                    }

                });

            }


            /* PAUSE WHEN MOUSE HOVERS OVER SLIDER */

            slider.addEventListener('mouseenter', () => {

                hovering = true;
                stopTimer();

                if (progress) {
                    progress.style.transition = 'none';
                }

            });


            slider.addEventListener('mouseleave', () => {

                hovering = false;
                startTimer();

            });


            /* PAUSE WHEN PAGE IS NOT VISIBLE */

            document.addEventListener('visibilitychange', () => {

                if (document.hidden) {

                    stopTimer();

                } else {

                    startTimer();

                }

            });


            /* INITIALISE SLIDER */

            showSlide(current);
            updatePauseButton();
            startTimer();

        }

    }


    /* =========================================
       5. ANIMATED IMPACT STATISTICS
    ========================================= */

    const counters = document.querySelectorAll('.counter');

    function animateCounter(counter) {

        const target = Number(counter.dataset.target) || 0;

        if (target <= 0) return;

        const duration = 1800;
        const start = performance.now();

        function updateCounter(time) {

            const elapsed = Math.min((time - start) / duration, 1);

            // Smooth ease-out animation
            const eased = 1 - Math.pow(1 - elapsed, 3);

            const value = Math.floor(target * eased);

            counter.textContent = value.toLocaleString();

            if (elapsed < 1) {

                requestAnimationFrame(updateCounter);

            } else {

                counter.textContent = target.toLocaleString();

            }

        }

        requestAnimationFrame(updateCounter);

    }


    if ('IntersectionObserver' in window) {

        const counterObserver = new IntersectionObserver((entries, observer) => {

            entries.forEach(entry => {

                if (entry.isIntersecting) {

                    animateCounter(entry.target);

                    observer.unobserve(entry.target);

                }

            });

        }, {
            threshold: 0.5
        });

        counters.forEach(counter => {
            counterObserver.observe(counter);
        });

    } else {

        counters.forEach(counter => {
            animateCounter(counter);
        });

    }


    /* =========================================
       6. ACCESSIBILITY: KEYBOARD SLIDER CONTROL
    ========================================= */

    const inspirationSlider = document.getElementById('inspirationSlider');

    if (inspirationSlider) {

        inspirationSlider.addEventListener('keydown', event => {

            if (event.key === 'ArrowLeft') {

                document.getElementById('inspirationPrevious')?.click();

            } else if (event.key === 'ArrowRight') {

                document.getElementById('inspirationNext')?.click();

            }

        });

    }

});



/* Mobile portal navigation drawer */
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('.member-dashboard-sidebar');
    if (!sidebar) return;

    sidebar.id = sidebar.id || 'memberPortalSidebar';
    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'portal-sidebar-toggle';
    toggle.setAttribute('aria-controls', sidebar.id);
    toggle.setAttribute('aria-expanded', 'false');
    toggle.innerHTML = '<i class="fas fa-bars" aria-hidden="true"></i><span>Menu</span>';

    const backdrop = document.createElement('button');
    backdrop.type = 'button';
    backdrop.className = 'portal-sidebar-backdrop';
    backdrop.setAttribute('aria-label', 'Close portal menu');
    backdrop.tabIndex = -1;
    sidebar.parentNode.insertBefore(toggle, sidebar);
    document.body.appendChild(backdrop);

    const setOpen = (open) => {
        sidebar.classList.toggle('is-open', open);
        backdrop.classList.toggle('is-visible', open);
        toggle.setAttribute('aria-expanded', String(open));
        sidebar.setAttribute('aria-hidden', String(!open && window.matchMedia('(max-width: 767px)').matches));
        sidebar.inert = !open && window.matchMedia('(max-width: 767px)').matches;
        document.body.classList.toggle('portal-sidebar-open', open);
        toggle.innerHTML = open
            ? '<i class="fas fa-xmark" aria-hidden="true"></i><span>Close</span>'
            : '<i class="fas fa-bars" aria-hidden="true"></i><span>Menu</span>';
    };

    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    backdrop.addEventListener('click', () => setOpen(false));
    sidebar.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setOpen(false);
    });
    window.addEventListener('resize', () => {
        if (window.innerWidth > 767) {
            sidebar.removeAttribute('aria-hidden');
            sidebar.inert = false;
            setOpen(false);
        }
    });

    setOpen(false);
});
