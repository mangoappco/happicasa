<?php
declare(strict_types=1);
/** @var array $provider */
/** @var array $requests */
?>
<div class="ap-form-container">
    <section class="ap-hero">
        <span class="ap-hero__eyebrow">Panel del Profesional · Solicitudes con Pago Adjunto</span>
        <h1 class="ap-hero__title"><?= e($provider['titulo_profesional']) ?></h1>
        <p class="ap-hero__subtitle">Gestiona las citas recibidas con pago adjunto y envía reportes y recomendaciones clínicas a cada cliente.</p>
    </section>

    <section class="ap-surface">
        <h2>Citas y Solicitudes Recibidas</h2>
        <?php if (empty($requests)): ?>
            <p>Aún no has recibido solicitudes de servicio.</p>
        <?php else: ?>
            <?php foreach ($requests as $req): ?>
                <article class="ap-split-box">
                    <div class="ap-split-row">
                        <strong>#<?= (int)$req['id'] ?> · <?= e($req['cliente_nombre']) ?> · Mascota: <?= e($req['nombre_mascota']) ?> (<?= e($req['especie_mascota']) ?>)</strong>
                        <span>Decisión: <?= e(ucfirst((string)$req['decision_proveedor'])) ?> · Pago: <?= e(ucfirst((string)$req['estado_pago'])) ?></span>
                    </div>
                    <div>
                        Servicio: <strong><?= e($req['servicio_solicitado']) ?></strong> ·
                        Neto proveedor (91%): <strong>RD$ <?= e(number_format((float)$req['pago_proveedor_91_rd'], 2)) ?></strong>
                        <?php if (!empty($req['referencia_pago'])): ?> · Ref: <code><?= e($req['referencia_pago']) ?></code><?php endif; ?>
                        <?php if (!empty($req['comprobante_pago'])): ?> · <a href="<?= e(uploads_url($req['comprobante_pago'])) ?>" target="_blank">Ver comprobante</a><?php endif; ?>
                    </div>
                    <p><?= e($req['detalles_caso']) ?></p>

                    <?php if ($req['decision_proveedor'] === 'pendiente'): ?>
                        <div class="ap-admin-actions">
                            <form action="<?= e(url('servicio/' . (int)$req['id'] . '/decision')) ?>" method="POST">
                                <?= csrf_field() ?>
                                <input type="hidden" name="decision" value="aprobada">
                                <button type="submit" class="btn btn-primary btn-sm">Aprobar Cita</button>
                            </form>
                            <form action="<?= e(url('servicio/' . (int)$req['id'] . '/decision')) ?>" method="POST">
                                <?= csrf_field() ?>
                                <input type="hidden" name="decision" value="rechazada">
                                <button type="submit" class="btn btn-secondary btn-sm">Rechazar Cita</button>
                            </form>
                        </div>
                    <?php endif; ?>

                    <?php if ($req['decision_proveedor'] === 'aprobada'): ?>
                        <form action="<?= e(url('servicio/' . (int)$req['id'] . '/reporte')) ?>" method="POST">
                            <?= csrf_field() ?>
                            <div class="ap-filters__grid">
                                <div class="form-group">
                                    <label class="form-label">Reporte médico / de servicio</label>
                                    <textarea name="reporte_veterinario" class="form-control" rows="2"><?= e($req['reporte_veterinario'] ?? '') ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Recomendaciones para el cliente</label>
                                    <textarea name="recomendaciones_veterinario" class="form-control" rows="2"><?= e($req['recomendaciones_veterinario'] ?? '') ?></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-secondary btn-sm">Guardar Reporte y Recomendaciones</button>
                        </form>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
