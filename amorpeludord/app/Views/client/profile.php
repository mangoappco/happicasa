<?php
declare(strict_types=1);
/** @var array $user */
/** @var array|null $provider */
/** @var array $requests */
/** @var int $totalCitas */
/** @var int $completadas */
/** @var int $reportesCount */
?>
<div class="ap-form-container">
    <section class="ap-hero">
        <span class="ap-hero__eyebrow">
            <span class="material-symbols-rounded sm" aria-hidden="true">pets</span>
            Perfil del Cliente · Historial y Reportes Veterinarios
        </span>
        <h1 class="ap-hero__title">Hola, <?= e($user['nombre'] ?? 'Cliente') ?></h1>
        <p class="ap-hero__subtitle">
            Revisa la cantidad de citas realizadas para tus mascotas, tus pagos y los reportes o recomendaciones de los doctores veterinarios.
        </p>
        <?php if (!empty($provider)): ?>
            <a href="<?= e(url('panel-proveedor')) ?>" class="btn btn-secondary btn-sm">Ir a Panel Profesional</a>
        <?php endif; ?>
    </section>

    <div class="ap-kpi-row">
        <div class="ap-kpi-box">
            <div>Citas Realizadas</div>
            <div class="ap-kpi-box__val"><?= (int)$totalCitas ?></div>
        </div>
        <div class="ap-kpi-box">
            <div>Citas Completadas</div>
            <div class="ap-kpi-box__val"><?= (int)$completadas ?></div>
        </div>
        <div class="ap-kpi-box">
            <div>Reportes / Recomendaciones Vet</div>
            <div class="ap-kpi-box__val"><?= (int)$reportesCount ?></div>
        </div>
    </div>

    <section class="ap-surface">
        <h2>Historial de Citas y Reportes Veterinarios</h2>
        <?php if (empty($requests)): ?>
            <p>Aún no has solicitado citas con profesionales. <a href="<?= e(url('catalogo')) ?>">Explorar veterinarios y servicios</a>.</p>
        <?php else: ?>
            <?php foreach ($requests as $req): ?>
                <article class="ap-split-box">
                    <div class="ap-split-row">
                        <strong>Cita #<?= (int)$req['id'] ?> · <?= e($req['nombre_mascota']) ?> (<?= e($req['especie_mascota']) ?>)</strong>
                        <span><?= e(ucfirst(str_replace('_', ' ', (string)$req['estado']))) ?> · Pago: <?= e(ucfirst(str_replace('_', ' ', (string)$req['estado_pago']))) ?></span>
                    </div>
                    <div>
                        Profesional: <strong><?= e($req['proveedor_nombre']) ?></strong> (<?= e($req['titulo_profesional']) ?>) ·
                        Servicio: <?= e($req['servicio_solicitado']) ?> ·
                        Total pagado: <strong>RD$ <?= e(number_format((float)$req['monto_bruto_rd'], 2)) ?></strong>
                        <?php if (!empty($req['fecha_cita'])): ?>
                            · Fecha: <?= e($req['fecha_cita']) ?>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($req['reporte_veterinario']) || !empty($req['recomendaciones_veterinario'])): ?>
                        <div class="ap-vet-alert">
                            <strong>Reporte y recomendaciones del Dr. / Profesional (<?= e($req['proveedor_nombre']) ?>):</strong>
                            <?php if (!empty($req['reporte_veterinario'])): ?>
                                <p><?= nl2br(e($req['reporte_veterinario'])) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($req['recomendaciones_veterinario'])): ?>
                                <p><em>Recomendaciones:</em> <?= nl2br(e($req['recomendaciones_veterinario'])) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
