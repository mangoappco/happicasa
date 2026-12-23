/**
 * Geolocalización opcional para alertas y reportes de animales desaparecidos
 */
export function initAlertGeo() {
    const btn = document.getElementById('btnAlertGeo');
    const latInput = document.getElementById('al_lat');
    const lngInput = document.getElementById('al_lng');
    const status = document.getElementById('alertGeoStatus');
    if (!btn || !latInput || !lngInput) return;

    btn.addEventListener('click', () => {
        if (!navigator.geolocation) {
            if (status) status.textContent = 'Tu navegador no soporta geolocalización automática; escribe la dirección arriba.';
            return;
        }
        if (status) status.textContent = 'Obteniendo ubicación...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                latInput.value = pos.coords.latitude.toFixed(7);
                lngInput.value = pos.coords.longitude.toFixed(7);
                if (status) status.textContent = `Ubicación adjuntada (${latInput.value}, ${lngInput.value}).`;
            },
            () => {
                if (status) status.textContent = 'No se pudo obtener el GPS; indica la referencia escrita arriba.';
            },
            { enableHighAccuracy: true, timeout: 8000 }
        );
    });
}
