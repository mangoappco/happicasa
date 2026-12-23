<?php
declare(strict_types=1);
/** @var array $vehicles */
$user = auth_user();
?>
<section class="av-panel">
    <h1 class="av-panel__title">
        <span class="material-symbols-rounded sm" aria-hidden="true">verified_user</span>
        <span>Verificar Vehículo e Identidad</span>
    </h1>
    <p>
        Estado de verificación de tu cuenta:
        <?php if (!empty($user['verificado_kyc'])): ?>
            <span class="av-badge av-badge--ok">Identidad Aprobada</span>
        <?php else: ?>
            <span class="av-badge av-badge--warn">Pendiente de verificación administrativa</span>
        <?php endif; ?>
    </p>
</section>

<div class="av-detail-grid">
    <section class="av-panel">
        <h2 class="av-panel__title">
            <span class="material-symbols-rounded sm" aria-hidden="true">directions_car</span>
            <span>Registrar Vehículo y Documentos</span>
        </h2>
        <form method="post" action="<?= e(url('mi-vehiculo')) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="av-search-grid">
                <div class="form-group">
                    <label class="form-label" for="brand">Marca *</label>
                    <input type="text" id="brand" name="brand" class="form-control" placeholder="Ej. Toyota" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="model">Modelo *</label>
                    <input type="text" id="model" name="model" class="form-control" placeholder="Ej. Corolla" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="year">Año *</label>
                    <input type="number" id="year" name="year" class="form-control" min="1995" max="<?= (int)date('Y') + 1 ?>" value="2020" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="color">Color *</label>
                    <input type="text" id="color" name="color" class="form-control" placeholder="Ej. Gris" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="plate_number">Placa *</label>
                    <input type="text" id="plate_number" name="plate_number" class="form-control" placeholder="Ej. A908123" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="seats_capacity">Asientos compartibles (1-4) *</label>
                    <select id="seats_capacity" name="seats_capacity" class="form-control">
                        <option value="1">1 asiento</option>
                        <option value="2">2 asientos</option>
                        <option value="3">3 asientos</option>
                        <option value="4" selected>4 asientos</option>
                    </select>
                </div>
            </div>

            <label class="av-check-pill">
                <input type="checkbox" name="has_ac" value="1" checked>
                <span>Tiene Aire Acondicionado</span>
            </label>

            <div class="av-search-grid">
                <div class="form-group">
                    <label class="form-label" for="cedula_numero">Número de Cédula</label>
                    <input type="text" id="cedula_numero" name="cedula_numero" class="form-control" placeholder="001-0000000-0" value="<?= e((string)($user['cedula_numero'] ?? '')) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="cedula_frontal">Cédula Frontal (imagen)</label>
                    <input type="file" id="cedula_frontal" name="cedula_frontal" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <label class="form-label" for="cedula_reverso">Cédula Reverso (imagen)</label>
                    <input type="file" id="cedula_reverso" name="cedula_reverso" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <label class="form-label" for="license_doc">Licencia de Conducir vigente *</label>
                    <input type="file" id="license_doc" name="license_doc" class="form-control" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="registration_doc">Matrícula del Vehículo *</label>
                    <input type="file" id="registration_doc" name="registration_doc" class="form-control" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="vehicle_photo">Foto del Vehículo (con placa visible) *</label>
                    <input type="file" id="vehicle_photo" name="vehicle_photo" class="form-control" accept="image/*" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-auto">
                <span class="material-symbols-rounded sm" aria-hidden="true">upload_file</span>
                <span>Enviar a Verificación</span>
            </button>
        </form>
    </section>

    <aside class="av-panel">
        <h2 class="av-panel__title">
            <span class="material-symbols-rounded sm" aria-hidden="true">garage</span>
            <span>Mis Vehículos Registrados</span>
        </h2>
        <?php if (empty($vehicles)): ?>
            <p>Todavía no has registrado ningún vehículo.</p>
        <?php else: ?>
            <?php foreach ($vehicles as $v): ?>
                <?php
                    $badgeClass = match ($v['verification_status']) {
                        'approved' => 'av-badge--ok',
                        'rejected' => 'av-badge--err',
                        default => 'av-badge--warn',
                    };
                ?>
                <div class="av-kpi-card">
                    <strong><?= e($v['brand'] . ' ' . $v['model'] . ' ' . $v['year']) ?></strong>
                    <p>Placa: <?= e($v['plate_number']) ?> · Color: <?= e($v['color']) ?></p>
                    <span class="av-badge <?= $badgeClass ?>"><?= e(carpool_status_label((string)$v['verification_status'])) ?></span>
                    <?php if (!empty($v['rejection_reason'])): ?>
                        <p><small>Motivo: <?= e($v['rejection_reason']) ?></small></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </aside>
</div>
