/**
 * Detail overlay untuk empat CTA profil dan enam bulan timeline.
 *
 * - Membuka dialog, mengunci latar dengan `inert`, dan mengembalikan fokus.
 * - Esc, tombol tutup, klik backdrop, dan browser back menutup overlay.
 * - URL detail memakai `?slide=4&detail=slug` atau `?slide=5&bulan=slug`.
 * - Halaman detail mandiri menjadi fallback tanpa JavaScript.
 */

import {
    prefersReducedMotion,
    syncBackgroundLock,
    trapFocus,
} from './modal-utils.js';

const PROFILE_SLIDE = 4;
const MONTH_SLIDE = 5;

function isLightboxOpen() {
    return Boolean(document.querySelector('[data-lightbox]:not([hidden])'));
}

export function initDetailOverlays() {
    const overlays = Array.from(
        document.querySelectorAll('[data-detail-overlay]'),
    );

    if (overlays.length === 0) {
        return;
    }

    const liveRegion = document.querySelector('[data-live-region]');

    let openOverlay = null;
    let trigger = null;
    let pushedEntry = false;
    let closeTimer = null;

    const findOverlay = (type, id) =>
        overlays.find(
            (overlay) =>
                overlay.dataset.detailType === type &&
                overlay.dataset.detailId === id,
        ) ?? null;

    const findTrigger = (type, id) =>
        Array.from(document.querySelectorAll('[data-detail-open]')).find(
            (element) =>
                element.dataset.detailType === type &&
                element.dataset.detailId === id,
        ) ?? null;

    const announce = (message) => {
        if (liveRegion) {
            liveRegion.textContent = message;
        }
    };

    const urlFor = (type, id) => {
        const url = new URL(window.location.href);
        url.searchParams.set(
            'slide',
            String(type === 'profile' ? PROFILE_SLIDE : MONTH_SLIDE),
        );

        if (type === 'profile') {
            url.searchParams.set('detail', id);
            url.searchParams.delete('bulan');
        } else {
            url.searchParams.set('bulan', id);
            url.searchParams.delete('detail');
        }

        return url;
    };

    const slideUrl = () => {
        const url = new URL(window.location.href);
        url.searchParams.delete('detail');
        url.searchParams.delete('bulan');

        return url;
    };

    const markTrigger = (type, id, active) => {
        Array.from(document.querySelectorAll('[data-detail-open]')).forEach(
            (element) => {
                if (
                    element.dataset.detailType !== type ||
                    element.dataset.detailId !== id
                ) {
                    return;
                }

                if (active) {
                    element.setAttribute('aria-current', 'true');
                } else {
                    element.removeAttribute('aria-current');
                }
            },
        );
    };

    const focusInitial = (overlay) => {
        const target =
            overlay.querySelector('[data-detail-close]') ??
            overlay.querySelector('[data-detail-overlay]');

        target?.focus({ preventScroll: true });
    };

    function open(type, id, options = {}) {
        const overlay = findOverlay(type, id);

        if (!overlay) {
            return;
        }

        const {
            historyMode = 'push',
            source = null,
        } = options;
        const switching = Boolean(openOverlay);

        if (closeTimer) {
            window.clearTimeout(closeTimer);
            closeTimer = null;
        }

        overlays.forEach((item) => {
            if (item !== overlay) {
                item.hidden = true;
                item.classList.remove('is-open', 'is-closing');
            }
        });

        if (switching || source instanceof Element) {
            const candidate = source instanceof Element ? source : null;

            if (candidate && !candidate.closest('[data-detail-overlay]')) {
                trigger = candidate;
            }
        } else {
            trigger = findTrigger(type, id);
        }

        openOverlay = overlay;
        overlay.hidden = false;
        overlay.classList.remove('is-closing');

        syncBackgroundLock();
        markTrigger(type, id, true);

        // Paksa reflow agar animasi masuk diputar ulang.
        void overlay.offsetWidth;
        overlay.classList.add('is-open');

        window.requestAnimationFrame(() => {
            if (openOverlay === overlay) {
                focusInitial(overlay);
            }
        });

        announce(
            `Detail ${overlay.querySelector('.detail-overlay__title')?.textContent.trim() ?? ''} dibuka.`,
        );

        if (historyMode === 'push') {
            window.history.pushState(
                {
                    ...(window.history.state ?? {}),
                    presentationDetail: { type, id },
                },
                '',
                urlFor(type, id),
            );
            pushedEntry = true;
        } else if (historyMode === 'replace') {
            window.history.replaceState(
                {
                    ...(window.history.state ?? {}),
                    presentationDetail: { type, id },
                },
                '',
                urlFor(type, id),
            );
        }
    }

    function close(options = {}) {
        const {
            fromHistory = false,
            historyMode = 'back',
            restoreFocus = true,
        } = options;
        const overlay = openOverlay;

        if (!overlay) {
            return;
        }

        openOverlay = null;
        overlay.classList.remove('is-open');
        overlay.classList.add('is-closing');
        markTrigger(
            overlay.dataset.detailType,
            overlay.dataset.detailId,
            false,
        );
        announce('Detail ditutup.');

        const finalise = () => {
            overlay.hidden = true;
            overlay.classList.remove('is-closing');
            syncBackgroundLock();

            if (restoreFocus) {
                const target =
                    trigger && trigger.isConnected ? trigger : null;

                if (target) {
                    target.focus({ preventScroll: true });
                } else {
                    document
                        .querySelector('#main-content')
                        ?.focus({ preventScroll: true });
                }
            }

            trigger = null;
            closeTimer = null;
        };

        if (closeTimer) {
            window.clearTimeout(closeTimer);
        }

        if (prefersReducedMotion()) {
            finalise();
        } else {
            closeTimer = window.setTimeout(finalise, 220);
        }

        if (!fromHistory && historyMode === 'back') {
            if (pushedEntry) {
                pushedEntry = false;
                window.history.back();
            } else {
                window.history.replaceState(
                    { ...(window.history.state ?? {}) },
                    '',
                    slideUrl(),
                );
            }
        }
    }

    function syncFromUrl() {
        const params = new URL(window.location.href).searchParams;
        const detail = params.get('detail');
        const month = params.get('bulan');

        if (detail) {
            const overlay = findOverlay('profile', detail);

            if (overlay) {
                if (openOverlay !== overlay) {
                    open('profile', detail, {
                        historyMode: 'none',
                        source: findTrigger('profile', detail),
                    });
                }

                return;
            }
        }

        if (month) {
            const overlay = findOverlay('month', month);

            if (overlay) {
                if (openOverlay !== overlay) {
                    open('month', month, {
                        historyMode: 'none',
                        source: findTrigger('month', month),
                    });
                }

                return;
            }
        }

        if (openOverlay) {
            close({
                fromHistory: true,
                historyMode: 'none',
                restoreFocus: true,
            });
        }
    }

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        if (event.target.closest('[data-detail-close]')) {
            event.preventDefault();
            close();
            return;
        }

        const openTrigger = event.target.closest('[data-detail-open]');

        if (!openTrigger) {
            return;
        }

        if (
            event.defaultPrevented ||
            event.button !== 0 ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        const type = openTrigger.dataset.detailType;
        const id = openTrigger.dataset.detailId;

        if (!findOverlay(type, id)) {
            return;
        }

        event.preventDefault();

        if (openOverlay) {
            open(type, id, { historyMode: 'replace', source: trigger });
            return;
        }

        open(type, id, { historyMode: 'push', source: openTrigger });
    });

    document.addEventListener('click', (event) => {
        if (
            openOverlay &&
            event.target === openOverlay &&
            !isLightboxOpen()
        ) {
            close();
        }
    });

    document.addEventListener(
        'keydown',
        (event) => {
            if (isLightboxOpen()) {
                return;
            }

            if (openOverlay) {
                if (event.key === 'Escape') {
                    event.preventDefault();
                    event.stopPropagation();
                    close();
                    return;
                }

                if (event.key === 'Tab') {
                    if (trapFocus(event, openOverlay)) {
                        event.stopPropagation();
                    }

                    return;
                }
            }

            if (
                !(event.target instanceof Element) ||
                event.altKey ||
                event.ctrlKey ||
                event.metaKey
            ) {
                return;
            }

            const node = event.target.closest('[data-timeline-node]');

            if (!node) {
                return;
            }

            const nodes = Array.from(
                document.querySelectorAll('[data-timeline] [data-timeline-node]'),
            );
            const index = nodes.indexOf(node);

            if (index === -1) {
                return;
            }

            let nextIndex = null;

            if (event.key === 'ArrowRight') {
                nextIndex = Math.min(nodes.length - 1, index + 1);
            } else if (event.key === 'ArrowLeft') {
                nextIndex = Math.max(0, index - 1);
            } else if (event.key === 'Home') {
                nextIndex = 0;
            } else if (event.key === 'End') {
                nextIndex = nodes.length - 1;
            }

            if (nextIndex !== null) {
                event.preventDefault();
                event.stopPropagation();
                nodes[nextIndex].focus({ preventScroll: true });
                return;
            }

            if (event.key === ' ' || event.key === 'Spacebar') {
                event.preventDefault();
                event.stopPropagation();
                node.click();
            }
        },
        true,
    );

    window.addEventListener('popstate', syncFromUrl);

    syncFromUrl();
}
