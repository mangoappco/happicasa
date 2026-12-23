/**
 * TruequeRD - Geolocalización RD (Cascada de Provincias y Municipios)
 * Busca elementos con data-geo-provincia y data-geo-municipio
 */

import { api } from '../api.js';

export function initGeoSelects() {
    const provSelects = document.querySelectorAll('[data-geo-provincia]');

    provSelects.forEach(provSelect => {
        const targetId = provSelect.getAttribute('data-geo-provincia');
        const muniSelect = document.getElementById(targetId) || document.querySelector(`[data-geo-municipio="${targetId}"]`);
        const baseUrl = document.body.getAttribute('data-base-url') || '';

        if (!muniSelect) return;

        provSelect.addEventListener('change', async function () {
            const provId = this.value;
            muniSelect.innerHTML = '<option value="">Cargando municipios...</option>';
            muniSelect.disabled = true;

            if (!provId) {
                muniSelect.innerHTML = '<option value="">-- Selecciona una Provincia primero --</option>';
                muniSelect.disabled = false;
                return;
            }

            try {
                const endpoint = `${baseUrl}/api/municipios/${encodeURIComponent(provId)}`;
                const data = await api.get(endpoint);

                if (data.success !== false && Array.isArray(data.municipios)) {
                    muniSelect.innerHTML = '<option value="">-- Selecciona tu Municipio --</option>';
                    data.municipios.forEach(m => {
                        const opt = document.createElement('option');
                        opt.value = m.id;
                        opt.textContent = m.nombre;
                        muniSelect.appendChild(opt);
                    });
                } else {
                    muniSelect.innerHTML = '<option value="">No se encontraron municipios</option>';
                }
            } catch (err) {
                muniSelect.innerHTML = '<option value="">Error al cargar municipios</option>';
            } finally {
                muniSelect.disabled = false;
            }
        });
    });
}
