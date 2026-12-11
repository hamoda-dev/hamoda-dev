// Project pages: screenshot sliders (projects list) and the column that stays in view (details page).
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.querySelectorAll('[data-slider]').forEach((slider) => {
    const track = slider.querySelector('.slider-track');
    const slides = [...track.children];
    const bars = [...slider.querySelectorAll('.slider-nav button')];
    let current = 0;

    // Offsets are measured on screen, so the same code works left-to-right and right-to-left.
    const offset = (slide) => slide.getBoundingClientRect().left - track.getBoundingClientRect().left - track.clientLeft;

    const goTo = (index) => {
        // scrollTo, not scrollBy: a relative scroll counts as a swipe and stops at the next slide.
        track.scrollTo({ left: track.scrollLeft + offset(slides[index]), behavior: reducedMotion ? 'auto' : 'smooth' });
    };

    track.addEventListener('scroll', () => {
        const nearest = slides.reduce((best, slide, i) => (Math.abs(offset(slide)) < Math.abs(offset(slides[best])) ? i : best), 0);
        if (nearest === current) return;
        bars[current].removeAttribute('aria-current');
        bars[nearest].setAttribute('aria-current', 'true');
        current = nearest;
    }, { passive: true });

    bars.forEach((bar, i) => bar.addEventListener('click', () => goTo(i)));
    track.addEventListener('click', () => goTo((current + 1) % slides.length));
});

// A column taller than the window sticks by its bottom edge, so all of it can be read before it stops moving.
const columns = document.querySelectorAll('.case-text, .case-shots');

if (columns.length) {
    const below = 96; // clears the sticky header
    const update = () => columns.forEach((column) => {
        column.style.setProperty('--stick', `${Math.min(below, window.innerHeight - column.offsetHeight - 32)}px`);
    });
    const observer = new ResizeObserver(update);
    columns.forEach((column) => observer.observe(column));
    window.addEventListener('resize', update);
}
