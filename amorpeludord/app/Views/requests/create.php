<?php
declare(strict_types=1);
/** @var array $provider */
/** @var array $user */

$baseRate = max(100, (float)($provider['tarifa_desde_rd'] ?? 500));
$fee9 = round($baseRate * 0.09, 2);
$net91 = round($baseRate - $fee9, 2);
?>
<div class="ap-form-container">
    <?php
    $backUrl = url('proveedor/' . e($provider['slug']));
    $backLabel = 'Volver al perfil del profesional';
    require APP_PATH . '/Views/partials/_back_button.php';
    ?>

    <section class="ap-hero">
        <span class="ap-hero__eyebrow">
            <span class="material-symbols-rounded sm" aria-hidden="true">payments</span>
            Solicitud de Cita y Pago Seguro · AmorPeludoRD
        </span>
        <h1 class="ap-hero__title">Solicitar Servicio con <?= e($provider['usuario_nombre']) ?></h1>
        <p class="ap-hero__subtitle"><?= e($provider['titulo_profesional']) ?> · El pago se envía junto con tu solicitud al profesional.</p>
    </section>

    <form action="<?= e(url('solicitar-servicio/' . $provider['slug'])) ?>" method="POST" enctype="multipart/form-data" class="ap-surface" data-ap-pay-form="1">
        <?= csrf_field() ?>

        <div class="ap-filters__grid">
            <div class="form-group">
                <label for="nombre_mascota" class="form-label">Nombre de tu mascota *</label>
                <input type="text" id="nombre_mascota" name="nombre_mascota" class="form-control" required maxlength="100" placeholder="Ej. Max, Luna">
            </div>
            <div class="form-group">
                <label for="especie_mascota" class="form-label">Especie *</label>
                <select id="especie_mascota" name="especie_mascota" class="form-control" required>
                    <option value="Perro">Perro</option>
                    <option value="Gato">Gato</option>
                    <option value="Otro">Otro / Exótico</option>
                </select>
            </div>
            <div class="form-group">
                <label for="fecha_cita" class="form-label">Fecha deseada de cita</label>
                <input type="date" id="fecha_cita" name="fecha_cita" class="form-control">
            </div>
        </div>

        <div class="ap-filters__grid">
            <div class="form-group">
                <label for="servicio_solicitado" class="form-label">Servicio a solicitar *</label>
                <input type="text" id="servicio_solicitado" name="servicio_solicitado" class="form-control" required maxlength="140" value="<?= e($provider['titulo_profesional']) ?>">
            </div>
            <div class="form-group">
                <label for="monto_bruto_rd" class="form-label">Monto a pagar (RD$) *</label>
                <input type="number" id="monto_bruto_rd" name="monto_bruto_rd" class="form-control" min="100" step="50" value="<?= e((string)$baseRate) ?>" required>
            </div>
        </div>

        <div class="ap-split-box mb-16">
            <div class="ap-split-row"><span>Total del servicio a pagar:</span><strong data-ap-split="bruto">RD$ <?= e(number_format($baseRate, 2)) ?></strong></div>
            <div class="ap-split-row"><span>Comisión HappiCasaRD (9%):</span><strong data-ap-split="fee9">RD$ <?= e(number_format($fee9, 2)) ?></strong></div>
            <div class="ap-split-row"><span>Neto para el profesional (91%):</span><strong data-ap-split="net91">RD$ <?= e(number_format($net91, 2)) ?></strong></div>
        </div>

        <div class="form-group">
            <label for="detalles_caso" class="form-label">Síntomas, cuidados o detalles de la cita *</label>
            <textarea id="detalles_caso" name="detalles_caso" class="form-control" rows="3" required placeholder="Describe edad, peso, vacunas o servicio estético requerido."></textarea>
        </div>

        <div class="ap-surface">
            <h3>Pago de la Solicitud (Obligatorio para enviar al proveedor)</h3>
            <p class="form-text">Realiza tu pago y adjunta la referencia o captura para que llegue junto con la solicitud al profesional.</p>
            <div class="ap-filters__grid">
                <div class="form-group">
                    <label for="referencia_pago" class="form-label">Referencia de Pago / Autorización</label>
                    <input type="text" id="referencia_pago" name="referencia_pago" class="form-control" maxlength="100" placeholder="Ej. REF-AP-2026-991">
                </div>
                <div class="form-group">
                    <label for="comprobante_pago" class="form-label">Comprobante de Pago (Foto o PDF)</label>
                    <div class="ap-file-picker" data-file-picker="1">
                        <input type="file" id="comprobante_pago" name="comprobante_pago" class="ap-file-input-hidden" accept="image/jpeg,image/png,image/webp,application/pdf">
                        <button type="button" class="btn btn-secondary btn-sm ap-file-btn">Seleccionar archivo</button>
                        <span class="ap-file-name">Ningún archivo seleccionado</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="ap-admin-actions">
            <button type="submit" class="btn btn-primary">
                <span class="material-symbols-rounded" aria-hidden="true">send</span>
                Pagar y Enviar Solicitud al Proveedor
            </button>
        </div>
    </form>
</div>
