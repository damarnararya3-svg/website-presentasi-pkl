/**
 * Entry point JavaScript presentasi.
 *
 * Modul navigasi, drawer sidebar, detail overlay, lightbox, dan fullscreen
 * aktif pada shell presentasi. Reveal/stagger tetap dipakai pada halaman
 * dokumentasi sistem visual.
 */
import { initDetailOverlays } from './modules/detail-overlay.js';
import { initFullscreen } from './modules/fullscreen.js';
import { initLightbox } from './modules/lightbox.js';
import { initPresentationNavigation } from './modules/navigation.js';
import { initReveal, initRevealReplay } from './modules/reveal.js';
import { initRoleDescriptions } from './modules/role-description.js';
import { initSidebarDrawer } from './modules/sidebar.js';

function start() {
    initPresentationNavigation();
    initSidebarDrawer();
    initFullscreen();
    initDetailOverlays();
    initLightbox();
    initRoleDescriptions();
    initReveal();
    initRevealReplay(document.querySelector('[data-reveal-replay]'));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start, { once: true });
} else {
    start();
}
