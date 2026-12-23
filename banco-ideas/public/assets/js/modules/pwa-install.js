/**
 * Instalación PWA - Botón "Instalar App" en el footer
 */
export function initPwaInstall() {
    const btn = document.getElementById('btnInstallPwa');
    const hint = document.getElementById('pwaInstallHint');
    if (!btn) return;

    const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    if (isStandalone) {
        btn.hidden = true;
        return;
    }

    let deferredPrompt = null;

    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        deferredPrompt = event;
    });

    window.addEventListener('appinstalled', () => {
        deferredPrompt = null;
        btn.disabled = true;
        const label = btn.querySelector('.app-install-btn__label');
        if (label) label.textContent = 'App instalada';
        if (hint) hint.classList.add('d-none');
    });

    btn.addEventListener('click', async () => {
        if (deferredPrompt) {
            deferredPrompt.prompt();
            const choice = await deferredPrompt.userChoice;
            deferredPrompt = null;
            if (choice && choice.outcome === 'accepted') {
                btn.disabled = true;
                const label = btn.querySelector('.app-install-btn__label');
                if (label) label.textContent = 'App instalada';
            }
            return;
        }

        if (hint) {
            const isIos = /iphone|ipad|ipod/i.test(navigator.userAgent);
            hint.textContent = isIos
                ? 'En iPhone/iPad: toca Compartir en Safari y luego "Agregar a pantalla de inicio".'
                : 'Abre el menú de tu navegador y selecciona "Instalar aplicación" o "Agregar a pantalla de inicio".';
            hint.classList.toggle('d-none');
        }
    });
}
