<?php
declare(strict_types=1);
?>
<div class="auth-container">
    <div class="card card-padded auth-card">
        <div class="auth-icon-wrap">
            <span class="material-symbols-rounded filled auth-icon" aria-hidden="true">directions_car</span>
        </div>
        <h1 class="auth-title">RutasRD</h1>
        <p class="auth-subtitle">
            Viajes compartidos interurbanos verificados en República Dominicana. Comparte ruta, ahorra combustible y viaja seguro.
        </p>

        <form action="<?= e(url('auth/solicitar-otp')) ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-group text-left">
                <label for="telefono" class="form-label">Número de WhatsApp (RD)</label>
                <div class="auth-phone-input-group">
                    <span class="auth-country-code">+1</span>
                    <input
                        type="tel"
                        id="telefono"
                        name="telefono"
                        class="form-control"
                        placeholder="809 555 3001"
                        required
                        autofocus
                        autocomplete="tel-national"
                        inputmode="numeric"
                        pattern="[0-9 \-]{10,14}"
                    >
                </div>
                <div class="form-text">
                    Prefijos válidos: 809, 829 u 849. Te enviaremos un código de acceso de 6 dígitos.
                </div>
            </div>

            <button type="submit" class="btn btn-accent auth-submit-btn">
                <span class="material-symbols-rounded" aria-hidden="true">chat</span>
                <span>Continuar por WhatsApp</span>
            </button>
        </form>

        <div class="auth-footer-note">
            <span class="material-symbols-rounded sm" aria-hidden="true">lock</span>
            <span>Demo Sandbox: Admin 8095550000 · Conductor 8095553001 · Pasajera 8095553002.</span>
        </div>
    </div>
</div>
