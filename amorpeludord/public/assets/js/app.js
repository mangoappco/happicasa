/**
 * AmorPeludo - Entry Point JS (ES6 Modules)
 * Cero JS inline en vistas; inicialización centralizada.
 */

import { initGeoSelects } from './modules/geo.js';
import { initAuthOtp } from './modules/auth.js';
import { initProviderForm } from './modules/provider-form.js';
import { initCatalogFilters } from './modules/catalog-filters.js';
import { initNavMenus } from './modules/nav-menus.js';
import { initDonationForm } from './modules/donation-form.js';
import { initPwaInstall } from './modules/pwa-install.js';
import { initAlertGeo } from './modules/alert-geo.js';

function initFilePickersAndPayment() {
    document.querySelectorAll('[data-file-picker="1"]').forEach((wrap) => {
        const input = wrap.querySelector('input[type="file"]');
        const btn = wrap.querySelector('.ap-file-btn');
        const label = wrap.querySelector('.ap-file-name');
        if (!input || !btn || !label) return;
        btn.addEventListener('click', () => input.click());
        input.addEventListener('change', () => {
            label.textContent = (input.files && input.files.length > 0)
                ? input.files[0].name
                : 'Ningún archivo seleccionado';
        });
    });

    const payForm = document.querySelector('[data-ap-pay-form="1"]');
    if (payForm) {
        const montoInput = payForm.querySelector('#monto_bruto_rd');
        const bOut = payForm.querySelector('[data-ap-split="bruto"]');
        const fOut = payForm.querySelector('[data-ap-split="fee9"]');
        const nOut = payForm.querySelector('[data-ap-split="net91"]');
        if (montoInput && bOut && fOut && nOut) {
            const recalc = () => {
                const v = Math.max(0, Number(montoInput.value || 0));
                const f9 = Math.round(v * 0.09 * 100) / 100;
                const n91 = Math.round((v - f9) * 100) / 100;
                bOut.textContent = `RD$ ${v.toFixed(2)}`;
                fOut.textContent = `RD$ ${f9.toFixed(2)}`;
                nOut.textContent = `RD$ ${n91.toFixed(2)}`;
            };
            montoInput.addEventListener('input', recalc);
            recalc();
        }
    }
}

function initServiceWorker() {
    if (!('serviceWorker' in navigator)) return;
    const swUrl = document.body.getAttribute('data-sw-url');
    if (swUrl) {
        navigator.serviceWorker.register(swUrl).catch(() => {});
    }
}

function initRejectToggles() {
    const toggles = document.querySelectorAll('[data-toggle-target]');
    toggles.forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-target');
            if (!targetId) return;
            const target = document.getElementById(targetId);
            if (target) {
                target.classList.toggle('d-none');
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initGeoSelects();
    initAuthOtp();
    initProviderForm();
    initCatalogFilters();
    initNavMenus();
    initDonationForm();
    initRejectToggles();
    initServiceWorker();
    initPwaInstall();
    initAlertGeo();
    initFilePickersAndPayment();
});
