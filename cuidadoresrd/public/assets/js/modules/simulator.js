/**
 * HappiCasaRD · CuidadoresRD - Simulador Transparente de Pago y Liquidación (9% / 91%)
 */

function formatRd(num) {
    return 'RD$ ' + Number(num || 0).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

export function initSettlementSimulator() {
    const pkgSelect = document.getElementById('sim_package_id');
    const unitsInput = document.getElementById('sim_units');
    const customRateInput = document.getElementById('sim_custom_rate');
    const activeFamilyCheck = document.getElementById('sim_active_family');
    const calendarFields = document.getElementById('calendarFields');
    const happikidBox = document.getElementById('happikidRequestOptionBox');

    if (!pkgSelect) return;

    const outSubtotal = document.getElementById('sim_out_subtotal');
    const outDiscount = document.getElementById('sim_out_discount');
    const outFamilyPay = document.getElementById('sim_out_family_pay');
    const outPlatformFee = document.getElementById('sim_out_platform_fee');
    const outProviderNet = document.getElementById('sim_out_provider_net');

    function recalculate() {
        const opt = pkgSelect.options[pkgSelect.selectedIndex];
        const baseRate = parseFloat(opt?.getAttribute('data-base-rate') || '0');
        const allowsCalendar = opt?.getAttribute('data-allows-calendar') === '1';
        const isHappiKid = opt?.getAttribute('data-pkg-slug') === 'happikid';

        if (calendarFields) {
            calendarFields.classList.toggle('d-none', !allowsCalendar);
        }
        if (happikidBox) {
            happikidBox.classList.toggle('d-none', !isHappiKid);
        }

        const customRate = customRateInput ? parseFloat(customRateInput.value || '0') : 0;
        const unitRate = (customRate > 0) ? customRate : baseRate;
        const units = Math.max(1, parseInt(unitsInput?.value || '1', 10) || 1);
        const isActiveFamily = Boolean(activeFamilyCheck && activeFamilyCheck.checked);

        const subtotal = Math.round(unitRate * units * 100) / 100;
        const discount = isActiveFamily ? Math.round(subtotal * 0.10 * 100) / 100 : 0;
        const familyPay = Math.max(0, Math.round((subtotal - discount) * 100) / 100);
        const platformFee = Math.round(familyPay * 0.09 * 100) / 100;
        const providerNet = Math.round(familyPay * 0.91 * 100) / 100;

        if (outSubtotal) outSubtotal.textContent = formatRd(subtotal);
        if (outDiscount) outDiscount.textContent = '- ' + formatRd(discount);
        if (outFamilyPay) outFamilyPay.textContent = formatRd(familyPay);
        if (outPlatformFee) outPlatformFee.textContent = formatRd(platformFee);
        if (outProviderNet) outProviderNet.textContent = formatRd(providerNet);
    }

    pkgSelect.addEventListener('change', () => {
        if (customRateInput && customRateInput.dataset.autoSync === '1') {
            const opt = pkgSelect.options[pkgSelect.selectedIndex];
            customRateInput.value = opt?.getAttribute('data-base-rate') || '1000';
        }
        recalculate();
    });

    [unitsInput, customRateInput, activeFamilyCheck].forEach((el) => {
        if (el) {
            el.addEventListener('input', recalculate);
            el.addEventListener('change', recalculate);
        }
    });

    recalculate();
}
