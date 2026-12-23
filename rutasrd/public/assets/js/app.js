import { initNavMenus } from './modules/nav-menus.js';
import { initPwaInstall } from './modules/pwa-install.js';
import { initBookingCalc } from './modules/booking-calc.js';
import { initTripForm } from './modules/trip-form.js';
import { initPinVerify } from './modules/pin-verify.js';

document.addEventListener('DOMContentLoaded', () => {
    initNavMenus();
    initPwaInstall();
    initBookingCalc();
    initTripForm();
    initPinVerify();
});
