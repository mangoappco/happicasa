/**
 * HappiCasaRD · CuidadoresRD - Entry Point JS (ES6 Modular)
 */

import { initGeoSelects } from './modules/geo.js';
import { initAuthOtp } from './modules/auth.js';
import { initNavMenus } from './modules/nav-menus.js';
import { initCatalogFilters } from './modules/catalog-filters.js';
import { initSettlementSimulator } from './modules/simulator.js';
import { initProviderForm } from './modules/provider-form.js';
import { initLegacyDesigner } from './modules/legacy-designer.js';
import { initPwaInstall } from './modules/pwa-install.js';

function initFilePickers() {
    document.querySelectorAll('[data-file-picker="1"]').forEach((wrap) => {
        const input = wrap.querySelector('input[type="file"]');
        const btn = wrap.querySelector('.care-file-btn');
        const label = wrap.querySelector('.care-file-name');
        if (!input || !btn || !label) return;

        btn.addEventListener('click', () => input.click());
        input.addEventListener('change', () => {
            label.textContent = (input.files && input.files.length > 0)
                ? input.files[0].name
                : 'Ningún archivo seleccionado';
        });
    });
}

function initRejectToggles() {
    document.querySelectorAll('[data-toggle-target]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-toggle-target');
            const target = id ? document.getElementById(id) : null;
            if (target) target.classList.toggle('d-none');
        });
    });
}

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
    initSettlementSimulator();
    initProviderForm();
    initLegacyDesigner();
    initFilePickers();
    initRejectToggles();
    initServiceWorker();
    initPwaInstall();
});
