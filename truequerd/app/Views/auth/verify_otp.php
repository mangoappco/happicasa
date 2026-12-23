<div class="auth-container">
    <div class="card card-padded auth-card">
        <div class="auth-icon-wrap">
            <span class="material-symbols-rounded filled auth-icon">verified_user</span>
        </div>
        <h1 class="auth-title">Verifica tu WhatsApp</h1>
        <p class="auth-subtitle">
            Ingresa el código de 6 dígitos enviado a:<br>
            <strong class="product-price"><?= e($phone) ?></strong>
        </p>

        <?php if (!empty($sandboxOtp) && is_array($sandboxOtp)): ?>
            <!-- Banner Simulador de Desarrollo Local -->
            <div class="sandbox-banner">
                <div class="sandbox-banner-title">
                    <span class="material-symbols-rounded sm">terminal</span>
                    <span>Modo Simulador Local (XAMPP Sandbox)</span>
                </div>
                <div class="form-text mb-4">
                    Código generado para pruebas instantáneas:
                </div>
                <div class="sandbox-code" id="sandboxOtpValue" title="Haz clic para autorrellenar">
                    <?= e($sandboxOtp['code']) ?>
                </div>
                <div class="form-text mb-0">
                    (Haz clic sobre el código para rellenarlo automáticamente)
                </div>
            </div>
        <?php endif; ?>

        <form action="<?= url('auth/verificar-otp') ?>" method="POST" class="text-left">
            <?= csrf_field() ?>

            <div class="form-group text-center">
                <label for="codigo" class="form-label">Código de Seguridad (6 dígitos)</label>
                <input type="text" 
                       id="codigo" 
                       name="codigo" 
                       class="form-control otp-digit-input" 
                       maxlength="6" 
                       pattern="[0-9]{6}" 
                       inputmode="numeric" 
                       placeholder="123456" 
                       required 
                       autofocus>
            </div>

            <button type="submit" class="btn btn-accent auth-submit-btn">
                <span>Ingresar a TruequeRD</span>
                <span class="material-symbols-rounded sm">arrow_forward</span>
            </button>
        </form>

        <div class="flex-between mt-20 font-sm">
            <a href="<?= url('login') ?>" class="detail-back-link">
                <span class="material-symbols-rounded sm">arrow_back</span>
                <span>Cambiar número</span>
            </a>
            <a href="<?= url('auth/reenviar-otp') ?>" class="detail-back-link icon-primary">
                <span class="material-symbols-rounded sm">refresh</span>
                <span>Reenviar código</span>
            </a>
        </div>
    </div>
</div>
