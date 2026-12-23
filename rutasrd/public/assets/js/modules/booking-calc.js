export function initBookingCalc() {
    const form = document.querySelector('[data-booking-form="1"]');
    if (!form) return;

    const basePrice = Number(form.dataset.basePrice || 0);
    const seatsSelect = form.querySelector('#seats_booked');
    const baseOut = form.querySelector('[data-calc="base"]');
    const feeOut = form.querySelector('[data-calc="fee"]');
    const totalOut = form.querySelector('[data-calc="total"]');

    if (!seatsSelect || !baseOut || !feeOut || !totalOut) return;

    const fmt = (val) => `RD$ ${val.toLocaleString('es-DO', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    const update = () => {
        const seats = Math.max(1, Math.min(4, Number(seatsSelect.value || 1)));
        const base = Math.round(basePrice * seats * 100) / 100;
        const fee = Math.round(base * 0.045 * 100) / 100;
        const total = Math.round((base + fee) * 100) / 100;
        baseOut.textContent = fmt(base);
        feeOut.textContent = fmt(fee);
        totalOut.textContent = fmt(total);
    };

    seatsSelect.addEventListener('change', update);
    update();
}
