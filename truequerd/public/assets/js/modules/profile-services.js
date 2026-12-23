export function initProfileServices() {
    // 1. Selector de archivo en español con estilo nativo del sistema
    document.querySelectorAll('[data-file-picker="1"]').forEach((wrap) => {
        const input = wrap.querySelector('input[type="file"]');
        const btn = wrap.querySelector('.tr-file-btn');
        const label = wrap.querySelector('.tr-file-name');
        if (!input || !btn || !label) return;

        btn.addEventListener('click', () => input.click());
        input.addEventListener('change', () => {
            if (input.files && input.files.length > 0) {
                label.textContent = input.files.length === 1
                    ? input.files[0].name
                    : `${input.files.length} archivos seleccionados`;
            } else {
                label.textContent = 'Ningún archivo seleccionado';
            }
        });
    });

    // 2. Toggle de modalidad de servicio + preview 9%/91% en Editar Perfil
    const modSelect = document.querySelector('#modalidad_servicio');
    const tarifaWrap = document.querySelector('#tarifaFieldsWrap');
    const tipoSelect = document.querySelector('#tarifa_tipo');
    const montoInput = document.querySelector('#tarifa_monto');
    const monedaSelect = document.querySelector('#tarifa_moneda');
    const splitPreview = document.querySelector('#tarifaSplitPreview');

    if (modSelect && tarifaWrap) {
        const updateTarifaVisibility = () => {
            const val = modSelect.value;
            const show = (val === 'solo_pago_online' || val === 'ambos');
            tarifaWrap.classList.toggle('d-none', !show);
            if (tipoSelect) tipoSelect.required = show;
            if (montoInput) montoInput.required = show;
        };

        const updateSplitPreview = () => {
            if (!splitPreview || !montoInput || !monedaSelect) return;
            const amount = Math.max(0, Number(montoInput.value || 0));
            const fee9 = Math.round(amount * 0.09 * 100) / 100;
            const net91 = Math.round((amount - fee9) * 100) / 100;
            const cur = monedaSelect.value === 'USD' ? 'US$' : 'RD$';
            splitPreview.textContent = `Regla digital: HappiCasaRD retiene 9% (${cur} ${fee9.toFixed(2)}) y tú recibes el 91% neto (${cur} ${net91.toFixed(2)}).`;
        };

        modSelect.addEventListener('change', updateTarifaVisibility);
        if (montoInput) montoInput.addEventListener('input', updateSplitPreview);
        if (monedaSelect) monedaSelect.addEventListener('change', updateSplitPreview);
        updateTarifaVisibility();
        updateSplitPreview();
    }

    // 3. Calculadora 9%/91% al contratar servicio digital en perfil público
    const hireForm = document.querySelector('[data-service-hire-form="1"]');
    if (hireForm) {
        const unitPrice = Number(hireForm.dataset.unitPrice || 0);
        const currency = hireForm.dataset.currency === 'USD' ? 'US$' : 'RD$';
        const unitsInput = hireForm.querySelector('#cantidad_unidades');
        const brutoOut = hireForm.querySelector('[data-split="bruto"]');
        const feeOut = hireForm.querySelector('[data-split="fee9"]');
        const netOut = hireForm.querySelector('[data-split="net91"]');

        if (unitsInput && brutoOut && feeOut && netOut) {
            const recalc = () => {
                const qty = Math.max(1, Number(unitsInput.value || 1));
                const bruto = Math.round(unitPrice * qty * 100) / 100;
                const fee9 = Math.round(bruto * 0.09 * 100) / 100;
                const net91 = Math.round((bruto - fee9) * 100) / 100;
                brutoOut.textContent = `${currency} ${bruto.toFixed(2)}`;
                feeOut.textContent = `${currency} ${fee9.toFixed(2)}`;
                netOut.textContent = `${currency} ${net91.toFixed(2)}`;
            };
            unitsInput.addEventListener('input', recalc);
            recalc();
        }
    }
}
