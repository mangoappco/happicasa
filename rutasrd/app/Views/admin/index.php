<?php
declare(strict_types=1);
/** @var array $vehicles */
/** @var array $activeTrips */
/** @var array $finance */
?>
<section class="av-panel">
    <h1 class="av-panel__title">
        <span class="material-symbols-rounded sm" aria-hidden="true">admin_panel_settings</span>
        <span>Backoffice RutasRD — Reporte Financiero y Verificaciones</span>
    </h1>

    <div class="av-kpi-grid">
        <div class="av-kpi-card">
            <div class="av-kpi-card__label">Volumen Bruto Movido</div>
            <div class="av-kpi-card__value">RD$ <?= e(number_format((float)$finance['gross_volume'], 2)) ?></div>
        </div>
        <div class="av-kpi-card">
            <div class="av-kpi-card__label">Retención Pasajero (4.5%)</div>
            <div class="av-kpi-card__value">RD$ <?= e(number_format((float)$finance['total_passenger_fees'], 2)) ?></div>
        </div>
        <div class="av-kpi-card">
            <div class="av-kpi-card__label">Retención Conductor (4.5%)</div>
            <div class="av-kpi-card__value">RD$ <?= e(number_format((float)$finance['total_driver_fees'], 2)) ?></div>
        </div>
        <div class="av-kpi-card">
            <div class="av-kpi-card__label">Ingreso Neto HappiCasaRD (9%)</div>
            <div class="av-kpi-card__value">RD$ <?= e(number_format((float)$finance['total_platform_net'], 2)) ?></div>
        </div>
    </div>
</section>

<section class="av-panel">
    <h2 class="av-panel__title">
        <span class="material-symbols-rounded sm" aria-hidden="true">fact_check</span>
        <span>Cola de Verificación de Conductores y Vehículos</span>
    </h2>
    <div class="av-table-wrap">
        <table class="av-table">
            <thead>
                <tr>
                    <th>Conductor / Cédula</th>
                    <th>Vehículo / Placa</th>
                    <th>Foto</th>
                    <th>Estado</th>
                    <th>Decisión</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vehicles as $v): ?>
                    <?php
                        $photoRel = (string) ($v['vehicle_photo_url'] ?? '');
                        $imgSrc = ($photoRel !== '' && !str_starts_with($photoRel, 'assets/'))
                            ? url('media/vehiculos/' . basename($photoRel))
                            : asset($photoRel !== '' ? $photoRel : 'assets/img/defaults/default_general.svg');
                    ?>
                    <tr>
                        <td>
                            <strong><?= e($v['owner_name']) ?></strong><br>
                            <small>Tel: <?= e($v['owner_phone']) ?> · Cédula: <?= e((string)($v['cedula_numero'] ?? 'N/D')) ?></small>
                        </td>
                        <td>
                            <?= e($v['brand'] . ' ' . $v['model'] . ' ' . $v['year'] . ' (' . $v['color'] . ')') ?><br>
                            <small>Placa: <strong><?= e($v['plate_number']) ?></strong> · <?= (int)$v['seats_capacity'] ?> cupos</small>
                        </td>
                        <td><img src="<?= e($imgSrc) ?>" alt="<?= e($v['plate_number']) ?>" class="av-thumb-sm"></td>
                        <td><span class="av-badge"><?= e(carpool_status_label((string)$v['verification_status'])) ?></span></td>
                        <td>
                            <div class="av-inline-actions">
                                <form method="post" action="<?= e(url('admin/vehiculos/' . (int)$v['id'] . '/revisar')) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="btn btn-primary btn-sm btn-auto">Aprobar</button>
                                </form>
                                <form method="post" action="<?= e(url('admin/vehiculos/' . (int)$v['id'] . '/revisar')) ?>" class="av-inline-actions">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="rejected">
                                    <input type="text" name="rejection_reason" class="form-control" placeholder="Motivo rechazo">
                                    <button type="submit" class="btn btn-outline-danger btn-sm btn-auto">Rechazar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="av-panel">
    <h2 class="av-panel__title">
        <span class="material-symbols-rounded sm" aria-hidden="true">monitoring</span>
        <span>Monitor de Viajes Activos y Cancelaciones</span>
    </h2>
    <div class="av-table-wrap">
        <table class="av-table">
            <thead>
                <tr>
                    <th>Ruta</th>
                    <th>Conductor</th>
                    <th>Vehículo</th>
                    <th>Salida</th>
                    <th>Reservas Conf.</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($activeTrips as $t): ?>
                    <tr>
                        <td><?= e($t['origin_city'] . ' → ' . $t['destination_city']) ?></td>
                        <td>
                            <?= e($t['driver_name']) ?>
                            <?php if ((int)$t['advertencias_cancelacion'] > 0): ?>
                                <span class="av-badge av-badge--warn"><?= (int)$t['advertencias_cancelacion'] ?> adv.</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($t['vehicle_brand'] . ' ' . $t['vehicle_model'] . ' (' . $t['plate_number'] . ')') ?></td>
                        <td><?= e(date('d/m/Y h:i A', strtotime((string)$t['departure_datetime']))) ?></td>
                        <td><?= (int)$t['confirmed_bookings'] ?></td>
                        <td><span class="av-badge"><?= e(carpool_status_label((string)$t['status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
