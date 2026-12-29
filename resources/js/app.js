import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// Public mobile navigation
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

document.addEventListener('click', (event) => {
    if (!navLinks?.classList.contains('open')) return;
    if (navLinks.contains(event.target) || menuButton?.contains(event.target)) return;
    setNavigationOpen(false);
});

window.matchMedia('(min-width: 701px)').addEventListener('change', (event) => {
    if (event.matches) {
        setNavigationOpen(false);
    }
});

// Public navigation scroll-spy
if (navLinks && 'IntersectionObserver' in window) {
    const sectionLinks = [...navLinks.querySelectorAll('a[href*="#"]')]
        .map((link) => {
            const hash = link.getAttribute('href')?.split('#')[1];
            const section = hash ? document.getElementById(hash) : null;
            return section ? { link, section } : null;
        })
        .filter(Boolean);

    if (sectionLinks.length) {
        const setActiveLink = (activeSectionId) => {
            sectionLinks.forEach(({ link, section }) => {
                const active = section.id === activeSectionId;
                link.classList.toggle('is-active', active);
                if (active) {
                    link.setAttribute('aria-current', 'location');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
        };

        const observer = new IntersectionObserver(
            (entries) => {
                const visible = entries
                    .filter((entry) => entry.isIntersecting)
                    .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
                if (visible) {
                    setActiveLink(visible.target.id);
                }
            },
            { rootMargin: '-25% 0px -55% 0px', threshold: [0.1, 0.35, 0.6] }
        );

        sectionLinks.forEach(({ section }) => observer.observe(section));
    }
}

// Admin mobile sidebar drawer
const adminMenuButton = document.querySelector('.admin-menu-toggle');
const adminSidebar = document.querySelector('.admin-sidebar');
const adminCloseButton = document.querySelector('.admin-sidebar-close');
const adminBackdrop = document.querySelector('.admin-sidebar-backdrop');

const setAdminSidebarOpen = (isOpen, restoreFocus = false) => {
    adminSidebar?.classList.toggle('open', isOpen);
    adminBackdrop?.classList.toggle('open', isOpen);
    document.body.classList.toggle('sidebar-open', isOpen);
    adminMenuButton?.setAttribute('aria-expanded', String(isOpen));

    if (isOpen) {
        adminCloseButton?.focus();
    } else if (restoreFocus) {
        adminMenuButton?.focus();
    }
};

adminMenuButton?.addEventListener('click', () => {
    const isOpen = !adminSidebar?.classList.contains('open');
    setAdminSidebarOpen(isOpen);
});

adminCloseButton?.addEventListener('click', () => setAdminSidebarOpen(false, true));
adminBackdrop?.addEventListener('click', () => setAdminSidebarOpen(false, true));

window.matchMedia('(min-width: 901px)').addEventListener('change', (event) => {
    if (event.matches) {
        setAdminSidebarOpen(false);
    }
});

// Close drawers on Escape
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    if (navLinks?.classList.contains('open')) {
        setNavigationOpen(false);
        menuButton?.focus();
    }
    if (adminSidebar?.classList.contains('open')) {
        setAdminSidebarOpen(false, true);
    }
});

// Graceful broken-image fallback for profile avatar, project covers, and upload thumbnails
document.querySelectorAll('.avatar-image, .project-cover img, .upload-thumb').forEach((img) => {
    const markBroken = () => {
        img.classList.add('is-broken');
        img.parentElement?.classList.add('is-broken');
    };
    const clearBroken = () => {
        img.classList.remove('is-broken');
        img.parentElement?.classList.remove('is-broken');
    };
    img.addEventListener('error', markBroken);
    img.addEventListener('load', clearBroken);
    if (img.loading !== 'lazy' && img.complete && img.naturalWidth === 0) {
        markBroken();
    }
});

const contactForm = document.querySelector('.contact-form');
contactForm?.querySelector('[name="website"]')?.setAttribute('tabindex', '-1');

// Interactive Black & Purple Shadow Dragon mascot
const dragonPerch = document.querySelector('.dragon-perch');
const dragonButton = dragonPerch?.querySelector('.dragon-companion');
const dragonBubbleText = dragonPerch?.querySelector('.dragon-bubble-text');

if (dragonPerch && dragonButton && dragonBubbleText) {
    const messages = [
        'Ready to build something epic?',
        'Shadow Dragon guards Teknobara!',
        'Explore the projects below ↓',
        'Need a digital product? Say hi!',
    ];
    let msgIndex = 0;
    let roarTimer = null;
    let bubbleTimer = null;

    dragonButton.addEventListener('click', () => {
        msgIndex = (msgIndex + 1) % messages.length;
        dragonBubbleText.textContent = messages[msgIndex];

        dragonButton.classList.remove('is-roaring');
        void dragonButton.offsetWidth;
        dragonButton.classList.add('is-roaring');
        dragonPerch.classList.add('is-bubble-open');

        clearTimeout(roarTimer);
        clearTimeout(bubbleTimer);
        roarTimer = window.setTimeout(() => dragonButton.classList.remove('is-roaring'), 950);
        bubbleTimer = window.setTimeout(() => dragonPerch.classList.remove('is-bubble-open'), 3200);
    });
}
