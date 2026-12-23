<?php
declare(strict_types=1);
/** @var array $sent */
/** @var array $received */
?>
<section class="ap-hero">
    <span class="ap-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">assignment</span>
        Seguimiento de Adopciones
    </span>
    <h1 class="ap-hero__title">Mis Solicitudes de Adopción</h1>
    <p class="ap-hero__subtitle">Gestiona tanto las solicitudes que enviaste como las postulaciones recibidas en tus publicaciones.</p>
</section>

<div class="ap-requests-grid">
    <section>
        <h2>Solicitudes recibidas (<?= count($received) ?>)</h2>
        <?php if (empty($received)): ?>
            <div class="ap-surface">
                <p>No has recibido postulaciones para mascotas publicadas por ti todavía.</p>
            </div>
        <?php else: ?>
            <?php foreach ($received as $req): ?>
                <?php $reqId = (int)$req['id']; ?>
                <article class="ap-surface">
                    <div class="flex-between">
                        <strong><?= e($req['nombre_peludo']) ?></strong>
                        <span class="ap-req-status ap-req-status--<?= e($req['estado']) ?>">
                            <?= e(ucfirst(str_replace('_', ' ', (string)$req['estado']))) ?>
                        </span>
                    </div>
                    <p>
                        <strong>Postulante:</strong> <?= e($req['solicitante_nombre']) ?> (<?= e($req['solicitante_telefono']) ?>)<br>
                        <strong>Vivienda:</strong> <?= e(str_replace('_', ' ', (string)$req['tipo_vivienda'])) ?> ·
                        <?= !empty($req['tiene_patio_cerrado']) ? 'Con patio cerrado' : 'Sin patio cerrado' ?>
                    </p>
                    <p><strong>Experiencia:</strong> <?= e($req['experiencia_previa']) ?></p>
                    <p><strong>Motivo:</strong> <?= e($req['motivo_adopcion']) ?></p>

                    <?php if (in_array($req['estado'], ['pendiente', 'en_revision'], true)): ?>
                        <form action="<?= e(url('adopciones/solicitudes/' . $reqId . '/estado')) ?>" method="POST">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label for="nota_<?= $reqId ?>" class="form-label">Nota para el postulante (opcional)</label>
                                <input type="text" id="nota_<?= $reqId ?>" name="notas_evaluador" class="form-control" placeholder="Ej. Coordinamos visita por WhatsApp">
                            </div>
                            <div class="ap-admin-actions">
                                <button type="submit" name="estado" value="en_revision" class="btn btn-secondary btn-auto btn-sm">En revisión</button>
                                <button type="submit" name="estado" value="aprobada" class="btn btn-primary btn-auto btn-sm">Aprobar adopción</button>
                                <button type="submit" name="estado" value="rechazada" class="btn btn-secondary btn-auto btn-sm">Rechazar</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <section>
        <h2>Solicitudes enviadas (<?= count($sent) ?>)</h2>
        <?php if (empty($sent)): ?>
            <div class="ap-surface">
                <p>Aún no has enviado solicitudes de adopción.</p>
                <a href="<?= e(url('adopciones')) ?>" class="btn btn-primary btn-auto btn-sm">Explorar peludos</a>
            </div>
        <?php else: ?>
            <?php foreach ($sent as $req): ?>
                <article class="ap-surface">
                    <div class="flex-between">
                        <a href="<?= e(url('adopcion/' . urlencode((string)$req['publicacion_slug']))) ?>">
                            <strong><?= e($req['nombre_peludo']) ?></strong>
                        </a>
                        <span class="ap-req-status ap-req-status--<?= e($req['estado']) ?>">
                            <?= e(ucfirst(str_replace('_', ' ', (string)$req['estado']))) ?>
                        </span>
                    </div>
                    <p>
                        <strong>Publicador:</strong> <?= e($req['publicador_nombre']) ?> (<?= e($req['publicador_telefono']) ?>)<br>
                        <strong>Vivienda declarada:</strong> <?= e(str_replace('_', ' ', (string)$req['tipo_vivienda'])) ?>
                    </p>
                    <?php if (!empty($req['notas_evaluador'])): ?>
                        <p><strong>Respuesta:</strong> <?= e($req['notas_evaluador']) ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
