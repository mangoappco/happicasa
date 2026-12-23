<?php
declare(strict_types=1);
/** @var array $profile */
/** @var bool $isOwn */
/** @var array $provincias */
/** @var array $municipios */
/** @var array $ideas */
/** @var array $collaborations */
/** @var array $stages */
/** @var array $intentions */
?>
<?php require APP_PATH . '/Views/partials/_back_button.php'; ?>

<div class="bi-detail-grid">
    <div class="bi-detail-main">
        <section class="bi-surface">
            <div class="bi-card__top">
                <span class="bi-badge bi-badge--cat">Miembro HappiCasaRD</span>
                <?php if (!empty($profile['verificado'])): ?>
                    <span class="bi-badge bi-badge--stage">Identidad Verificada</span>
                <?php endif; ?>
            </div>
            <div class="bi-profile-head">
                <img src="<?= e(avatar_url($profile['avatar'] ?? null)) ?>" alt="<?= e($profile['nombre']) ?>" class="avatar avatar-lg" data-fallback="avatar">
                <div>
                    <h1><?= e($profile['nombre']) ?></h1>
                    <p class="bi-card__desc">
                        <span class="material-symbols-rounded sm" aria-hidden="true">location_on</span>
                        <?= e($profile['municipio_nombre'] ?? 'Distrito Nacional') ?>, <?= e($profile['provincia_nombre'] ?? 'República Dominicana') ?>
                    </p>
                </div>
            </div>
            <?php if (!empty($profile['biografia'])): ?>
                <p><?= nl2br(e($profile['biografia'])) ?></p>
            <?php endif; ?>
            <?php if (!empty($profile['areas_interes'])): ?>
                <p><strong>Áreas de interés:</strong> <?= e($profile['areas_interes']) ?></p>
            <?php endif; ?>
            <?php if (!empty($profile['habilidades'])): ?>
                <p><strong>Habilidades / Conocimientos:</strong> <?= e($profile['habilidades']) ?></p>
            <?php endif; ?>
        </section>

        <section class="bi-surface">
            <h2>Ideas publicadas (<?= count($ideas) ?>)</h2>
            <?php if (empty($ideas)): ?>
                <p class="bi-card__desc">Aún no ha publicado ideas.</p>
            <?php else: ?>
                <div class="bi-collab-list">
                    <?php foreach ($ideas as $idea): ?>
                        <div class="bi-collab-item">
                            <span class="bi-badge bi-badge--cat"><?= e($idea['categoria_nombre']) ?></span>
                            <span class="bi-badge bi-badge--stage"><?= e($stages[$idea['estado_desarrollo']] ?? $idea['estado_desarrollo']) ?></span>
                            <h3><a href="<?= e(url('idea/' . $idea['slug'])) ?>"><?= e($idea['titulo']) ?></a></h3>
                            <p class="bi-card__desc"><?= e($idea['descripcion_general']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="bi-surface">
            <h2>Proyectos donde participa / colabora (<?= count($collaborations) ?>)</h2>
            <?php if (empty($collaborations)): ?>
                <p class="bi-card__desc">Sin colaboraciones registradas todavía.</p>
            <?php else: ?>
                <div class="bi-collab-list">
                    <?php foreach ($collaborations as $col): ?>
                        <div class="bi-collab-item">
                            <span class="bi-badge bi-badge--cat"><?= e($intentions[$col['intencion']] ?? $col['intencion']) ?></span>
                            <span class="bi-badge bi-badge--stage"><?= e($col['estado']) ?></span>
                            <p><a href="<?= e(url('idea/' . $col['idea_slug'])) ?>"><strong><?= e($col['idea_titulo']) ?></strong></a></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <?php if ($isOwn): ?>
        <aside class="bi-detail-side">
            <section class="bi-surface">
                <h2>Editar mi perfil</h2>
                <form action="<?= e(url('perfil')) ?>" method="POST" enctype="multipart/form-data" class="ap-form-stack">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="nombre" class="form-label">Nombre o marca *</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" value="<?= e($profile['nombre']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="provincia_id" class="form-label">Provincia</label>
                        <select id="provincia_id" name="provincia_id" class="form-control" data-geo-province="1" data-target-municipality="#municipio_id">
                            <?php foreach ($provincias as $prov): ?>
                                <option value="<?= e((string)$prov['id']) ?>" <?= ((int)($profile['provincia_id'] ?? 1) === (int)$prov['id']) ? 'selected' : '' ?>>
                                    <?= e($prov['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="municipio_id" class="form-label">Municipio</label>
                        <select id="municipio_id" name="municipio_id" class="form-control">
                            <?php foreach ($municipios as $mun): ?>
                                <option value="<?= e((string)$mun['id']) ?>" <?= ((int)($profile['municipio_id'] ?? 1) === (int)$mun['id']) ? 'selected' : '' ?>>
                                    <?= e($mun['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="areas_interes" class="form-label">Áreas de interés</label>
                        <input type="text" id="areas_interes" name="areas_interes" class="form-control" value="<?= e($profile['areas_interes'] ?? '') ?>" placeholder="Ej. Tecnología, Educación, Sostenibilidad">
                    </div>
                    <div class="form-group">
                        <label for="habilidades" class="form-label">Habilidades / Conocimientos</label>
                        <input type="text" id="habilidades" name="habilidades" class="form-control" value="<?= e($profile['habilidades'] ?? '') ?>" placeholder="Ej. Programación, Diseño, Finanzas">
                    </div>
                    <div class="form-group">
                        <label for="biografia" class="form-label">Presentación breve</label>
                        <textarea id="biografia" name="biografia" class="form-control" rows="3"><?= e($profile['biografia'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="avatar" class="form-label">Foto de perfil</label>
                        <input type="file" id="avatar" name="avatar" class="form-control" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Guardar cambios</button>
                </form>
            </section>
        </aside>
    <?php endif; ?>
</div>
