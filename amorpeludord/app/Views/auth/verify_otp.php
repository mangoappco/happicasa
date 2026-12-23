<?php
declare(strict_types=1);
/** @var string $phone */
/** @var array|string|null $sandboxOtp */

$sandboxCode = is_array($sandboxOtp ?? null) ? (string)($sandboxOtp['code'] ?? '') : (string)($sandboxOtp ?? '');
?>
<div class="auth-container">
    <div class="card card-padded auth-card">
        <div class="auth-icon-wrap">
            <span class="material-symbols-rounded filled auth-icon" aria-hidden="true">verified_user</span>
        </div>
        <h1 class="auth-title">Verifica tu WhatsApp</h1>
        <p class="auth-subtitle">
            Ingresa el código de 6 dígitos enviado a:<br>
            <strong class="product-price"><?= e($phone) ?></strong>
        </p>

        <?php if ($sandboxCode !== ''): ?>
            <div class="sandbox-banner">
                <div class="sandbox-banner-title">
                    <span class="material-symbols-rounded sm" aria-hidden="true">terminal</span>
                    <span>Modo Simulador Local (XAMPP Sandbox)</span>
                </div>
                <div class="form-text mb-4">
                    Código generado para pruebas instantáneas:
                </div>
                <div class="sandbox-code" id="sandboxOtpValue" title="Haz clic para autorrellenar">
                    <?= e($sandboxCode) ?>
                </div>
                <div class="form-text mb-0">
                    (Haz clic sobre el código para rellenarlo automáticamente)
                </div>
            </div>
        <?php endif; ?>

        <form action="<?= e(url('auth/verificar-otp')) ?>" method="POST" class="text-left">
            <?= csrf_field() ?>

            <div class="form-group text-center">
                <label for="codigo" class="form-label">Código de Seguridad (6 dígitos)</label>
                <input
                    type="text"
                    id="codigo"
                    name="codigo_otp"
                    class="form-control otp-digit-input"
                    maxlength="6"
                    pattern="[0-9]{6}"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    placeholder="123456"
                    required
                    autofocus
                >
            </div>

            <button type="submit" class="btn btn-accent auth-submit-btn">
                <span>Ingresar a AmorPeludo</span>
                <span class="material-symbols-rounded sm" aria-hidden="true">arrow_forward</span>
            </button>
        </form>

        <div class="flex-between mt-20 font-sm">
            <a href="<?= e(url('login')) ?>" class="detail-back-link">
                <span class="material-symbols-rounded sm" aria-hidden="true">arrow_back</span>
                <span>Cambiar número</span>
            </a>
            <form action="<?= e(url('auth/reenviar-otp')) ?>" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="detail-back-link icon-primary btn-link">
                    <span class="material-symbols-rounded sm" aria-hidden="true">refresh</span>
                    <span>Reenviar código</span>
                </button>
            </form>
        </div>
    </div>
</div>
