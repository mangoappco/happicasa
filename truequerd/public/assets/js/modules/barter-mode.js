/**
 * TruequeRD - Selección de Modalidad de Propuesta (Directo vs Mixto vs Trukes)
 */

export function initBarterMode() {
    const radios = document.querySelectorAll('input[name="tipo_propuesta"]');
    const mixedPanel = document.getElementById('seccion_mixto');
    const trukesPanel = document.getElementById('seccion_trukes');
    const labelDirect = document.getElementById('label_100_trueque');
    const labelMixed = document.getElementById('label_mixto');
    const labelTrukes = document.getElementById('label_trukes');

    if (!radios.length) return;

    function update() {
        const selected = document.querySelector('input[name="tipo_propuesta"]:checked')?.value;

        [labelDirect, labelMixed, labelTrukes].forEach(lbl => {
            if (lbl) lbl.classList.remove('active');
        });

        if (mixedPanel) mixedPanel.classList.add('d-none');
        if (trukesPanel) trukesPanel.classList.add('d-none');

        if (selected === 'mixto') {
            if (mixedPanel) mixedPanel.classList.remove('d-none');
            if (labelMixed) labelMixed.classList.add('active');
        } else if (selected === 'trukes') {
            if (trukesPanel) trukesPanel.classList.remove('d-none');
            if (labelTrukes) labelTrukes.classList.add('active');
        } else {
            if (labelDirect) labelDirect.classList.add('active');
        }
    }

    const montoInput = document.getElementById('monto_diferencia_rd');
    const splitPreview = document.getElementById('mixtoSplitPreview');

    function updateSplit() {
        if (!montoInput || !splitPreview) return;
        const val = Math.max(0, Number(montoInput.value || 0));
        const fee9 = Math.round(val * 0.09 * 100) / 100;
        const net91 = Math.round((val - fee9) * 100) / 100;
        splitPreview.textContent = val > 0
            ? `Pago previo sujeto a confirmación: RD$ ${val.toFixed(2)} (9% HappiCasaRD: RD$ ${fee9.toFixed(2)} · 91% propietario: RD$ ${net91.toFixed(2)}).`
            : 'Ingresa el monto en RD$ para calcular el 9% / 91% del pago previo.';
    }

    if (montoInput) {
        montoInput.addEventListener('input', updateSplit);
    }

    radios.forEach(radio => {
        radio.addEventListener('change', update);
    });

    update();
    updateSplit();
}
