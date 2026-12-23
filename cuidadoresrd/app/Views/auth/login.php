<?php
declare(strict_types=1);
?>
<div class="auth-container">
    <div class="card card-padded auth-card">
        <div class="auth-icon-wrap">
            <span class="material-symbols-rounded filled auth-icon" aria-hidden="true">volunteer_activism</span>
        </div>
        <h1 class="auth-title">HappiCasaRD · CuidadoresRD</h1>
        <p class="auth-subtitle">
            Cuidado humano, enfermería a domicilio y acompañamiento familiar verificado en República Dominicana.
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
                        placeholder="809 555 1001"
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
            <span>Demo Sandbox: Admin 8095550000 · Enfermera 8095551001 · Cuidadora 8295551002.</span>
        </div>
    </div>
</div>
