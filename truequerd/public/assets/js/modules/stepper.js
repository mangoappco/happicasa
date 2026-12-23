/**
 * TruequeRD - Asistente de Publicación en 3 Pasos (Stepper)
 * Controla la navegación del formulario sin inline JavaScript.
 */

export function initPublishStepper() {
    const publishForm = document.getElementById('publishForm');
    if (!publishForm) return;

    let currentStep = 1;
    const progressFill = document.getElementById('step-progress-fill');
    const pills = [
        document.getElementById('step-pill-1'),
        document.getElementById('step-pill-2'),
        document.getElementById('step-pill-3')
    ];
    const steps = [
        document.getElementById('step-1'),
        document.getElementById('step-2'),
        document.getElementById('step-3')
    ];

    function goToStep(step) {
        if (step === 2 && currentStep === 1) {
            const titulo = document.getElementById('titulo')?.value.trim();
            const cat = document.getElementById('categoria_id')?.value;
            const desc = document.getElementById('descripcion')?.value.trim();
            const file = document.getElementById('imagen_principal')?.files.length;

            if (!titulo || !cat || !desc) {
                alert('Por favor completa el título, categoría y descripción antes de continuar.');
                return;
            }
            if (!file) {
                alert('Debes seleccionar al menos una foto principal de portada.');
                return;
            }
        }

        if (step === 3 && currentStep === 2) {
            const prov = document.getElementById('provincia_id')?.value;
            const muni = document.getElementById('municipio_id')?.value;
            if (!prov || !muni) {
                alert('Debes seleccionar la provincia y municipio.');
                return;
            }
        }

        steps.forEach((el, idx) => {
            if (el) el.style.display = (idx + 1 === step) ? 'block' : 'none';
        });

        if (progressFill) {
            progressFill.style.width = (step === 1) ? '33%' : ((step === 2) ? '66%' : '100%');
        }

        pills.forEach((pill, idx) => {
            if (!pill) return;
            pill.classList.remove('active', 'completed');
            if (idx + 1 === step) {
                pill.classList.add('active');
            } else if (idx + 1 < step) {
                pill.classList.add('completed');
            }
        });

        currentStep = step;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Botones con data-step-to
    const stepButtons = document.querySelectorAll('[data-step-to]');
    stepButtons.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const targetStep = parseInt(this.getAttribute('data-step-to'), 10);
            if (!isNaN(targetStep)) {
                goToStep(targetStep);
            }
        });
    });

    // Alternador tipo bien vs talento vs donacion vs voluntariado
    const tipoRadios = document.querySelectorAll('input[name="tipo"]');
    const camposBien = document.getElementById('campos_bien');
    const campoValorRd = document.getElementById('campo_valor_rd');
    const campoQueBusco = document.getElementById('campo_que_busco');
    const inputQueBusco = document.getElementById('que_busco_a_cambio');
    const campoMixto = document.getElementById('campo_modalidad_mixto');
    const avisoGratuito = document.getElementById('aviso_aporte_gratuito');

    const tipoCards = {
        bien: document.getElementById('label_tipo_bien'),
        talento: document.getElementById('label_tipo_talento'),
        donacion: document.getElementById('label_tipo_donacion'),
        voluntariado: document.getElementById('label_tipo_voluntariado')
    };

    function updateTipo() {
        const tipo = document.querySelector('input[name="tipo"]:checked')?.value || 'bien';
        const esObjeto = (tipo === 'bien' || tipo === 'donacion');
        const esGratuito = (tipo === 'donacion' || tipo === 'voluntariado');

        if (camposBien) {
            camposBien.style.display = esObjeto ? 'block' : 'none';
        }
        if (campoValorRd) {
            campoValorRd.classList.toggle('d-none', esGratuito);
        }
        if (campoQueBusco) {
            campoQueBusco.classList.toggle('d-none', esGratuito);
        }
        if (inputQueBusco) {
            inputQueBusco.required = !esGratuito;
        }
        if (campoMixto) {
            campoMixto.classList.toggle('d-none', esGratuito);
        }
        if (avisoGratuito) {
            avisoGratuito.classList.toggle('d-none', !esGratuito);
        }

        Object.entries(tipoCards).forEach(([key, card]) => {
            if (!card) return;
            if (key === tipo) {
                card.classList.add('active');
                card.style.borderColor = 'var(--primary)';
                card.style.background = '#ecfdf5';
            } else {
                card.classList.remove('active');
                card.style.borderColor = 'var(--border-color)';
                card.style.background = '#ffffff';
            }
        });
    }

    tipoRadios.forEach(r => r.addEventListener('change', updateTipo));
    updateTipo();

    // Estado inicial del asistente: solo el Paso 1 visible
    goToStep(1);

    // Previsualización de imagen principal
    const inputMain = document.getElementById('imagen_principal');
    const previewMain = document.getElementById('preview_main');
    if (inputMain && previewMain) {
        inputMain.addEventListener('change', function () {
            previewMain.innerHTML = '';
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewMain.innerHTML = `<img src="${e.target.result}" class="preview-thumb">`;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }
}
