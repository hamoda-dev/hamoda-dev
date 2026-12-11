// Motion layer: scroll reveals, project mockups "loading", the experience line drawing,
// toolkit chips popping in, and pointer parallax on the hero photo.
// Every effect ends at the design's resting state. Nothing runs when the user prefers reduced motion.

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const rtl = document.documentElement.dir === 'rtl';

if (!reducedMotion) {
    revealOnScroll();
    drawTimeline();
    heroParallax();
}

function revealOnScroll() {
    if (!('IntersectionObserver' in window)) return;

    // Toolkit chips pop in one by one: give each its index within its list.
    document.querySelectorAll('.tk ul').forEach((list) => {
        [...list.children].forEach((chip, i) => chip.style.setProperty('--i', i));
    });

    const targets = [
        ...document.querySelectorAll('.section-head, .ctpanel'),
        ...document.querySelectorAll('.bentogrid > *, .tl > li'),
        ...document.querySelectorAll('.work-row, .shot'),
    ];

    // What arrives also starts its own inner animation.
    const arrive = (el) => {
        if (el.classList.contains('proj')) el.classList.add('mock-live');
        if (el.classList.contains('tk')) el.classList.add('chips-live');
    };

    const observer = new IntersectionObserver((entries) => {
        // Elements arriving together are staggered in reading order (right-to-left on the Arabic page).
        const arriving = entries
            .filter((entry) => entry.isIntersecting)
            .sort((a, b) => {
                const ra = a.boundingClientRect, rb = b.boundingClientRect;
                return (ra.top - rb.top) || (rtl ? rb.right - ra.right : ra.left - rb.left);
            });

        arriving.forEach((entry, k) => {
            const el = entry.target;
            const delay = Math.min(k, 4) * 0.09;
            el.style.setProperty('--d', `${delay}s`);
            el.classList.add('is-in');
            arrive(el);
            observer.unobserve(el);
            // Hand the element back to its own styles (hover transitions etc.) once the entrance is done.
            setTimeout(() => el.classList.remove('reveal', 'is-in'), (delay + 1) * 1000);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

    targets.forEach((el) => {
        const r = el.getBoundingClientRect();
        if (r.top < window.innerHeight && r.bottom > 0) {
            // Already on screen at load: never hide it, just start its inner animation.
            arrive(el);
            return;
        }
        el.classList.add('reveal');
        observer.observe(el);
    });
}

function drawTimeline() {
    const line = document.querySelector('.tl');
    if (!line) return;

    let drawn = 0;
    let queued = false;

    const update = () => {
        queued = false;
        const r = line.getBoundingClientRect();
        const progress = Math.min(1, Math.max(0, (window.innerHeight * 0.75 - r.top) / r.height));
        if (progress > drawn) {
            drawn = progress; // only ever grows: once drawn, it stays drawn
            line.style.setProperty('--tl', drawn.toFixed(4));
        }
        if (drawn >= 1) {
            window.removeEventListener('scroll', onScroll);
            window.removeEventListener('resize', onScroll);
        }
    };
    const onScroll = () => {
        if (!queued) {
            queued = true;
            requestAnimationFrame(update);
        }
    };

    line.style.setProperty('--tl', '0');
    update();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
}

function heroParallax() {
    const hero = document.querySelector('.hero');
    const frame = document.querySelector('.pf');
    if (!hero || !frame || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    let targetX = 0, targetY = 0, x = 0, y = 0, frameId = 0;
    const clamp = (v) => Math.max(-1, Math.min(1, v));

    const step = () => {
        x += (targetX - x) * 0.08;
        y += (targetY - y) * 0.08;
        const settled = Math.abs(targetX - x) < 0.001 && Math.abs(targetY - y) < 0.001;
        if (settled) { x = targetX; y = targetY; }
        frame.style.setProperty('--mx', x.toFixed(3));
        frame.style.setProperty('--my', y.toFixed(3));
        frameId = settled ? 0 : requestAnimationFrame(step);
    };
    const start = () => { if (!frameId) frameId = requestAnimationFrame(step); };

    hero.addEventListener('pointermove', (event) => {
        const r = frame.getBoundingClientRect();
        targetX = clamp((event.clientX - (r.left + r.width / 2)) / r.width);
        targetY = clamp((event.clientY - (r.top + r.height / 2)) / r.height);
        start();
    });
    hero.addEventListener('pointerleave', () => {
        targetX = 0;
        targetY = 0;
        start();
    });
}
