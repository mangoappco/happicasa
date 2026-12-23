/**
 * HappiCasaRD · CuidadoresRD - Formulario Híbrido de Proveedores
 * Controla visibilidad de Licencia Clínica (Niveles 1, 3, 4) y tarifa sugerida vs personalizada.
 */

export function initProviderForm() {
    const form = document.getElementById('providerRegistrationForm');
    if (!form) return;

    const pkgChecks = form.querySelectorAll('input[type="checkbox"][data-requires-clinical]');
    const clinicalBlock = document.getElementById('clinicalLicenseSection');
    const nivel5Block = document.getElementById('nivel5CategorySection');
    const cat5Select = document.getElementById('categoria_nivel5');
    const licNum = document.getElementById('licencia_clinica_numero');
    const licFile = document.getElementById('licencia_clinica_foto');
    const hasExistingLic = clinicalBlock?.getAttribute('data-has-lic-doc') === '1';

    function syncClinical() {
        let req = false;
        let hasN5 = false;
        pkgChecks.forEach((cb) => {
            if (cb.checked && cb.getAttribute('data-requires-clinical') === '1') {
                req = true;
            }
            if (cb.checked && cb.getAttribute('data-pkg-slug') === 'legado-y-homenaje') {
                hasN5 = true;
            }
        });
        if (clinicalBlock) {
            clinicalBlock.classList.toggle('d-none', !req);
        }
        if (nivel5Block) {
            nivel5Block.classList.toggle('d-none', !hasN5);
        }
        if (cat5Select) {
            cat5Select.required = hasN5;
        }
        if (licNum) licNum.required = req;
        if (licFile && !hasExistingLic) licFile.required = req;
    }

    pkgChecks.forEach((cb) => cb.addEventListener('change', syncClinical));
    syncClinical();

    const rateModeSelects = form.querySelectorAll('[data-rate-mode]');
    rateModeSelects.forEach((sel) => {
        const pkgId = sel.getAttribute('data-rate-mode');
        const customBox = document.getElementById(`customRateBox_${pkgId}`);
        const customInput = document.getElementById(`custom_rate_${pkgId}`);
        function syncRateBox() {
            if (!customBox) return;
            const isSug = sel.value === 'sugerida';
            customBox.classList.toggle('d-none', isSug);
            if (customInput) customInput.disabled = isSug;
        }
        sel.addEventListener('change', syncRateBox);
        syncRateBox();
    });
}
