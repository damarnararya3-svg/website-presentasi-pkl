/**
 * Reveal & stagger.
 *
 * Elemen dengan atribut `data-reveal` muncul saat memasuki viewport.
 * Stagger maksimal enam item (40ms per item) sesuai DESIGN_SYSTEM.md §13.5.
 * Reduced motion dan browser tanpa IntersectionObserver langsung menampilkan
 * seluruh konten tanpa translasi.
 */

const MAX_STAGGER = 6;
const STAGGER_STEP = 40;

function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function revealAll(root = document) {
    root.querySelectorAll('[data-reveal]').forEach((element) => {
        element.classList.add('is-revealed');
    });
}

export function initReveal(root = document) {
    const items = Array.from(root.querySelectorAll('[data-reveal]'));

    if (items.length === 0) {
        return;
    }

    if (prefersReducedMotion() || !('IntersectionObserver' in window)) {
        revealAll(root);
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            });
        },
        {
            rootMargin: '0px 0px -8% 0px',
            threshold: 0.15,
        },
    );

    items.forEach((element, index) => {
        const position = element.dataset.revealIndex;

        element.style.setProperty(
            '--reveal-index',
            position ?? String(index % MAX_STAGGER),
        );
        element.style.setProperty('--reveal-step', `${STAGGER_STEP}ms`);

        observer.observe(element);
    });
}

/**
 * Demo pemutaran ulang reveal untuk halaman dokumentasi.
 * Tidak dipakai pada presentasi final.
 */
export function initRevealReplay(button) {
    if (!button) {
        return;
    }

    button.addEventListener('click', () => {
        const selector = button.dataset.revealReplay;
        const root =
            (selector && document.querySelector(selector)) || document;
        const items = Array.from(root.querySelectorAll('[data-reveal]'));

        items.forEach((element) => {
            element.classList.remove('is-revealed');
        });

        // Paksa reflow agar transisi dapat dijalankan kembali.
        void button.offsetWidth;

        window.requestAnimationFrame(() => {
            items.forEach((element) => element.classList.add('is-revealed'));
        });
    });
}
