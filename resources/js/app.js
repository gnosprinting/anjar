import 'bootstrap/dist/js/bootstrap.bundle.min.js';

const menuButton = document.querySelector('.nav-toggle');
const navLinks = document.querySelector('.nav-links');

const setNavigationOpen = (isOpen) => {
    menuButton?.setAttribute('aria-expanded', String(isOpen));
    navLinks?.classList.toggle('open', isOpen);
};

menuButton?.addEventListener('click', () => {
    const isOpen = menuButton.getAttribute('aria-expanded') !== 'true';
    setNavigationOpen(isOpen);
});

navLinks?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setNavigationOpen(false));
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setNavigationOpen(false);
    }
});

window.matchMedia('(min-width: 701px)').addEventListener('change', (event) => {
    if (event.matches) {
        setNavigationOpen(false);
    }
});

const adminMenuButton = document.querySelector('.admin-menu-toggle');
const adminSidebar = document.querySelector('.admin-sidebar');
adminMenuButton?.addEventListener('click', () => adminSidebar?.classList.toggle('open'));

const contactForm = document.querySelector('.contact-form');
contactForm?.querySelector('[name="website"]')?.setAttribute('tabindex', '-1');
