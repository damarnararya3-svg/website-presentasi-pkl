/**
 * Lightbox gambar bukti.
 *
 * Trigger memakai atribut `data-lightbox-trigger`; sumber gambar dapat berasal
 * dari atribut `data-lightbox-src` atau elemen <img> di dalam trigger. Selama
 * aset A09/A10 belum tersedia, tidak ada trigger yang dirender dan lightbox
 * tetap tersembunyi. Modul ini siap dipakai saat aset asli ditambahkan.
 */

import {
    prefersReducedMotion,
    syncBackgroundLock,
    trapFocus,
} from './modal-utils.js';

export function initLightbox() {
    const lightbox = document.querySelector('[data-lightbox]');

    if (!lightbox) {
        return;
    }

    const image = lightbox.querySelector('[data-lightbox-image]');
    const caption = lightbox.querySelector('[data-lightbox-caption]');
    const counter = lightbox.querySelector('[data-lightbox-counter]');
    const previous = lightbox.querySelector('[data-lightbox-prev]');
    const next = lightbox.querySelector('[data-lightbox-next]');
    const closeButton = lightbox.querySelector('[data-lightbox-close]');

    let items = [];
    let index = 0;
    let lastFocus = null;
    let closeTimer = null;

    const itemFor = (trigger) => {
        const innerImage = trigger.querySelector('img');
        const src =
            trigger.dataset.lightboxSrc ||
            innerImage?.currentSrc ||
            innerImage?.src ||
            '';
        const alt =
            trigger.dataset.lightboxAlt || innerImage?.alt || '';
        const captionText =
            trigger.dataset.lightboxCaption ||
            innerImage?.alt ||
            '';

        return { src, alt, caption: captionText };
    };

    const groupFor = (trigger) =>
        trigger.dataset.lightboxGroup || 'default';

    const collect = (group) =>
        Array.from(document.querySelectorAll('[data-lightbox-trigger]')).filter(
            (trigger) =>
                groupFor(trigger) === group && itemFor(trigger).src !== '',
        );

    const render = () => {
        const triggerItem = items[index];

        if (!triggerItem) {
            return;
        }

        const item = itemFor(triggerItem);

        image.hidden = false;
        image.src = item.src;
        image.alt = item.alt;

        if (caption) {
            caption.textContent = item.caption;
        }

        if (counter) {
            counter.textContent =
                items.length > 1 ? `${index + 1} / ${items.length}` : '';
        }

        const multiple = items.length > 1;

        if (previous) {
            previous.hidden = !multiple;
        }

        if (next) {
            next.hidden = !multiple;
        }
    };

    function open(trigger) {
        const group = groupFor(trigger);
        const groupItems = collect(group);
        const itemIndex = groupItems.indexOf(trigger);

        if (itemIndex === -1) {
            return;
        }

        if (closeTimer) {
            window.clearTimeout(closeTimer);
            closeTimer = null;
        }

        items = groupItems;
        index = itemIndex;
        lastFocus = trigger;

        lightbox.hidden = false;
        lightbox.classList.remove('is-closing');
        render();

        void lightbox.offsetWidth;
        lightbox.classList.add('is-open');

        syncBackgroundLock();

        window.requestAnimationFrame(() => {
            closeButton?.focus({ preventScroll: true });
        });
    }

    function close() {
        if (lightbox.hidden || lightbox.classList.contains('is-closing')) {
            return;
        }

        lightbox.classList.remove('is-open');
        lightbox.classList.add('is-closing');

        const finalise = () => {
            lightbox.hidden = true;
            lightbox.classList.remove('is-closing');
            image.hidden = true;
            syncBackgroundLock();
            closeTimer = null;

            if (lastFocus && lastFocus.isConnected) {
                lastFocus.focus({ preventScroll: true });
            } else {
                document
                    .querySelector('#main-content')
                    ?.focus({ preventScroll: true });
            }

            lastFocus = null;
        };

        if (prefersReducedMotion()) {
            finalise();
        } else {
            closeTimer = window.setTimeout(finalise, 200);
        }
    }

    function step(delta) {
        if (items.length < 2) {
            return;
        }

        index = (index + delta + items.length) % items.length;
        render();
    }

    image?.addEventListener('error', () => {
        image.hidden = true;

        if (caption) {
            caption.textContent = 'Gambar tidak dapat dimuat.';
        }
    });

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        if (event.target.closest('[data-lightbox-close]')) {
            event.preventDefault();
            close();
            return;
        }

        if (event.target.closest('[data-lightbox-prev]')) {
            event.preventDefault();
            step(-1);
            return;
        }

        if (event.target.closest('[data-lightbox-next]')) {
            event.preventDefault();
            step(1);
            return;
        }

        const trigger = event.target.closest('[data-lightbox-trigger]');

        if (trigger) {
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

            event.preventDefault();
            open(trigger);
            return;
        }

        if (event.target === lightbox) {
            close();
        }
    });

    document.addEventListener(
        'keydown',
        (event) => {
            if (lightbox.hidden) {
                return;
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                event.stopPropagation();
                close();
                return;
            }

            if (event.key === 'Tab') {
                if (trapFocus(event, lightbox)) {
                    event.stopPropagation();
                }

                return;
            }

            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                event.stopPropagation();
                step(-1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                event.stopPropagation();
                step(1);
            }
        },
        true,
    );
}
