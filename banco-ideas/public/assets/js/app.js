/**
 * Banco de Ideas RD - Entry Point JS (ES6 Modular)
 */

import { initGeoSelects } from './modules/geo.js';
import { initAuthOtp } from './modules/auth.js';
import { initNavMenus } from './modules/nav-menus.js';
import { initCatalogFilters } from './modules/catalog-filters.js';
import { initIdeaForm } from './modules/idea-form.js';
import { initIdeaDetail } from './modules/idea-detail.js';
import { initPwaInstall } from './modules/pwa-install.js';

function initServiceWorker() {
    if (!('serviceWorker' in navigator)) return;
    const swUrl = document.body.getAttribute('data-sw-url');
    if (swUrl) {
        navigator.serviceWorker.register(swUrl).catch(() => {});
    }
}

document.addEventListener('DOMContentLoaded', () => {
    initGeoSelects();
    initAuthOtp();
    initNavMenus();
    initCatalogFilters();
    initIdeaForm();
    initIdeaDetail();
    initServiceWorker();
    initPwaInstall();
});
