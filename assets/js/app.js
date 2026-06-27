/* =====================================================================
   Xclusive Couture - Storefront interactions & motion
   ===================================================================== */
(function () {
    'use strict';

    /* ---- Scroll reveal (IntersectionObserver) ---- */
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealEls = document.querySelectorAll('[data-reveal]');
    if (prefersReduced) {
        revealEls.forEach((el) => el.classList.add('in'));
    } else if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        revealEls.forEach((el) => io.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('in'));
    }

    /* ---- Sticky header shadow ---- */
    const header = document.getElementById('siteHeader');
    const backTop = document.getElementById('backToTop');
    const progress = document.getElementById('scrollProgress');
    const onScroll = () => {
        const y = window.scrollY;
        if (header) header.classList.toggle('scrolled', y > 20);
        if (backTop) backTop.classList.toggle('show', y > 600);
        if (progress) {
            const h = document.documentElement.scrollHeight - window.innerHeight;
            progress.style.width = (h > 0 ? (y / h) * 100 : 0) + '%';
        }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* ---- Magnetic custom cursor (desktop + motion-safe only) ---- */
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    if (finePointer && !prefersReduced) {
        const dot = document.createElement('div');
        const ring = document.createElement('div');
        dot.className = 'cursor-dot';
        ring.className = 'cursor-ring';
        document.body.append(dot, ring);
        document.body.classList.add('has-cursor');

        let mx = window.innerWidth / 2, my = window.innerHeight / 2;
        let rx = mx, ry = my;
        document.addEventListener('mousemove', (e) => {
            mx = e.clientX; my = e.clientY;
            dot.style.transform = `translate(${mx}px, ${my}px) translate(-50%, -50%)`;
        });
        const loop = () => {
            rx += (mx - rx) * 0.18;
            ry += (my - ry) * 0.18;
            ring.style.transform = `translate(${rx}px, ${ry}px) translate(-50%, -50%)`;
            requestAnimationFrame(loop);
        };
        requestAnimationFrame(loop);

        const hoverSel = 'a, button, .opt-chip, .pd-thumb, .product-card__media, .cat-card';
        document.querySelectorAll(hoverSel).forEach((el) => {
            el.addEventListener('mouseenter', () => ring.classList.add('is-hover'));
            el.addEventListener('mouseleave', () => ring.classList.remove('is-hover'));
        });
    }

    /* ---- Mobile nav ---- */
    const navToggle = document.getElementById('navToggle');
    const mainNav = document.getElementById('mainNav');
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', () => mainNav.classList.toggle('open'));
    }

    /* ---- Search bar ---- */
    const searchToggle = document.getElementById('searchToggle');
    const searchBar = document.getElementById('searchBar');
    if (searchToggle && searchBar) {
        searchToggle.addEventListener('click', () => {
            searchBar.classList.toggle('open');
            const input = searchBar.querySelector('input');
            if (searchBar.classList.contains('open') && input) setTimeout(() => input.focus(), 200);
        });
    }

    /* ---- Cart drawer ---- */
    const drawer = document.getElementById('cartDrawer');
    const overlay = document.getElementById('drawerOverlay');
    const openCart = () => { drawer && drawer.classList.add('open'); overlay && overlay.classList.add('open'); };
    const closeCart = () => { drawer && drawer.classList.remove('open'); overlay && overlay.classList.remove('open'); };
    document.getElementById('cartToggle')?.addEventListener('click', openCart);
    document.getElementById('cartClose')?.addEventListener('click', closeCart);
    overlay?.addEventListener('click', closeCart);
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeCart(); });

    /* ---- Toast auto-dismiss ---- */
    document.querySelectorAll('[data-toast]').forEach((t) => {
        setTimeout(() => { t.style.transition = 'opacity .5s, transform .5s'; t.style.opacity = '0'; t.style.transform = 'translate(-50%,-16px)'; }, 3200);
        setTimeout(() => t.remove(), 3800);
    });

    /* ---- Product detail: gallery + options ---- */
    const mainImg = document.getElementById('pdMainImg');
    document.querySelectorAll('.pd-thumb').forEach((thumb) => {
        thumb.addEventListener('click', () => {
            document.querySelectorAll('.pd-thumb').forEach((t) => t.classList.remove('active'));
            thumb.classList.add('active');
            const src = thumb.querySelector('img')?.getAttribute('src');
            if (mainImg && src) mainImg.setAttribute('src', src);
        });
    });

    document.querySelectorAll('[data-opt-group]').forEach((group) => {
        const hidden = group.parentElement.querySelector('input[type="hidden"]');
        group.querySelectorAll('.opt-chip').forEach((chip) => {
            // make keyboard-operable
            if (!chip.hasAttribute('tabindex')) chip.setAttribute('tabindex', '0');
            chip.setAttribute('role', 'button');
            const select = () => {
                group.querySelectorAll('.opt-chip').forEach((c) => {
                    c.classList.remove('selected');
                    c.setAttribute('aria-pressed', 'false');
                });
                chip.classList.add('selected');
                chip.setAttribute('aria-pressed', 'true');
                if (hidden) hidden.value = chip.dataset.value;
            };
            chip.addEventListener('click', select);
            chip.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); select(); }
            });
        });
    });

    /* ---- Quantity stepper ---- */
    document.querySelectorAll('.qty-stepper').forEach((stepper) => {
        const input = stepper.querySelector('input');
        stepper.querySelector('[data-step="down"]')?.addEventListener('click', () => {
            input.value = Math.max(1, parseInt(input.value || '1', 10) - 1);
        });
        stepper.querySelector('[data-step="up"]')?.addEventListener('click', () => {
            input.value = parseInt(input.value || '1', 10) + 1;
        });
    });
})();
