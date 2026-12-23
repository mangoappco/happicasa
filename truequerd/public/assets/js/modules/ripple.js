/**
 * TruequeRD - Material Design 3 (M3) Ripple Microinteraction
 * Zero-dependency pure Vanilla ES6 module for dynamic M3 state layer ripples.
 */

export function initM3Ripple() {
    const rippleSelector = '.btn, .chip, .nav-item, .desktop-nav-link, .filter-chip-checkbox, .step-indicator, .modal-close-btn, .catalog-search-btn';

    document.addEventListener('pointerdown', (e) => {
        const target = e.target.closest(rippleSelector);
        if (!target) return;

        // Si el elemento está deshabilitado no generar onda
        if (target.disabled || target.getAttribute('aria-disabled') === 'true') {
            return;
        }

        target.classList.add('md-ripple-surface');

        const rect = target.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height) * 2;
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;

        const ripple = document.createElement('span');
        ripple.className = 'md-ripple-wave';
        ripple.style.width = `${size}px`;
        ripple.style.height = `${size}px`;
        ripple.style.left = `${x}px`;
        ripple.style.top = `${y}px`;

        target.appendChild(ripple);

        const cleanUp = () => {
            ripple.remove();
        };

        ripple.addEventListener('animationend', cleanUp, { once: true });
        // Fallback de seguridad en caso de que animationend no dispare
        setTimeout(cleanUp, 500);
    });
}
