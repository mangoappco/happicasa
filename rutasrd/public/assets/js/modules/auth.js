/**
 * TruequeRD - Módulo de Autenticación y Verificación OTP
 */

export function initAuthOtp() {
    const sandboxEl = document.getElementById('sandboxOtpValue');
    const inputEl = document.getElementById('codigo');

    if (sandboxEl && inputEl) {
        sandboxEl.addEventListener('click', function () {
            inputEl.value = this.innerText.trim();
            inputEl.focus();
        });
    }
}
