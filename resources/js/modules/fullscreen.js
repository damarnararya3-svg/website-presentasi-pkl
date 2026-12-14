/**
 * Fullscreen API.
 *
 * Tombol disembunyikan bila API tidak didukung. Label dan ikon mengikuti
 * state layar penuh. Pintasan F tersedia dan didokumentasikan lewat
 * `aria-keyshortcuts` pada tombol.
 */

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

export function initFullscreen() {
    const button = document.querySelector('[data-fullscreen]');

    if (!button) {
        return;
    }

    if (!document.fullscreenEnabled) {
        button.hidden = true;
        return;
    }

    const maximizeIcon = button.querySelector('[data-fullscreen-icon="maximize"]');
    const minimizeIcon = button.querySelector('[data-fullscreen-icon="minimize"]');

    function update() {
        const active = Boolean(document.fullscreenElement);

        button.setAttribute('aria-pressed', String(active));
        button.setAttribute(
            'aria-label',
            active ? 'Keluar layar penuh' : 'Masuk layar penuh',
        );
        button.setAttribute(
            'title',
            active ? 'Keluar layar penuh (F)' : 'Masuk layar penuh (F)',
        );
        button.setAttribute('aria-keyshortcuts', 'F');

        maximizeIcon?.classList.toggle('hidden', active);
        minimizeIcon?.classList.toggle('hidden', !active);
    }

    function toggle() {
        if (document.fullscreenElement) {
            document.exitFullscreen?.().catch(() => {});
        } else {
            document.documentElement.requestFullscreen?.().catch(() => {});
        }
    }

    button.addEventListener('click', toggle);

    document.addEventListener('fullscreenchange', update);

    document.addEventListener('keydown', (event) => {
        if (
            event.defaultPrevented ||
            event.altKey ||
            event.ctrlKey ||
            event.metaKey ||
            isEditableTarget(event.target)
        ) {
            return;
        }

        if (event.key !== 'f' && event.key !== 'F') {
            return;
        }

        if (
            document
                .querySelector('[data-presentation]')
                ?.classList.contains('is-sidebar-open')
        ) {
            return;
        }

        if (
            document.querySelector(
                '[role="dialog"][aria-modal="true"]:not([hidden])',
            )
        ) {
            return;
        }

        event.preventDefault();
        toggle();
    });

    update();
}
