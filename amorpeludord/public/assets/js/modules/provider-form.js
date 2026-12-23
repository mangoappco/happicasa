/**
 * AmorPeludo - Formulario de Registro / Solicitud de Proveedor
 * Controla la visibilidad obligatoria de la Licencia Veterinaria / Exequátur
 * cuando se selecciona "Veterinaria a domicilio" (data-requires-vet="1").
 */

export function initProviderForm() {
    const form = document.getElementById('providerRegistrationForm');
    if (!form) return;

    const checkboxes = form.querySelectorAll('input[type="checkbox"][data-requires-vet]');
    const vetBlock = document.getElementById('vetLicenseSection');
    const vetExequaturInput = document.getElementById('licencia_vet_numero');
    const vetFileInput = document.getElementById('licencia_vet_foto');
    const hasExistingVetDoc = vetBlock?.getAttribute('data-has-vet-doc') === '1';

    function syncVetSection() {
        if (!vetBlock) return;

        let requiresVet = false;
        checkboxes.forEach((cb) => {
            if (cb.checked && cb.getAttribute('data-requires-vet') === '1') {
                requiresVet = true;
            }
        });

        if (requiresVet) {
            vetBlock.classList.remove('d-none');
            if (vetExequaturInput) {
                vetExequaturInput.required = true;
            }
            if (vetFileInput && !hasExistingVetDoc) {
                vetFileInput.required = true;
            }
        } else {
            vetBlock.classList.add('d-none');
            if (vetExequaturInput) {
                vetExequaturInput.required = false;
            }
            if (vetFileInput) {
                vetFileInput.required = false;
            }
        }
    }

    checkboxes.forEach((cb) => {
        cb.addEventListener('change', syncVetSection);
    });

    syncVetSection();
}
