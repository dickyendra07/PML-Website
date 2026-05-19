function formatNumber(value) {
    return new Intl.NumberFormat('en-US').format(value);
}

function animateCountUp(element) {
    const target = Number(element.dataset.target || 0);
    const suffix = element.dataset.suffix || '';
    const duration = Number(element.dataset.duration || 1200);
    const startTime = performance.now();

    function update(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const easedProgress = 1 - Math.pow(1 - progress, 3);
        const currentValue = Math.floor(easedProgress * target);

        element.textContent = `${formatNumber(currentValue)}${suffix}`;

        if (progress < 1) {
            requestAnimationFrame(update);
        } else {
            element.textContent = `${formatNumber(target)}${suffix}`;
        }
    }

    requestAnimationFrame(update);
}

function initCountUp() {
    const counters = document.querySelectorAll('.js-count-up');
    if (!counters.length) return;

    const observer = new IntersectionObserver(
        (entries, observerInstance) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                const element = entry.target;
                if (element.dataset.animated === 'true') return;

                element.dataset.animated = 'true';
                animateCountUp(element);
                observerInstance.unobserve(element);
            });
        },
        { threshold: 0.35 }
    );

    counters.forEach((counter) => observer.observe(counter));
}

function initScrollReveal() {
    const sections = document.querySelectorAll('.reveal-section');
    if (!sections.length) return;

    const observer = new IntersectionObserver(
        (entries, observerInstance) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                entry.target.classList.add('is-visible');
                observerInstance.unobserve(entry.target);
            });
        },
        {
            threshold: 0.16,
            rootMargin: '0px 0px -80px 0px',
        }
    );

    sections.forEach((section) => observer.observe(section));
}

function initMobileMenu() {
    const menu = document.querySelector('.js-mobile-menu');
    const panel = document.querySelector('.js-mobile-menu-panel');
    const openButton = document.querySelector('.js-mobile-menu-open');
    const closeButton = document.querySelector('.js-mobile-menu-close');
    const overlay = document.querySelector('.js-mobile-menu-overlay');
    const navLinks = document.querySelectorAll('.mobile-nav-link');

    if (!menu || !panel || !openButton || !closeButton || !overlay) return;

    const openMenu = () => {
        menu.classList.remove('pointer-events-none', 'opacity-0');
        menu.classList.add('opacity-100');
        panel.classList.remove('translate-x-full');
        document.body.style.overflow = 'hidden';
    };

    const closeMenu = () => {
        menu.classList.add('pointer-events-none', 'opacity-0');
        menu.classList.remove('opacity-100');
        panel.classList.add('translate-x-full');
        document.body.style.overflow = '';
    };

    openButton.addEventListener('click', openMenu);
    closeButton.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);

    navLinks.forEach((link) => {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });
}

function initTestimonialSlider() {
    const track = document.querySelector('.js-testimonial-track');
    const slides = document.querySelectorAll('.testimonial-slide');
    const prevButtons = document.querySelectorAll('.js-testimonial-prev');
    const nextButtons = document.querySelectorAll('.js-testimonial-next');

    if (!track || !slides.length) return;

    let currentIndex = 0;

    const getVisibleCount = () => {
        if (window.innerWidth >= 1024) return 3;
        if (window.innerWidth >= 768) return 2;
        return 1;
    };

    const getMaxIndex = () => Math.max(slides.length - getVisibleCount(), 0);

    const updateSlider = () => {
        const slideWidth = slides[0].getBoundingClientRect().width;
        const gap = 24;
        const offset = currentIndex * (slideWidth + gap);
        track.style.transform = `translateX(-${offset}px)`;
    };

    const goPrev = () => {
        currentIndex = Math.max(currentIndex - 1, 0);
        updateSlider();
    };

    const goNext = () => {
        currentIndex = Math.min(currentIndex + 1, getMaxIndex());
        updateSlider();
    };

    prevButtons.forEach((button) => button.addEventListener('click', goPrev));
    nextButtons.forEach((button) => button.addEventListener('click', goNext));

    window.addEventListener('resize', () => {
        currentIndex = Math.min(currentIndex, getMaxIndex());
        updateSlider();
    });

    updateSlider();
}

document.addEventListener('DOMContentLoaded', () => {
    initCountUp();
    initScrollReveal();
    initMobileMenu();
    initTestimonialSlider();
    initHeroSlider();
});


function initHeroSlider() {
    const slider = document.querySelector('.js-hero-slider');
    if (!slider) return;

    const slides = Array.from(document.querySelectorAll('.hero-slide'));
    const dots = Array.from(document.querySelectorAll('.js-hero-dot'));
    const prevButton = document.querySelector('.js-hero-prev');
    const nextButton = document.querySelector('.js-hero-next');

    if (!slides.length) return;

    let currentIndex = 0;
    let timer = null;
    const interval = 6500;

    const setActiveSlide = (nextIndex) => {
        currentIndex = (nextIndex + slides.length) % slides.length;

        slides.forEach((slide, index) => {
            slide.classList.toggle('is-active', index === currentIndex);

            const image = slide.querySelector('.hero-kenburns');
            if (image && index === currentIndex) {
                image.style.animation = 'none';
                image.offsetHeight;
                image.style.animation = '';
            }
        });

        dots.forEach((dot, index) => {
            dot.dataset.active = index === currentIndex ? 'true' : 'false';
        });
    };

    const goNext = () => setActiveSlide(currentIndex + 1);
    const goPrev = () => setActiveSlide(currentIndex - 1);

    const startTimer = () => {
        stopTimer();
        timer = window.setInterval(goNext, interval);
    };

    const stopTimer = () => {
        if (timer) {
            window.clearInterval(timer);
            timer = null;
        }
    };

    nextButton?.addEventListener('click', () => {
        goNext();
        startTimer();
    });

    prevButton?.addEventListener('click', () => {
        goPrev();
        startTimer();
    });

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            setActiveSlide(index);
            startTimer();
        });
    });

    slider.addEventListener('mouseenter', stopTimer);
    slider.addEventListener('mouseleave', startTimer);

    setActiveSlide(0);
    startTimer();
}


document.addEventListener('DOMContentLoaded', () => {
    const modal = document.querySelector('.js-proposal-modal');
    if (!modal) return;

    const openButtons = document.querySelectorAll('[data-proposal-modal]');
    const closeButtons = modal.querySelectorAll('.js-proposal-close');
    const overlay = modal.querySelector('.js-proposal-overlay');

    const openModal = (event) => {
        if (event) event.preventDefault();

        modal.classList.remove('hidden');
        document.documentElement.classList.add('overflow-hidden');
        document.body.classList.add('overflow-hidden');

        const firstInput = modal.querySelector('input, select, textarea, button');
        if (firstInput) {
            setTimeout(() => firstInput.focus(), 80);
        }
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        document.documentElement.classList.remove('overflow-hidden');
        document.body.classList.remove('overflow-hidden');
    };

    openButtons.forEach((button) => {
        button.addEventListener('click', openModal);
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', closeModal);
    });

    if (overlay) {
        overlay.addEventListener('click', closeModal);
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const hero = document.querySelector('.js-service-hero-slider');
    if (!hero) return;

    const slides = Array.from(hero.querySelectorAll('.js-service-hero-slide'));
    const dots = Array.from(hero.querySelectorAll('.js-service-hero-dot'));

    if (slides.length <= 1) return;

    let current = 0;
    let timer = null;

    const showSlide = (index) => {
        current = index;

        slides.forEach((slide, slideIndex) => {
            const isActive = slideIndex === current;

            slide.classList.toggle('opacity-100', isActive);
            slide.classList.toggle('opacity-0', !isActive);

            slide.classList.remove('is-kenburns-in', 'is-kenburns-out');

            if (isActive) {
                // Force animation restart when the same class is reapplied
                void slide.offsetWidth;
                slide.classList.add(current % 2 === 0 ? 'is-kenburns-in' : 'is-kenburns-out');
            }
        });

        dots.forEach((dot, dotIndex) => {
            dot.classList.toggle('w-8', dotIndex === current);
            dot.classList.toggle('bg-pml-green', dotIndex === current);
            dot.classList.toggle('w-2.5', dotIndex !== current);
            dot.classList.toggle('bg-white/45', dotIndex !== current);
        });
    };

    const startSlider = () => {
        timer = setInterval(() => {
            showSlide((current + 1) % slides.length);
        }, 4800);
    };

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            clearInterval(timer);
            showSlide(Number(dot.dataset.slideIndex || 0));
            startSlider();
        });
    });

    startSlider();
});

document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('.js-count-up');

    if (!counters.length) return;

    const formatNumber = (value) => {
        return new Intl.NumberFormat('en-US').format(value);
    };

    const animateCounter = (counter) => {
        if (counter.dataset.animated === 'true') return;

        counter.dataset.animated = 'true';

        const target = Number(counter.dataset.count || 0);
        const suffix = counter.dataset.suffix || '';
        const duration = 1400;
        const startTime = performance.now();

        const update = (currentTime) => {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(target * eased);

            counter.textContent = `${formatNumber(current)}${suffix}`;

            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                counter.textContent = `${formatNumber(target)}${suffix}`;
            }
        };

        requestAnimationFrame(update);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.35,
    });

    counters.forEach((counter) => observer.observe(counter));
});

document.addEventListener('DOMContentLoaded', () => {
    const timelines = document.querySelectorAll('.js-about-timeline');

    timelines.forEach((timeline) => {
        const tabs = Array.from(timeline.querySelectorAll('.js-about-timeline-tab'));
        const panels = Array.from(timeline.querySelectorAll('.js-about-timeline-panel'));
        const years = Array.from(timeline.querySelectorAll('.js-about-timeline-year'));
        const prev = timeline.querySelector('.js-about-timeline-prev');
        const next = timeline.querySelector('.js-about-timeline-next');

        if (!tabs.length) return;

        let activeIndex = 0;

        const setActive = (index) => {
            activeIndex = Math.max(0, Math.min(index, tabs.length - 1));
            timeline.dataset.activeIndex = String(activeIndex);

            tabs.forEach((tab, tabIndex) => {
                const isActive = tabIndex === activeIndex;
                tab.classList.toggle('is-active', isActive);
                tab.classList.toggle('border-pml-green/25', isActive);
                tab.classList.toggle('bg-pml-green-soft', isActive);
            });

            panels.forEach((panel, panelIndex) => {
                panel.classList.toggle('hidden', panelIndex !== activeIndex);
                panel.classList.toggle('block', panelIndex === activeIndex);
            });

            years.forEach((year, yearIndex) => {
                year.classList.toggle('hidden', yearIndex !== activeIndex);
                year.classList.toggle('block', yearIndex === activeIndex);
            });
        };

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                setActive(Number(tab.dataset.timelineIndex || 0));
            });
        });

        prev?.addEventListener('click', () => {
            setActive(activeIndex <= 0 ? tabs.length - 1 : activeIndex - 1);
        });

        next?.addEventListener('click', () => {
            setActive(activeIndex >= tabs.length - 1 ? 0 : activeIndex + 1);
        });
    });
});
