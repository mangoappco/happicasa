<?php
declare(strict_types=1);
/** @var array $packages */
/** @var array $provincias */
/** @var array $municipios */
/** @var array $providers */
/** @var int $selectedPkgId */
/** @var int $selectedProvId */
/** @var array $user */
/** @var bool $hasCareHistory */
?>
<div class="ap-form-container">
    <?php
    $backUrl = url('catalogo');
    $backLabel = 'Volver a niveles';
    require APP_PATH . '/Views/partials/_back_button.php';
    ?>

    <section class="care-hero">
        <span class="care-hero__eyebrow">
            <span class="material-symbols-rounded sm" aria-hidden="true">calendar_month</span>
            Solicitud Familiar · CuidadoresRD
        </span>
        <h1 class="care-hero__title">Solicitar Cuidador(a) o Enfermera</h1>
        <p class="care-hero__subtitle">Calculamos tu pago final y la liquidación 9% / 91% al instante, sin cargos adicionales.</p>
    </section>

    <form id="serviceRequestForm" action="<?= e(url('solicitar')) ?>" method="POST" enctype="multipart/form-data" class="care-surface">
        <?= csrf_field() ?>

        <div class="care-form-grid">
            <div class="form-group">
                <label for="sim_package_id" class="form-label">Nivel / Paquete *</label>
                <select id="sim_package_id" name="package_id" class="form-control" required>
                    <?php foreach ($packages as $pkg): ?>
                        <option value="<?= (int)$pkg['id'] ?>"
                                data-base-rate="<?= e((string)$pkg['tarifa_base_rd']) ?>"
                                data-allows-calendar="<?= (int)$pkg['permite_calendario'] ?>"
                                data-pkg-slug="<?= e($pkg['slug']) ?>"
                                <?= ($selectedPkgId === (int)$pkg['id']) ? 'selected' : '' ?>>
                            Nivel <?= (int)$pkg['nivel'] ?> · <?= e($pkg['nombre']) ?> (RD$ <?= e(number_format((float)$pkg['tarifa_base_rd'], 0, '.', ',')) ?>/<?= e($pkg['modalidad_tarifa']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="proveedor_id" class="form-label">Profesional de preferencia (opcional)</label>
                <select id="proveedor_id" name="proveedor_id" class="form-control">
                    <option value="">Asignación recomendada por zona</option>
                    <?php foreach ($providers as $pr): ?>
                        <option value="<?= (int)$pr['id'] ?>" <?= ($selectedProvId === (int)$pr['id']) ? 'selected' : '' ?>>
                            <?= e($pr['usuario_nombre']) ?> (<?= e($pr['municipio_nombre']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div id="happikidRequestOptionBox" class="form-group d-none">
            <label for="subtipo_servicio" class="form-label">Modalidad HappiKid (Cuidado Infantil) *</label>
            <select id="subtipo_servicio" name="subtipo_servicio" class="form-control">
                <option value="basico_sanos">Opción Básica · Niños sanos (compañía, alimentos e interacción educativa)</option>
                <option value="especializado_tea">Opción Especializada · Niños con autismo y necesidades especiales</option>
            </select>
        </div>

        <div class="care-form-grid">
            <div class="form-group">
                <label for="nombre_solicitante" class="form-label">Nombre de la familia / solicitante *</label>
                <input type="text" id="nombre_solicitante" name="nombre_solicitante" class="form-control" value="<?= e($user['nombre'] ?? '') ?>" required maxlength="120">
            </div>
            <div class="form-group">
                <label for="telefono_contacto" class="form-label">WhatsApp de contacto *</label>
                <input type="tel" id="telefono_contacto" name="telefono_contacto" class="form-control" value="<?= e($user['telefono'] ?? '') ?>" required maxlength="25" placeholder="8095551234">
            </div>
        </div>

        <div class="care-form-grid">
            <div class="form-group">
                <label for="provincia_id" class="form-label">Provincia *</label>
                <select id="provincia_id" name="provincia_id" class="form-control" data-geo-provincia="municipio_id" required>
                    <option value="">Selecciona provincia</option>
                    <?php foreach ($provincias as $p): ?>
                        <option value="<?= (int)$p['id'] ?>" <?= ((int)($user['provincia_id'] ?? 0) === (int)$p['id']) ? 'selected' : '' ?>>
                            <?= e($p['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="municipio_id" class="form-label">Municipio *</label>
                <select id="municipio_id" name="municipio_id" class="form-control" data-geo-municipio="municipio_id" required>
                    <option value="">Selecciona municipio</option>
                    <?php foreach ($municipios as $m): ?>
                        <option value="<?= (int)$m['id'] ?>" <?= ((int)($user['municipio_id'] ?? 0) === (int)$m['id']) ? 'selected' : '' ?>>
                            <?= e($m['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div id="calendarFields" class="care-form-grid">
            <div class="form-group">
                <label for="fecha_servicio" class="form-label">Fecha de cita (HappiCare)</label>
                <input type="date" id="fecha_servicio" name="fecha_servicio" class="form-control">
            </div>
            <div class="form-group">
                <label for="hora_inicio" class="form-label">Hora de inicio</label>
                <input type="time" id="hora_inicio" name="hora_inicio" class="form-control">
            </div>
        </div>

        <div class="care-form-grid">
            <div class="form-group">
                <label for="sim_units" class="form-label">Cantidad (horas / turnos / días) *</label>
                <input type="number" id="sim_units" name="cantidad_unidades" class="form-control" min="1" max="30" value="1" required>
            </div>
            <div class="form-group">
                <label for="sim_custom_rate" class="form-label">Tarifa unitaria (RD$)</label>
                <input type="number" id="sim_custom_rate" name="tarifa_unitaria_rd" class="form-control" min="0" step="50" data-auto-sync="1">
            </div>
        </div>

        <div class="form-group">
            <label class="ap-checkbox-inline">
                <input type="checkbox" id="sim_active_family" name="es_familia_activa" value="1" <?= $hasCareHistory ? 'checked' : '' ?>>
                <span>Soy familia activa/previa de CuidadoresRD (-10% descuento preferencial)</span>
            </label>
        </div>

        <div class="care-sim-summary">
            <div class="care-sim-row"><span>Subtotal</span><strong id="sim_out_subtotal">RD$ 1,000.00</strong></div>
            <div class="care-sim-row"><span>Descuento familiar</span><strong id="sim_out_discount">- RD$ 0.00</strong></div>
            <div class="care-sim-row care-sim-row--total"><span>Pago total de la familia</span><strong id="sim_out_family_pay">RD$ 1,000.00</strong></div>
            <div class="care-sim-row"><span>Retención plataforma (9%)</span><strong id="sim_out_platform_fee">RD$ 90.00</strong></div>
            <div class="care-sim-row"><span>Neto para el profesional (91%)</span><strong id="sim_out_provider_net">RD$ 910.00</strong></div>
        </div>

        <div class="form-group mt-16">
            <label for="detalles_caso" class="form-label">Detalles de atención y necesidades del paciente *</label>
            <textarea id="detalles_caso" name="detalles_caso" class="form-control" rows="4" required placeholder="Indica edad del paciente, movilidad, medicamentos o requerimientos especiales."></textarea>
        </div>

        <div class="care-pkg-option mt-16">
            <h3>Pago / Pre-pago Adjunto (Requerido para Solicitud Directa y Chat)</h3>
            <p class="care-pkg-card__meta">
                Ni el proveedor ni el cliente podrán chatear hasta que la reserva esté pagada o pre-pagada. Las solicitudes directas al profesional llegan con el pago adjunto para su aprobación o rechazo.
            </p>
            <div class="care-form-grid mt-8">
                <div class="form-group">
                    <label for="referencia_pago" class="form-label">Referencia de Pago / Autorización</label>
                    <input type="text" id="referencia_pago" name="referencia_pago" class="form-control" maxlength="100" placeholder="Ej. REF-2026-8812">
                </div>
                <div class="form-group">
                    <label for="comprobante_pago" class="form-label">Comprobante de Pago (Foto o PDF)</label>
                    <div class="care-file-picker" data-file-picker="1">
                        <input type="file" id="comprobante_pago" name="comprobante_pago" class="care-file-input-hidden" accept="image/jpeg,image/png,image/webp,application/pdf">
                        <button type="button" class="btn btn-secondary btn-sm btn-auto care-file-btn">Seleccionar archivo</button>
                        <span class="care-file-name">Ningún archivo seleccionado</span>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            <span class="material-symbols-rounded sm" aria-hidden="true">send</span>
            <span>Enviar solicitud de cuidado</span>
        </button>
    </form>
</div>
