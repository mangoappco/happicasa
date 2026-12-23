<?php
declare(strict_types=1);
/** @var array $provider */
/** @var array $requests */
?>
<div class="ap-form-container">
    <section class="care-hero">
        <span class="care-hero__eyebrow">Panel del Profesional · Solicitudes Directas</span>
        <h1 class="care-hero__title"><?= e($provider['titulo_profesional']) ?></h1>
        <p class="care-hero__subtitle">Revisa solicitudes recibidas con pago adjunto, aprueba o rechaza, chatea cuando el pago esté confirmado y envía reportes al cliente.</p>
    </section>

    <section class="care-surface">
        <h2>Solicitudes Recibidas</h2>
        <?php if (empty($requests)): ?>
            <p>Aún no tienes solicitudes directas registradas.</p>
        <?php else: ?>
            <?php foreach ($requests as $req): ?>
                <?php $canChat = in_array($req['estado_pago'] ?? 'sin_pago', ['prepagado', 'pagado'], true); ?>
                <article class="care-pkg-option">
                    <div class="flex-between flex-wrap gap-sm">
                        <div>
                            <strong>#<?= (int)$req['id'] ?> · <?= e($req['nombre_solicitante']) ?> · <?= e($req['package_nombre']) ?></strong>
                            <div class="care-pkg-card__meta">
                                <?= e($req['municipio_nombre']) ?>, <?= e($req['provincia_nombre']) ?> ·
                                Pago neto (91%): <strong>RD$ <?= e(number_format((float)$req['pago_proveedor_rd'], 2, '.', ',')) ?></strong>
                            </div>
                        </div>
                        <div>
                            <span class="care-pkg-level">Decisión: <?= e(ucfirst((string)($req['decision_proveedor'] ?? 'pendiente'))) ?></span>
                            <span class="care-pkg-badge-gold">Pago: <?= e(ucfirst(str_replace('_', ' ', (string)($req['estado_pago'] ?? 'sin_pago')))) ?></span>
                        </div>
                    </div>

                    <p class="mt-8"><?= e($req['detalles_caso']) ?></p>

                    <?php if (!empty($req['comprobante_pago'])): ?>
                        <p>
                            <a href="<?= e(uploads_url($req['comprobante_pago'])) ?>" target="_blank" class="btn btn-secondary btn-sm btn-auto">Ver comprobante de pago adjunto</a>
                            <?php if (!empty($req['referencia_pago'])): ?>
                                · Ref: <code><?= e($req['referencia_pago']) ?></code>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>

                    <?php if (($req['decision_proveedor'] ?? 'pendiente') === 'pendiente'): ?>
                        <div class="care-hero__ctas mt-8">
                            <form action="<?= e(url('solicitud/' . (int)$req['id'] . '/decision')) ?>" method="POST">
                                <?= csrf_field() ?>
                                <input type="hidden" name="decision" value="aprobada">
                                <button type="submit" class="btn btn-primary btn-sm btn-auto">Aprobar Solicitud</button>
                            </form>
                            <form action="<?= e(url('solicitud/' . (int)$req['id'] . '/decision')) ?>" method="POST">
                                <?= csrf_field() ?>
                                <input type="hidden" name="decision" value="rechazada">
                                <button type="submit" class="btn btn-secondary btn-sm btn-auto">Rechazar Solicitud</button>
                            </form>
                        </div>
                    <?php endif; ?>

                    <div class="mt-8">
                        <?php if ($canChat): ?>
                            <a href="<?= e(url('solicitud/' . (int)$req['id'] . '/chat')) ?>" class="btn btn-primary btn-sm btn-auto">Abrir Chat con Cliente</a>
                        <?php else: ?>
                            <span class="care-pkg-card__meta">Chat bloqueado hasta confirmar el pago o pre-pago.</span>
                        <?php endif; ?>
                    </div>

                    <?php if (($req['decision_proveedor'] ?? '') === 'aprobada'): ?>
                        <form action="<?= e(url('solicitud/' . (int)$req['id'] . '/reporte')) ?>" method="POST" class="mt-16">
                            <?= csrf_field() ?>
                            <div class="care-form-grid">
                                <div class="form-group">
                                    <label class="form-label">Reporte de la atención</label>
                                    <textarea name="reporte_cuidado" class="form-control" rows="2" placeholder="Resumen del cuidado realizado..."><?= e($req['reporte_cuidado'] ?? '') ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Recomendaciones para el cliente</label>
                                    <textarea name="recomendaciones_cuidado" class="form-control" rows="2" placeholder="Indicaciones de seguimiento..."><?= e($req['recomendaciones_cuidado'] ?? '') ?></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-secondary btn-sm btn-auto">Guardar Reporte y Recomendaciones</button>
                        </form>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
