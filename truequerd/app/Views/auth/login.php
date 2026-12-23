<div class="auth-container">
    <div class="card card-padded auth-card">
        <div class="auth-icon-wrap">
            <span class="material-symbols-rounded filled auth-icon">recycling</span>
        </div>
        <h1 class="auth-title">Comunidad TruequeRD</h1>
        <p class="auth-subtitle">
            Economía circular, rescate de objetos y talento local en República Dominicana.
        </p>

        <form action="<?= url('auth/solicitar-otp') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-group text-left">
                <label for="telefono" class="form-label">Número de WhatsApp (RD)</label>
                <div class="auth-phone-input-group">
                    <span class="auth-country-code">
                        +1
                    </span>
                    <input type="tel" 
                           id="telefono" 
                           name="telefono" 
                           class="form-control" 
                           placeholder="809 555 0101" 
                           required 
                           autofocus
                           pattern="[0-9 -]{10,14}">
                </div>
                <div class="form-text">
                    Prefijos válidos: 809, 829 u 849. Te enviaremos un código de acceso de 6 dígitos.
                </div>
            </div>

            <button type="submit" class="btn btn-accent auth-submit-btn">
                <span class="material-symbols-rounded">chat</span>
                <span>Continuar por WhatsApp</span>
            </button>
        </form>

        <div class="auth-footer-note">
            <span class="material-symbols-rounded sm">lock</span>
            <span>Acceso sin contraseñas. Respeto, sostenibilidad y confianza comunitaria.</span>
        </div>
    </div>
</div>
