/**
 * AmorPeludo - Formulario Estructurado de Donaciones (Fase 4)
 * Alterna entre aporte monetario y aporte de insumos sin texto libre.
 */

export function initDonationForm() {
    const form = document.getElementById('structuredDonationForm');
    if (!form) return;

    const typeSelect = document.getElementById('tipo_aporte');
    const moneyGroup = document.getElementById('donationMoneyFields');
    const supplyGroup = document.getElementById('donationSupplyFields');
    const montoInput = document.getElementById('monto');
    const insumoSelect = document.getElementById('insumo_estructurado');
    const cantInput = document.getElementById('cantidad_insumo');

    function syncFields() {
        const isMoney = !typeSelect || typeSelect.value === 'dinero';

        if (moneyGroup) moneyGroup.classList.toggle('d-none', !isMoney);
        if (supplyGroup) supplyGroup.classList.toggle('d-none', isMoney);

        if (montoInput) montoInput.required = isMoney;
        if (insumoSelect) insumoSelect.required = !isMoney;
        if (cantInput) cantInput.required = !isMoney;
    }

    if (typeSelect) {
        typeSelect.addEventListener('change', syncFields);
    }

    syncFields();

    const destSelect = document.getElementById('destino_valor');
    const formPanel = document.getElementById('donationFormPanel');
    document.querySelectorAll('[data-select-destino]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const val = btn.getAttribute('data-select-destino');
            if (destSelect && val) {
                destSelect.value = val;
            }
            if (formPanel) {
                formPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}
