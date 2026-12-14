/**
 * Expand/collapse deskripsi jabatan pada kartu struktur organisasi.
 *
 * Teks lengkap selalu tersimpan di DOM. JavaScript hanya menambahkan kelas
 * `is-clamped` ketika deskripsi melebihi lima baris, sehingga tanpa JavaScript
 * seluruh deskripsi tetap terbaca dan tidak ada informasi yang hilang.
 */

import { prefersReducedMotion } from './modal-utils.js';

const CLAMPED_CLASS = 'is-clamped';
const LABEL_COLLAPSED = 'Baca selengkapnya';
const LABEL_EXPANDED = 'Tampilkan lebih sedikit';
const TRANSITION_FALLBACK = 420;

function isVisible(element) {
    return element.getClientRects().length > 0;
}

function setLabel(toggle, label) {
    const target = toggle.querySelector('[data-role-toggle-label]');

    if (target) {
        target.textContent = label;
    }
}

function setExpanded(item, expanded) {
    item.expanded = expanded;
    item.toggle.setAttribute('aria-expanded', String(expanded));
    setLabel(item.toggle, expanded ? LABEL_EXPANDED : LABEL_COLLAPSED);
}

/**
 * Ukur tinggi teks penuh dan tinggi saat dipotong, lalu kembalikan keadaan
 * awal agar tidak mengubah tampilan.
 */
function measureHeights(text) {
    const previousMaxHeight = text.style.maxHeight;
    const wasClamped = text.classList.contains(CLAMPED_CLASS);

    text.style.maxHeight = 'none';
    text.classList.remove(CLAMPED_CLASS);

    const full = text.getBoundingClientRect().height;

    text.classList.add(CLAMPED_CLASS);

    const clamped = text.getBoundingClientRect().height;

    text.classList.toggle(CLAMPED_CLASS, wasClamped);
    text.style.maxHeight = previousMaxHeight;

    return { full, clamped };
}

function clearAnimation(item) {
    item.animating = false;
    item.text.style.maxHeight = '';
    item.text.style.overflow = '';

    if (item.timer) {
        window.clearTimeout(item.timer);
        item.timer = 0;
    }
}

function measure(item) {
    const { text, toggle } = item;

    if (item.expanded || item.animating || !isVisible(text)) {
        return;
    }

    const { full, clamped } = measureHeights(text);
    const overflowing = full > clamped + 1;

    text.classList.toggle(CLAMPED_CLASS, overflowing);
    toggle.hidden = !overflowing;
    toggle.setAttribute('aria-expanded', 'false');
    setLabel(toggle, LABEL_COLLAPSED);
}

function expand(item) {
    if (item.expanded) {
        return;
    }

    const { text } = item;
    const startHeight = text.getBoundingClientRect().height;

    setExpanded(item, true);

    if (prefersReducedMotion()) {
        text.style.maxHeight = '';
        text.style.overflow = '';
        text.classList.remove(CLAMPED_CLASS);

        return;
    }

    item.animating = true;

    text.style.overflow = 'hidden';
    text.style.maxHeight = `${startHeight}px`;
    text.classList.remove(CLAMPED_CLASS);

    const endHeight = text.scrollHeight;

    void text.offsetHeight;

    window.requestAnimationFrame(() => {
        text.style.maxHeight = `${endHeight}px`;
    });

    item.timer = window.setTimeout(
        () => clearAnimation(item),
        TRANSITION_FALLBACK,
    );

    text.addEventListener(
        'transitionend',
        (event) => {
            if (event.propertyName === 'max-height') {
                clearAnimation(item);
            }
        },
        { once: true },
    );
}

function collapse(item) {
    if (!item.expanded) {
        return;
    }

    const { text } = item;
    const startHeight = text.getBoundingClientRect().height;
    const { clamped } = measureHeights(text);

    setExpanded(item, false);

    if (prefersReducedMotion()) {
        text.style.maxHeight = '';
        text.style.overflow = '';
        text.classList.add(CLAMPED_CLASS);
        measure(item);

        return;
    }

    item.animating = true;

    text.style.overflow = 'hidden';
    text.style.maxHeight = `${startHeight}px`;
    text.classList.remove(CLAMPED_CLASS);

    void text.offsetHeight;

    window.requestAnimationFrame(() => {
        text.style.maxHeight = `${clamped}px`;
    });

    const finish = () => {
        text.classList.add(CLAMPED_CLASS);
        clearAnimation(item);
        measure(item);
    };

    item.timer = window.setTimeout(finish, TRANSITION_FALLBACK);

    text.addEventListener(
        'transitionend',
        (event) => {
            if (event.propertyName === 'max-height') {
                finish();
            }
        },
        { once: true },
    );
}

export function initRoleDescriptions() {
    const descriptions = Array.from(
        document.querySelectorAll('[data-role-description]'),
    );

    if (descriptions.length === 0) {
        return;
    }

    const items = descriptions
        .map((text) => {
            const card = text.closest('.detail-role');
            const toggle = card?.querySelector('[data-role-toggle]');

            if (!toggle) {
                return null;
            }

            return {
                text,
                toggle,
                expanded: false,
                animating: false,
                timer: 0,
                lastWidth: -1,
            };
        })
        .filter(Boolean);

    if (items.length === 0) {
        return;
    }

    items.forEach((item) => {
        item.toggle.addEventListener('click', () => {
            if (item.expanded) {
                collapse(item);
            } else {
                expand(item);
            }
        });

        if (typeof ResizeObserver === 'undefined') {
            return;
        }

        // Ukur saat lebar berubah, termasuk saat overlay detail pertama kali
        // ditampilkan (lebar berubah dari 0 menjadi lebar sebenarnya).
        const observer = new ResizeObserver((entries) => {
            const width = entries[0].contentRect.width;

            if (Math.abs(width - item.lastWidth) < 0.5) {
                return;
            }

            item.lastWidth = width;

            if (item.expanded || item.animating) {
                return;
            }

            window.requestAnimationFrame(() => measure(item));
        });

        observer.observe(item.text);
    });

    if (document.fonts?.ready) {
        document.fonts.ready
            .then(() => {
                items.forEach((item) => measure(item));
            })
            .catch(() => {});
    }
}
