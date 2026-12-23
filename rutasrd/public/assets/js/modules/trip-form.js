export function initTripForm() {
    const recurringCheck = document.querySelector('#is_recurring');
    const recurringBox = document.querySelector('#recurringDaysWrap');
    if (recurringCheck && recurringBox) {
        const toggle = () => {
            recurringBox.classList.toggle('d-none', !recurringCheck.checked);
        };
        recurringCheck.addEventListener('change', toggle);
        toggle();
    }

    const priceInput = document.querySelector('#base_price_per_seat');
    const netPreview = document.querySelector('#driverNetPreview');
    if (priceInput && netPreview) {
        const updateNet = () => {
            const p = Number(priceInput.value || 0);
            const net = Math.max(0, Math.round((p * 0.955) * 100) / 100);
            netPreview.textContent = `RD$ ${net.toLocaleString('es-DO', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        };
        priceInput.addEventListener('input', updateNet);
        updateNet();
    }
}
