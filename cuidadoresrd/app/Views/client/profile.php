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
    <section class="care-hero">
        <span class="care-hero__eyebrow">
            <span class="material-symbols-rounded sm" aria-hidden="true">person</span>
            Perfil del Cliente · Historial y Reportes
        </span>
        <h1 class="care-hero__title">Hola, <?= e($user['nombre'] ?? 'Cliente') ?></h1>
        <p class="care-hero__subtitle">
            Consulta tus citas realizadas, el estado de tus pagos (9% / 91%), los reportes de atención y recomendaciones de quien te atendió.
        </p>
        <?php if (!empty($provider)): ?>
            <div class="care-hero__ctas">
                <a href="<?= e(url('panel-proveedor')) ?>" class="btn btn-secondary btn-auto">
                    <span class="material-symbols-rounded sm" aria-hidden="true">assignment_ind</span>
                    <span>Ir a Panel Profesional</span>
                </a>
            </div>
        <?php endif; ?>
    </section>

    <div class="care-kpi-row">
        <div class="care-kpi-box">
            <div>Citas / Solicitudes Realizadas</div>
            <div class="care-kpi-box__val"><?= (int)$totalCitas ?></div>
        </div>
        <div class="care-kpi-box">
            <div>Atenciones Completadas</div>
            <div class="care-kpi-box__val"><?= (int)$completadas ?></div>
        </div>
        <div class="care-kpi-box">
            <div>Reportes y Recomendaciones</div>
            <div class="care-kpi-box__val"><?= (int)$reportesCount ?></div>
        </div>
    </div>

    <section class="care-surface">
        <h2>Historial de Citas, Pagos y Reportes</h2>
        <?php if (empty($requests)): ?>
            <p>Aún no has realizado citas ni solicitudes. <a href="<?= e(url('solicitar')) ?>">Solicitar cuidador(a)</a>.</p>
        <?php else: ?>
            <?php foreach ($requests as $req): ?>
                <?php $canChat = in_array($req['estado_pago'] ?? 'sin_pago', ['prepagado', 'pagado'], true); ?>
                <article class="care-pkg-option">
                    <div class="flex-between flex-wrap gap-sm">
                        <div>
                            <strong>Solicitud #<?= (int)$req['id'] ?> · <?= e($req['package_nombre']) ?> (Nivel <?= (int)$req['package_nivel'] ?>)</strong>
                            <div class="care-pkg-card__meta">
                                Profesional: <strong><?= e($req['proveedor_nombre'] ?? 'Asignación administrativa') ?></strong>
                                · Fecha: <?= e(!empty($req['fecha_servicio']) ? $req['fecha_servicio'] : date('d/m/Y', strtotime((string)$req['creado_en']))) ?>
                            </div>
                        </div>
                        <div>
                            <span class="care-pkg-level">Estado: <?= e(ucfirst(str_replace('_', ' ', (string)$req['estado']))) ?></span>
                            <span class="care-pkg-badge-gold">Pago: <?= e(ucfirst(str_replace('_', ' ', (string)($req['estado_pago'] ?? 'sin_pago')))) ?></span>
                        </div>
                    </div>

                    <p class="mt-8">
                        <strong>Total familiar:</strong> RD$ <?= e(number_format((float)$req['pago_familia_rd'], 2, '.', ',')) ?>
                        (9% plataforma / 91% profesional)
                        <?php if (!empty($req['referencia_pago'])): ?>
                            · Ref. pago: <code><?= e($req['referencia_pago']) ?></code>
                        <?php endif; ?>
                    </p>

                    <?php if (!empty($req['reporte_cuidado']) || !empty($req['recomendaciones_cuidado'])): ?>
                        <div class="alert alert-info mt-8">
                            <div>
                                <strong>Reporte y recomendaciones de <?= e($req['proveedor_nombre'] ?? 'tu profesional') ?>:</strong>
                                <?php if (!empty($req['reporte_cuidado'])): ?>
                                    <p class="mb-4"><?= nl2br(e($req['reporte_cuidado'])) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($req['recomendaciones_cuidado'])): ?>
                                    <p class="mb-0"><em>Recomendaciones:</em> <?= nl2br(e($req['recomendaciones_cuidado'])) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mt-8">
                        <?php if ($canChat): ?>
                            <a href="<?= e(url('solicitud/' . (int)$req['id'] . '/chat')) ?>" class="btn btn-primary btn-sm btn-auto">
                                <span class="material-symbols-rounded sm" aria-hidden="true">chat</span>
                                <span>Abrir Chat Seguro</span>
                            </a>
                        <?php else: ?>
                            <span class="care-pkg-card__meta">
                                <span class="material-symbols-rounded sm" aria-hidden="true">lock</span>
                                Chat bloqueado hasta confirmar el pago o pre-pago de la reserva.
                            </span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
