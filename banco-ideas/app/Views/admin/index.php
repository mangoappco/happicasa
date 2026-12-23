<?php
declare(strict_types=1);
/** @var array $ideas */
/** @var array $categories */
/** @var array $collaborations */
/** @var array $users */
/** @var array $reports */
/** @var array $metricsCategory */
/** @var array $metricsProvince */
/** @var array $stages */
/** @var array $intentions */
/** @var array $reportReasons */
?>
<section class="bi-hero">
    <span class="bi-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">admin_panel_settings</span>
        <span>Administración · Banco de Ideas RD</span>
    </span>
    <h1 class="bi-hero__title">Curaduría, Moderación, Colaboraciones y Métricas</h1>
</section>

<div class="grid-2 bi-admin-metrics">
    <section class="bi-surface">
        <h2>Métricas por Categoría</h2>
        <ul class="ap-simple-list">
            <?php foreach ($metricsCategory as $mc): ?>
                <li><strong><?= e($mc['nombre']) ?>:</strong> <?= (int)$mc['total_ideas'] ?> ideas (<?= (int)$mc['total_votos'] ?> apoyos)</li>
            <?php endforeach; ?>
        </ul>
    </section>
    <section class="bi-surface">
        <h2>Top Provincias con Ideas</h2>
        <ul class="ap-simple-list">
            <?php foreach ($metricsProvince as $mp): ?>
                <li><strong><?= e($mp['nombre']) ?>:</strong> <?= (int)$mp['total_ideas'] ?> ideas activas</li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>

<section class="bi-surface">
    <h2>Curaduría, Clasificación y Moderación de Ideas (<?= count($ideas) ?>)</h2>
    <div class="bi-collab-list">
        <?php foreach ($ideas as $idea): ?>
            <div class="bi-collab-item">
                <div class="bi-card__top">
                    <strong><a href="<?= e(url('idea/' . $idea['slug'])) ?>"><?= e($idea['titulo']) ?></a></strong>
                    <span>Estado: <strong><?= e($idea['estado_moderacion']) ?></strong> · <?= $idea['es_destacada'] ? 'Destacada' : 'Normal' ?></span>
                </div>
                <p class="bi-card__desc"><?= e($idea['autor_nombre']) ?> · <?= e($idea['categoria_nombre']) ?> · <?= e($idea['provincia_nombre']) ?></p>
                <div class="bi-collab-actions">
                    <form action="<?= e(url('admin/ideas/' . (int)$idea['id'] . '/destacar')) ?>" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline btn-sm"><?= $idea['es_destacada'] ? 'Quitar destacada' : 'Marcar destacada' ?></button>
                    </form>
                    <form action="<?= e(url('admin/ideas/' . (int)$idea['id'] . '/estado/aprobada')) ?>" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-primary btn-sm">Aprobar</button>
                    </form>
                    <form action="<?= e(url('admin/ideas/' . (int)$idea['id'] . '/estado/rechazada')) ?>" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline btn-sm">Rechazar</button>
                    </form>
                    <form action="<?= e(url('admin/ideas/' . (int)$idea['id'] . '/categoria')) ?>" method="POST" class="bi-inline-form">
                        <?= csrf_field() ?>
                        <select name="categoria_id" class="form-control bi-select-compact" aria-label="Clasificar categoría">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= e((string)$cat['id']) ?>" <?= ((int)$idea['categoria_id'] === (int)$cat['id']) ? 'selected' : '' ?>>
                                    <?= e($cat['codigo'] . '. ' . $cat['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-outline btn-sm">Reclasificar</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="bi-surface">
    <h2>Supervisión de Solicitudes de Colaboración (<?= count($collaborations) ?>)</h2>
    <?php if (empty($collaborations)): ?>
        <p class="bi-card__desc">No hay solicitudes de colaboración registradas.</p>
    <?php else: ?>
        <div class="bi-collab-list">
            <?php foreach ($collaborations as $col): ?>
                <div class="bi-collab-item">
                    <div class="bi-card__top">
                        <strong><a href="<?= e(url('idea/' . $col['idea_slug'])) ?>"><?= e($col['idea_titulo']) ?></a></strong>
                        <span class="bi-badge bi-badge--stage"><?= e($col['estado']) ?></span>
                    </div>
                    <p class="bi-card__desc">
                        <strong><?= e($col['solicitante_nombre']) ?></strong> (<?= e($intentions[$col['intencion']] ?? $col['intencion']) ?>): <?= e($col['mensaje']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="bi-surface">
    <h2>Denuncias Recibidas (<?= count($reports) ?>)</h2>
    <?php if (empty($reports)): ?>
        <p class="bi-card__desc">No hay denuncias registradas.</p>
    <?php else: ?>
        <div class="bi-collab-list">
            <?php foreach ($reports as $rep): ?>
                <div class="bi-collab-item">
                    <strong><?= e($rep['idea_titulo']) ?></strong> — <?= e($reportReasons[$rep['motivo']] ?? $rep['motivo']) ?> (<?= e($rep['estado']) ?>)
                    <p class="bi-card__desc">Reportado por <?= e($rep['reportante_nombre']) ?>: <?= e($rep['detalle']) ?></p>
                    <div class="bi-collab-actions">
                        <form action="<?= e(url('admin/denuncias/' . (int)$rep['id'] . '/estado/revisada')) ?>" method="POST">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-primary btn-sm">Marcar revisada</button>
                        </form>
                        <form action="<?= e(url('admin/denuncias/' . (int)$rep['id'] . '/estado/desestimada')) ?>" method="POST">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline btn-sm">Desestimar</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="bi-surface">
    <h2>Control de Cuentas de Participantes (<?= count($users) ?>)</h2>
    <div class="bi-collab-list">
        <?php foreach ($users as $usr): ?>
            <div class="bi-collab-item">
                <div class="bi-card__top">
                    <strong><a href="<?= e(url('miembro/' . (int)$usr['id'])) ?>"><?= e($usr['nombre']) ?></a></strong>
                    <span class="bi-badge bi-badge--stage"><?= e($usr['estado']) ?></span>
                </div>
                <p class="bi-card__desc"><?= e($usr['telefono']) ?> · <?= e($usr['provincia_nombre'] ?? 'RD') ?> · Rol: <?= e($usr['rol']) ?></p>
                <?php if ($usr['rol'] !== 'admin'): ?>
                    <div class="bi-collab-actions">
                        <?php if ($usr['estado'] === 'activo'): ?>
                            <form action="<?= e(url('admin/usuarios/' . (int)$usr['id'] . '/estado/suspendido')) ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline btn-sm">Suspender cuenta</button>
                            </form>
                        <?php else: ?>
                            <form action="<?= e(url('admin/usuarios/' . (int)$usr['id'] . '/estado/activo')) ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-primary btn-sm">Reactivar cuenta</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
