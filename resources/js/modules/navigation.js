/**
 * Navigasi slide presentasi.
 *
 * - Mendukung tombol, thumbnail, prev/next, dan keyboard.
 * - URL `?slide=n` adalah sumber kebenaran dan mendukung browser back.
 * - Slide nonaktif memakai atribut `hidden` sehingga tidak dapat difokuskan.
 * - Perubahan slide diumumkan melalui live region yang sopan.
 */

const TRANSITION_CLASSES = [
    'slide-enter-next',
    'slide-enter-prev',
    'slide-exit-next',
    'slide-exit-prev',
];

function pad(number) {
    return String(number).padStart(2, '0');
}

function isEditableTarget(target) {
    if (!(target instanceof Element)) {
        return false;
    }

    return Boolean(
        target.closest(
            'input, textarea, select, [contenteditable=""], [contenteditable="true"]',
        ),
    );
}

function isInsideHorizontalScroller(target) {
    let node = target instanceof Element ? target : null;

    while (node && node !== document.body) {
        if (node.scrollWidth > node.clientWidth + 1) {
            const { overflowX } = window.getComputedStyle(node);

            if (overflowX === 'auto' || overflowX === 'scroll') {
                return true;
            }
        }

        node = node.parentElement;
    }

    return false;
}

function hasOpenModal() {
    return Boolean(
        document.querySelector(
            '[role="dialog"][aria-modal="true"]:not([hidden]), [data-detail-overlay]:not([hidden])',
        ),
    );
}

function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function initPresentationNavigation() {
    const shell = document.querySelector('[data-presentation]');

    if (!shell) {
        return;
    }

    const panels = Array.from(shell.querySelectorAll('[data-slide-panel]'));

    if (panels.length === 0) {
        return;
    }

    const total = Number(shell.dataset.totalSlides) || panels.length;
    const appName = shell.dataset.appName || document.title;
    const liveRegion = document.querySelector('[data-live-region]');
    const counters = Array.from(document.querySelectorAll('[data-slide-counter]'));
    const progress = document.querySelector('[data-progress]');
    const progressBar = document.querySelector('[data-progress-bar]');
    const previousLink = document.querySelector('[data-slide-prev]');
    const nextLink = document.querySelector('[data-slide-next]');
    const thumbnails = Array.from(document.querySelectorAll('.thumbnail-item'));
    const sidebar = document.querySelector('[data-sidebar]');
    const mainContent = document.querySelector('#main-content');

    let current = Number(shell.dataset.currentSlide) || 1;

    const panelFor = (number) =>
        panels.find((panel) => Number(panel.dataset.slide) === number);

    const normalise = (value) => Math.min(total, Math.max(1, Number(value) || 1));

    function updateChrome(number) {
        const panel = panelFor(number);

        counters.forEach((counter) => {
            counter.textContent = `${pad(number)} / ${pad(total)}`;
        });

        if (progress) {
            progress.setAttribute('aria-valuenow', String(number));
            progress.setAttribute(
                'aria-valuetext',
                `Slide ${number} dari ${total}`,
            );
        }

        if (progressBar) {
            progressBar.style.width = `${(number / total) * 100}%`;
        }

        if (previousLink) {
            const previous = Math.max(1, number - 1);
            const disabled = number <= 1;

            previousLink.setAttribute(
                'href',
                `${window.location.pathname}?slide=${previous}`,
            );
            previousLink.dataset.slideTarget = String(previous);
            previousLink.setAttribute('aria-disabled', String(disabled));

            if (disabled) {
                previousLink.setAttribute('tabindex', '-1');
            } else {
                previousLink.removeAttribute('tabindex');
            }
        }

        if (nextLink) {
            const next = Math.min(total, number + 1);
            const disabled = number >= total;

            nextLink.setAttribute(
                'href',
                `${window.location.pathname}?slide=${next}`,
            );
            nextLink.dataset.slideTarget = String(next);
            nextLink.setAttribute('aria-disabled', String(disabled));

            if (disabled) {
                nextLink.setAttribute('tabindex', '-1');
            } else {
                nextLink.removeAttribute('tabindex');
            }
        }

        thumbnails.forEach((thumbnail) => {
            const value = Number(thumbnail.dataset.slideTarget);

            if (value === number) {
                thumbnail.setAttribute('aria-current', 'page');
            } else {
                thumbnail.removeAttribute('aria-current');
            }
        });

        document.title = panel
            ? `${pad(number)} — ${panel.dataset.slideLabel} · ${appName}`
            : appName;
    }

    function announce(number) {
        const panel = panelFor(number);

        if (!liveRegion || !panel) {
            return;
        }

        liveRegion.textContent = `Slide ${number} dari ${total}: ${panel.dataset.slideLabel}.`;
    }

    function scrollThumbnailIntoView(number) {
        const thumbnail = thumbnails.find(
            (item) => Number(item.dataset.slideTarget) === number,
        );

        if (!thumbnail || !sidebar) {
            return;
        }

        const sidebarStyle = window.getComputedStyle(sidebar);

        if (
            sidebar.offsetParent === null ||
            sidebarStyle.visibility === 'hidden'
        ) {
            return;
        }

        thumbnail.scrollIntoView({
            block: 'nearest',
            inline: 'nearest',
            behavior: prefersReducedMotion() ? 'auto' : 'smooth',
        });
    }

    function updateUrl(number, mode) {
        const url = new URL(window.location.href);
        url.searchParams.set('slide', String(number));
        url.searchParams.delete('detail');
        url.searchParams.delete('bulan');

        if (mode === 'replace') {
            window.history.replaceState({ slide: number }, '', url);
        } else if (mode === 'push') {
            window.history.pushState({ slide: number }, '', url);
        }
    }

    function show(number, options = {}) {
        const target = normalise(number);
        const { historyMode = 'push', scroll = true } = options;

        if (target === current) {
            if (historyMode === 'push') {
                updateUrl(target, 'replace');
            } else if (historyMode !== 'none') {
                updateUrl(target, historyMode);
            }

            return;
        }

        const nextPanel = panelFor(target);

        if (!nextPanel) {
            return;
        }

        const direction = target > current ? 'next' : 'prev';
        const oldPanel = panelFor(current);

        if (oldPanel) {
            oldPanel.hidden = true;
            oldPanel.classList.remove(...TRANSITION_CLASSES);
        }

        nextPanel.hidden = false;
        nextPanel.classList.remove(...TRANSITION_CLASSES);

        // Paksa reflow agar animasi masuk dapat diputar ulang.
        void nextPanel.offsetWidth;
        nextPanel.classList.add(`slide-enter-${direction}`);

        window.setTimeout(
            () => nextPanel.classList.remove(...TRANSITION_CLASSES),
            prefersReducedMotion() ? 0 : 340,
        );

        current = target;
        shell.dataset.currentSlide = String(current);

        updateChrome(current);
        announce(current);
        scrollThumbnailIntoView(current);

        if (historyMode !== 'none') {
            updateUrl(current, historyMode);
        }

        if (scroll) {
            window.scrollTo({ top: 0, left: 0, behavior: 'auto' });
        }
    }

    function step(delta) {
        show(current + delta);
    }

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-slide-target]');

        if (!trigger) {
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

        const target = Number(trigger.dataset.slideTarget);

        if (!Number.isInteger(target) || target < 1 || target > total) {
            return;
        }

        if (trigger.getAttribute('aria-disabled') === 'true') {
            event.preventDefault();
            return;
        }

        event.preventDefault();
        show(target);

        // Jangan biarkan fokus tertinggal pada tombol yang baru saja menjadi disabled.
        if (document.activeElement === previousLink && current === 1) {
            nextLink?.focus();
        } else if (document.activeElement === nextLink && current === total) {
            previousLink?.focus();
        }

        // Tautan di dalam slide ikut tersembunyi; pindahkan fokus ke landmark utama.
        if (trigger.closest('[data-slide-panel]') && mainContent) {
            mainContent.focus({ preventScroll: true });
        }

        const drawer = document.querySelector('[data-sidebar]');
        const shellElement = document.querySelector('[data-presentation]');

        if (
            drawer &&
            shellElement?.classList.contains('is-sidebar-open') &&
            drawer.contains(trigger)
        ) {
            document.querySelector('[data-sidebar-close]')?.click();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (
            event.defaultPrevented ||
            event.altKey ||
            event.ctrlKey ||
            event.metaKey ||
            isEditableTarget(event.target) ||
            hasOpenModal() ||
            isInsideHorizontalScroller(event.target)
        ) {
            return;
        }

        if (shell.classList.contains('is-sidebar-open')) {
            return;
        }

        switch (event.key) {
            case 'ArrowLeft':
                event.preventDefault();
                step(-1);
                break;
            case 'ArrowRight':
                event.preventDefault();
                step(1);
                break;
            case 'Home':
                event.preventDefault();
                show(1);
                break;
            case 'End':
                event.preventDefault();
                show(total);
                break;
            default:
                break;
        }
    });

    window.addEventListener('popstate', () => {
        const value = new URL(window.location.href).searchParams.get('slide');
        const target = value === null ? 1 : normalise(value);

        show(target, { historyMode: 'none' });
    });

    updateChrome(current);

    window.requestAnimationFrame(() => {
        scrollThumbnailIntoView(current);
    });
}
