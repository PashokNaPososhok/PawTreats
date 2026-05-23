document.addEventListener('change', function (event) {
    if (event.target.matches('[data-auto-submit]')) {
        const form = event.target.closest('form');
        if (form) {
            form.submit();
        }
    }
});

document.addEventListener('click', function (event) {
    const button = event.target.closest('.mobile-menu-toggle');
    const header = document.querySelector('.site-header');

    if (button && header) {
        const isOpen = header.classList.toggle('menu-open');
        button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        return;
    }

    if (header && header.classList.contains('menu-open')) {
        const clickedInsideHeader = event.target.closest('.site-header');
        if (!clickedInsideHeader) {
            header.classList.remove('menu-open');
            const toggle = header.querySelector('.mobile-menu-toggle');
            if (toggle) {
                toggle.setAttribute('aria-expanded', 'false');
            }
        }
    }
});
