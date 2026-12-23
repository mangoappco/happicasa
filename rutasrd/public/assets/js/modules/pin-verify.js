export function initPinVerify() {
    const inputs = document.querySelectorAll('.av-pin-input');
    inputs.forEach((input) => {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/\D/g, '').slice(0, 4);
        });
    });
}
