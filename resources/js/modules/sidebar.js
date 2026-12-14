/**
 * Sidebar thumbnail dan drawer mobile.
 *
 * Desktop: sidebar selalu terlihat dan tidak inert.
 * <1024px: drawer dengan backdrop, Esc, focus trap ringan, dan focus kembali
 * ke tombol pembuka saat ditutup.
 */

export function initSidebarDrawer() {
    const shell = document.querySelector('[data-presentation]');
    const sidebar = document.querySelector('[data-sidebar]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const main = document.querySelector('#main-content');
    const toolbar = document.querySelector('.presentation-toolbar');
    const toggles = Array.from(document.querySelectorAll('[data-sidebar-toggle]'));
    const closeButton = document.querySelector('[data-sidebar-close]');

    if (!shell || !sidebar || toggles.length === 0) {
        return;
    }

    const media = window.matchMedia('(max-width: 1023px)');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    let open = false;
    let lastFocus = null;

    function focusableItems() {
        return Array.from(
            sidebar.querySelectorAll(
                'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])',
            ),
        ).filter((element) => element.getClientRects().length > 0);
    }

    function revealActiveThumbnail() {
        const active = sidebar.querySelector('[aria-current="page"]');

        if (!active) {
            return;
        }

        active.scrollIntoView({
            block: 'nearest',
            inline: 'nearest',
            behavior: reducedMotion.matches ? 'auto' : 'smooth',
        });
    }

    function sync() {
        const isMobile = media.matches;

        if (!isMobile) {
            open = false;
        }

        shell.classList.toggle('is-sidebar-open', open);
        document.body.classList.toggle('is-scroll-locked', open);
        sidebar.inert = isMobile && !open;

        if (main) {
            main.inert = open;
        }

        if (toolbar) {
            toolbar.inert = open;
        }

        if (backdrop) {
            backdrop.hidden = !open;
        }

        toggles.forEach((toggle) => {
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute(
                'aria-label',
                open ? 'Tutup daftar slide' : 'Buka daftar slide',
            );
        });
    }

    function openDrawer(trigger = document.activeElement) {
        if (!media.matches || open) {
            return;
        }

        lastFocus = trigger;
        open = true;
        sync();

        window.requestAnimationFrame(() => {
            revealActiveThumbnail();
            closeButton?.focus({ preventScroll: true });
        });
    }

    function closeDrawer({ restoreFocus = true } = {}) {
        if (!open) {
            return;
        }

        open = false;
        sync();

        if (restoreFocus) {
            lastFocus?.focus?.();
        }
    }

    toggles.forEach((toggle) => {
        toggle.addEventListener('click', () => {
            if (open) {
                closeDrawer();
            } else {
                openDrawer(toggle);
            }
        });
    });

    closeButton?.addEventListener('click', () => closeDrawer());
    backdrop?.addEventListener('click', () => closeDrawer());

    // Navigasi slide dari dalam drawer ditutup oleh modul navigasi agar fokus
    // kembali ke tombol pembuka, bukan tertinggal pada thumbnail yang tersembunyi.

    document.addEventListener('keydown', (event) => {
        if (!open) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            closeDrawer();
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const focusable = focusableItems();

        if (focusable.length === 0) {
            event.preventDefault();
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });

    media.addEventListener('change', () => {
        const wasOpen = open;

        if (!media.matches) {
            open = false;
        }

        sync();

        if (wasOpen && !media.matches) {
            lastFocus?.focus?.();
        }
    });

    sync();
}
