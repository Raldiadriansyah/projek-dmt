document.addEventListener('DOMContentLoaded', () => {
    initHeroAnimation();
    initMobileNavigation();
    initScrollSpy();
    initScrollReveal();
    initStatCounters();
    initSliders();
    initCopyButtons();
    initRouteTabs();
});

/* ─────────────────────────────────────────────────────────────
   HERO TEXT STAGGER
   ─────────────────────────────────────────────────────────── */
function initHeroAnimation() {
    const els = document.querySelectorAll('.hero-anim');
    els.forEach((el, i) => {
        const delay = 80 + i * 95;
        setTimeout(() => el.classList.add('in'), delay);
    });
}

/* ─────────────────────────────────────────────────────────────
   SCROLL REVEAL (IntersectionObserver)
   ─────────────────────────────────────────────────────────── */
function initScrollReveal() {
    const revealEls = document.querySelectorAll('.reveal');
    if (!revealEls.length) return;

    if (!('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('visible'));
        return;
    }

    const obs = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    obs.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
    );

    revealEls.forEach((el) => obs.observe(el));
}

/* ─────────────────────────────────────────────────────────────
   ANIMATED STAT COUNTERS
   ─────────────────────────────────────────────────────────── */
function initStatCounters() {
    const counters = document.querySelectorAll('[data-count-to]');
    if (!counters.length) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || !('IntersectionObserver' in window)) {
        counters.forEach((el) => {
            const target = el.getAttribute('data-count-to') || '0';
            const suffix = el.getAttribute('data-count-suffix') || '';
            el.textContent = target + suffix;
        });
        return;
    }

    const obs = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.getAttribute('data-count-to'), 10);
                const suffix = el.getAttribute('data-count-suffix') || '';
                const duration = 850;
                const start = performance.now();

                const tick = (now) => {
                    const elapsed = now - start;
                    const progress = Math.min(elapsed / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const current = Math.round(eased * target);
                    el.textContent = current + suffix;

                    if (progress < 1) {
                        requestAnimationFrame(tick);
                    } else {
                        el.textContent = target + suffix;
                        el.classList.add('bump');
                        setTimeout(() => el.classList.remove('bump'), 180);
                    }
                };

                requestAnimationFrame(tick);
                obs.unobserve(el);
            });
        },
        { threshold: 0.4 }
    );

    counters.forEach((el) => obs.observe(el));
}

/* ─────────────────────────────────────────────────────────────
   MOBILE NAV TOGGLE
   ─────────────────────────────────────────────────────────── */
function initMobileNavigation() {
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('mobile-menu-icon-open');
    const iconClose = document.getElementById('mobile-menu-icon-close');

    if (!toggleBtn || !mobileMenu) return;

    const setMenuState = (open) => {
        toggleBtn.setAttribute('aria-expanded', String(open));
        mobileMenu.classList.toggle('hidden', !open);
        iconOpen?.classList.toggle('hidden', open);
        iconClose?.classList.toggle('hidden', !open);
    };

    toggleBtn.addEventListener('click', () => {
        const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';
        setMenuState(!isExpanded);
    });

    mobileMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenuState(false));
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && toggleBtn.getAttribute('aria-expanded') === 'true') {
            setMenuState(false);
        }
    });
}

/* ─────────────────────────────────────────────────────────────
   SCROLL SPY
   ─────────────────────────────────────────────────────────── */
function initScrollSpy() {
    const sections = ['beranda', 'rute', 'armada', 'tentang-kami', 'kontak']
        .map((id) => document.getElementById(id))
        .filter(Boolean);

    const navLinks = document.querySelectorAll('[data-nav-link]');
    if (!sections.length || !navLinks.length) return;

    const setActiveLink = (activeId) => {
        navLinks.forEach((link) => {
            const targetId = link.getAttribute('data-nav-link');
            const isActive = targetId === activeId;
            link.classList.toggle('text-[#0e4da4]', isActive);
            link.classList.toggle('bg-blue-50', isActive);
            link.classList.toggle('font-semibold', isActive);
            link.classList.toggle('text-slate-600', !isActive);
            link.classList.toggle('font-medium', !isActive);
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) setActiveLink(entry.target.id);
            });
        },
        { rootMargin: '-25% 0px -60% 0px', threshold: 0.05 }
    );

    sections.forEach((section) => observer.observe(section));
}

/* ─────────────────────────────────────────────────────────────
   ROUTE CORRIDOR FILTER TABS (quick jump / highlight)
   ─────────────────────────────────────────────────────────── */
function initRouteTabs() {
    const buttons = document.querySelectorAll('[data-route-filter]');
    const panels = document.querySelectorAll('[data-route-panel]');
    if (!buttons.length || !panels.length) return;

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-route-filter');

            buttons.forEach((b) => {
                const active = b === btn;
                b.setAttribute('aria-pressed', String(active));
                b.classList.toggle('bg-[#071e4f]', active);
                b.classList.toggle('text-white', active);
                b.classList.toggle('shadow-sm', active);
                b.classList.toggle('bg-white', !active);
                b.classList.toggle('text-slate-600', !active);
                b.classList.toggle('hover:text-[#071e4f]', !active);
            });

            panels.forEach((panel) => {
                const corridor = panel.getAttribute('data-route-panel');
                const show = target === 'all' || corridor === target;
                panel.classList.toggle('hidden', !show);
            });
        });
    });
}

/* ─────────────────────────────────────────────────────────────
   SLIDERS (touch + prev/next + mouse drag)
   ─────────────────────────────────────────────────────────── */
function initSliders() {
    document.querySelectorAll('[data-slider-wrapper]').forEach((wrapper) => {
        const track = wrapper.querySelector('[data-slider-track]');
        const prevBtn = wrapper.querySelector('[data-slider-prev]');
        const nextBtn = wrapper.querySelector('[data-slider-next]');

        if (!track) return;

        const getStep = () => {
            const firstCard = track.firstElementChild;
            return firstCard ? firstCard.getBoundingClientRect().width + 16 : 280;
        };

        prevBtn?.addEventListener('click', () => {
            track.scrollBy({ left: -getStep(), behavior: 'smooth' });
        });

        nextBtn?.addEventListener('click', () => {
            track.scrollBy({ left: getStep(), behavior: 'smooth' });
        });

        let isDown = false;
        let startX = 0;
        let scrollLeft = 0;

        track.addEventListener('mousedown', (e) => {
            if (e.target.closest('a, button')) return;
            isDown = true;
            startX = e.pageX - track.offsetLeft;
            scrollLeft = track.scrollLeft;
        });

        track.addEventListener('mouseleave', () => { isDown = false; });
        track.addEventListener('mouseup', () => { isDown = false; });

        track.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - track.offsetLeft;
            track.scrollLeft = scrollLeft - (x - startX) * 1.3;
        });
    });
}

/* ─────────────────────────────────────────────────────────────
   COPY PHONE BUTTONS WITH VISUAL FEEDBACK
   ─────────────────────────────────────────────────────────── */
function initCopyButtons() {
    document.querySelectorAll('[data-copy-phone]').forEach((button) => {
        button.addEventListener('click', async () => {
            const phone = button.getAttribute('data-copy-phone');
            if (!phone) return;
            try {
                await navigator.clipboard.writeText(phone);
                const orig = button.getAttribute('data-original-label') || button.textContent.trim();
                button.setAttribute('data-original-label', orig);
                button.textContent = 'Tersalin!';
                button.classList.add('bg-emerald-50', 'border-emerald-300', 'text-emerald-700');
                button.classList.remove('bg-blue-50', 'border-blue-200', 'text-[#0e4da4]');
                setTimeout(() => {
                    button.textContent = orig;
                    button.classList.remove('bg-emerald-50', 'border-emerald-300', 'text-emerald-700');
                    button.classList.add('bg-blue-50', 'border-blue-200', 'text-[#0e4da4]');
                }, 1800);
            } catch {
                /* clipboard permission unavailable */
            }
        });
    });
}
