/**
 * Utilitas bersama untuk dialog: fokus, focus trap, dan scroll lock.
 */

const FOCUSABLE_SELECTOR = [
    'a[href]',
    'area[href]',
    'button:not([disabled])',
    'input:not([disabled]):not([type="hidden"])',
    'select:not([disabled])',
    'textarea:not([disabled])',
    'iframe',
    '[contenteditable="true"]',
    '[tabindex]:not([tabindex="-1"])',
].join(',');

export function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function getFocusable(container) {
    return Array.from(container.querySelectorAll(FOCUSABLE_SELECTOR)).filter(
        (element) =>
            !element.hasAttribute('hidden') &&
            element.getAttribute('aria-hidden') !== 'true' &&
            element.getClientRects().length > 0,
    );
}

/**
 * Jaga fokus Tab tetap di dalam dialog.
 *
 * @returns {boolean} true bila fokus sudah dipindahkan.
 */
export function trapFocus(event, container) {
    if (event.key !== 'Tab') {
        return false;
    }

    const focusable = getFocusable(container);

    if (focusable.length === 0) {
        event.preventDefault();
        container.focus({ preventScroll: true });
        return true;
    }

    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    const active = document.activeElement;
    const outside = !container.contains(active);

    if (event.shiftKey && (active === first || outside)) {
        event.preventDefault();
        last.focus({ preventScroll: true });
        return true;
    }

    if (!event.shiftKey && (active === last || outside)) {
        event.preventDefault();
        first.focus({ preventScroll: true });
        return true;
    }

    return false;
}

export function syncScrollLock() {
    const openDialog = document.querySelector(
        '[data-detail-overlay]:not([hidden]), [data-lightbox]:not([hidden])',
    );

    document.body.classList.toggle('is-scroll-locked', Boolean(openDialog));
}

/**
 * Sinkronkan `inert` pada latar sesuai dialog yang sedang terbuka.
 *
 * - Lightbox berada di luar shell presentasi, sehingga seluruh shell dibuat
 *   inert. Pada halaman detail mandiri, pembungkus halaman yang dibuat inert.
 * - Detail overlay berada di dalam shell; hanya stage, sidebar, dan toolbar
 *   yang dibuat inert agar dialog tetap dapat difokuskan.
 * - Saat lightbox ditutup dari dalam detail overlay, kunci latar detail
 *   dipasang kembali.
 */
export function syncBackgroundLock() {
    const shell = document.querySelector('[data-presentation]');
    const page = document.querySelector('.detail-page');
    const regions = Array.from(
        document.querySelectorAll(
            '.presentation-stage, [data-sidebar], .presentation-toolbar',
        ),
    );

    shell?.removeAttribute('inert');
    page?.removeAttribute('inert');
    setInert(regions, false);

    const lightboxOpen = Boolean(
        document.querySelector('[data-lightbox]:not([hidden])'),
    );
    const detailOpen = Boolean(
        document.querySelector('[data-detail-overlay]:not([hidden])'),
    );

    if (lightboxOpen) {
        (shell ?? page)?.setAttribute('inert', '');
    } else if (detailOpen) {
        setInert(regions, true);
    }

    syncScrollLock();
}

export function setInert(elements, inert) {
    elements.filter(Boolean).forEach((element) => {
        if (inert) {
            element.setAttribute('inert', '');
        } else {
            element.removeAttribute('inert');
        }
    });
}
