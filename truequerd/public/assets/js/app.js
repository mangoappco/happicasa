/**
 * TruequeRD - Entry Application Module (ES6 Pure Vanilla)
 * Registra Service Worker e inicializa módulos reactivos de UI.
 */

import { initGeoSelects } from './modules/geo.js';
import { initCatalogFilters } from './modules/catalog-filters.js';
import { initGallery } from './modules/gallery.js';
import { initBarterMode } from './modules/barter-mode.js?v=2';
import { initPublishStepper } from './modules/stepper.js';
import { initCanvasStory } from './modules/canvas-story.js';
import { initChat } from './modules/chat.js';
import { initBoostPaymentToggle } from './modules/boost.js';
import { initAuthOtp } from './modules/auth.js';
import { initM3Ripple } from './modules/ripple.js';
import { initNavMenus } from './modules/nav-menus.js';
import { initPwaInstall } from './modules/pwa-install.js';
import { initProfileServices } from './modules/profile-services.js';

document.addEventListener('DOMContentLoaded', () => {
    // 1. Registro de Service Worker PWA
    if ('serviceWorker' in navigator) {
        const swUrl = document.body.getAttribute('data-sw-url');
        if (swUrl) {
            navigator.serviceWorker.register(swUrl)
                .then(reg => {
                    console.log('[TruequeRD PWA] Service Worker activo:', reg.scope);
                })
                .catch(err => {
                    console.warn('[TruequeRD PWA] Registro de SW omitido o fallido:', err);
                });
        }
    }

    // 2. Formularios con confirmación no-intrusiva
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', function (e) {
            const msg = this.getAttribute('data-confirm');
            if (msg && !window.confirm(msg)) {
                e.preventDefault();
            }
        });
    });

    // 3. Inicialización modular de componentes
    initGeoSelects();
    initCatalogFilters();
    initGallery();
    initBarterMode();
    initPublishStepper();
    initCanvasStory();
    initChat();
    initBoostPaymentToggle();
    initAuthOtp();
    initM3Ripple();
    initNavMenus();
    initPwaInstall();
    initProfileServices();

    // 4. Fallback global de imágenes no encontradas (Zero-Spaghetti / Zero inline onerror)
    window.addEventListener('error', (e) => {
        const target = e.target;
        if (target && target.tagName === 'IMG') {
            if (target.dataset.fallbackApplied) {
                return;
            }
            target.dataset.fallbackApplied = 'true';

            let fallbackType = target.dataset.fallback;
            if (!fallbackType) {
                if (target.classList.contains('avatar') || target.classList.contains('user-avatar')) {
                    fallbackType = 'avatar';
                } else if (target.classList.contains('banner-img') || target.classList.contains('banner-thumb')) {
                    fallbackType = 'banner';
                } else {
                    fallbackType = 'bien';
                }
            }

            const baseUrl = document.body.getAttribute('data-base-url') || '';
            const fallbackUrl = `${baseUrl.replace(/\/$/, '')}/assets/img/defaults/default_${fallbackType}.svg`;
            target.src = fallbackUrl;
            target.classList.add('img-fallback-applied');
        }
    }, true);
});
