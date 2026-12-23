/**
 * TruequeRD - Módulo de Selección de Método de Pago para Impulsores M2
 */

export function initBoostPaymentToggle() {
    const radios = document.querySelectorAll('input[name="metodo_pago"]');
    const secBanco = document.getElementById('seccion-banco');
    const secTrukes = document.getElementById('seccion-trukes');

    if (!radios.length || (!secBanco && !secTrukes)) return;

    function update() {
        const val = document.querySelector('input[name="metodo_pago"]:checked')?.value;
        if (val === 'trukes') {
            if (secBanco) secBanco.style.display = 'none';
            if (secTrukes) secTrukes.style.display = 'block';
        } else {
            if (secBanco) secBanco.style.display = 'block';
            if (secTrukes) secTrukes.style.display = 'none';
        }
    }

    radios.forEach(r => r.addEventListener('change', update));
    update();
}
