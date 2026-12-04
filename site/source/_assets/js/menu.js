// Mobile/tablet menu: the menu button opens the section links as a panel under the header.
const nav = document.querySelector('.nav');
const button = nav?.querySelector('.menu-toggle');

if (nav && button) {
    const isOpen = () => button.getAttribute('aria-expanded') === 'true';

    const setOpen = (open) => {
        button.setAttribute('aria-expanded', String(open));
        button.setAttribute('aria-label', open ? button.dataset.labelClose : button.dataset.labelOpen);
        nav.toggleAttribute('data-menu-open', open);
    };

    button.addEventListener('click', () => setOpen(!isOpen()));

    // Close after choosing a section, when tapping outside the header, or with Escape.
    nav.querySelector('#site-menu')?.addEventListener('click', (event) => {
        if (event.target.closest('a')) setOpen(false);
    });

    document.addEventListener('click', (event) => {
        if (isOpen() && !nav.contains(event.target)) setOpen(false);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            setOpen(false);
            button.focus();
        }
    });

    // The panel only exists at 900px and below; reset it when the layout switches to desktop.
    window.matchMedia('(min-width: 901px)').addEventListener('change', (event) => {
        if (event.matches) setOpen(false);
    });
}
