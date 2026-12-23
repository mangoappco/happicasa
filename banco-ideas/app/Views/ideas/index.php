<?php
declare(strict_types=1);
/** @var array $categories */
/** @var array $provincias */
/** @var array $municipios */
/** @var array $featuredIdeas */
/** @var array $ideas */
/** @var array $stages */
/** @var array $filters */

$activeCat = (int)($filters['categoria_id'] ?? 0);
?>
<form id="catalogFilterForm" action="<?= e(url('ideas')) ?>" method="GET" class="ap-funnel-form">
    <?php if ($activeCat > 0): ?>
        <input type="hidden" name="categoria" value="<?= e((string)$activeCat) ?>">
    <?php endif; ?>

    <div class="catalog-search-bar">
        <div class="catalog-search-box">
            <span class="material-symbols-rounded catalog-search-icon" aria-hidden="true">search</span>
            <input type="search" id="q" name="q" class="form-control catalog-search-input" value="<?= e($filters['q'] ?? '') ?>" placeholder="Buscar ideas por título, problema o necesidad..." aria-label="Buscar ideas">
        </div>
        <button type="submit" class="btn btn-primary catalog-search-btn">Buscar</button>
    </div>

    <div class="ap-category-strip" aria-label="Categorías oficiales">
        <a href="<?= e(url('ideas')) ?>" class="ap-chip <?= $activeCat === 0 ? 'ap-chip--active' : '' ?>">
            <span>Todas las categorías</span>
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= e(url('ideas?categoria=' . (int)$cat['id'])) ?>" class="ap-chip <?= $activeCat === (int)$cat['id'] ? 'ap-chip--active' : '' ?>">
                <span class="material-symbols-rounded sm" aria-hidden="true"><?= e($cat['icono']) ?></span>
                <span><?= e($cat['nombre']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="ap-secondary-filters">
        <select id="provincia" name="provincia" class="form-control ap-secondary-control" data-auto-submit="1" aria-label="Provincia">
            <option value="">Todas las provincias</option>
            <?php foreach ($provincias as $prov): ?>
                <option value="<?= e((string)$prov['id']) ?>" <?= ((int)($filters['provincia_id'] ?? 0) === (int)$prov['id']) ? 'selected' : '' ?>>
                    <?= e($prov['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="estado" name="estado" class="form-control ap-secondary-control" data-auto-submit="1" aria-label="Estado de desarrollo">
            <option value="">Todos los estados</option>
            <?php foreach ($stages as $stKey => $stLabel): ?>
                <option value="<?= e($stKey) ?>" <?= (($filters['estado_desarrollo'] ?? '') === $stKey) ? 'selected' : '' ?>>
                    <?= e($stLabel) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="orden" name="orden" class="form-control ap-secondary-control" data-auto-submit="1" aria-label="Ordenar por">
            <option value="destacadas" <?= (($filters['orden'] ?? 'destacadas') === 'destacadas') ? 'selected' : '' ?>>Destacadas (curaduría híbrida)</option>
            <option value="apoyadas" <?= (($filters['orden'] ?? '') === 'apoyadas') ? 'selected' : '' ?>>Más apoyadas</option>
            <option value="recientes" <?= (($filters['orden'] ?? '') === 'recientes') ? 'selected' : '' ?>>Más recientes</option>
        </select>
    </div>
</form>

<?php if (!empty($featuredIdeas) && empty($filters['q']) && $activeCat === 0 && empty($filters['provincia_id']) && empty($filters['estado_desarrollo'])): ?>
    <section aria-labelledby="featuredHeading">
        <h2 id="featuredHeading" class="bi-section-heading">
            <span class="material-symbols-rounded" aria-hidden="true">star</span>
            <span>Ideas Destacadas de la Comunidad</span>
        </h2>
        <div class="bi-featured-strip">
            <?php foreach ($featuredIdeas as $fIdea): ?>
                <article class="bi-card bi-card--featured">
                    <a href="<?= e(url('idea/' . $fIdea['slug'])) ?>" class="bi-card__cover-wrap">
                        <img src="<?= e(uploads_url($fIdea['imagen_portada'] ?? '', 'general')) ?>" alt="<?= e($fIdea['titulo']) ?>" class="bi-card__cover" loading="lazy">
                    </a>
                    <div class="bi-card__top">
                        <span class="bi-badge bi-badge--cat">
                            <span class="material-symbols-rounded" aria-hidden="true"><?= e($fIdea['categoria_icono']) ?></span>
                            <span><?= e($fIdea['categoria_nombre']) ?></span>
                        </span>
                        <span class="bi-badge bi-badge--featured">
                            <span class="material-symbols-rounded" aria-hidden="true">verified</span>
                            <span>Destacada</span>
                        </span>
                    </div>
                    <h3 class="bi-card__title">
                        <a href="<?= e(url('idea/' . $fIdea['slug'])) ?>"><?= e($fIdea['titulo']) ?></a>
                    </h3>
                    <p class="bi-card__desc"><?= e($fIdea['descripcion_general']) ?></p>
                    <div class="bi-card__meta">
                        <span class="bi-card__meta-item">
                            <span class="material-symbols-rounded" aria-hidden="true">location_on</span>
                            <span><?= e($fIdea['provincia_nombre']) ?></span>
                        </span>
                        <span class="bi-card__meta-item">
                            <span class="material-symbols-rounded" aria-hidden="true">thumb_up</span>
                            <span><?= (int)$fIdea['votos_count'] ?> apoyos</span>
                        </span>
                        <span class="bi-card__meta-item">
                            <span class="material-symbols-rounded" aria-hidden="true">handshake</span>
                            <span><?= (int)$fIdea['colaboraciones_count'] ?> solicitudes</span>
                        </span>
                    </div>
                    <div class="bi-card__foot">
                        <span class="bi-badge bi-badge--stage"><?= e($stages[$fIdea['estado_desarrollo']] ?? $fIdea['estado_desarrollo']) ?></span>
                        <a href="<?= e(url('idea/' . $fIdea['slug'])) ?>" class="btn btn-primary btn-sm">Ver ficha</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<section aria-labelledby="catalogHeading">
    <h2 id="catalogHeading" class="bi-section-heading">
        <span class="material-symbols-rounded" aria-hidden="true">lightbulb</span>
        <span>Explorador de Ideas (<?= count($ideas) ?>)</span>
    </h2>

    <?php if (empty($ideas)): ?>
        <div class="ap-empty-state">
            <span class="material-symbols-rounded" aria-hidden="true">lightbulb</span>
            <h2>No encontramos ideas con esos filtros</h2>
            <p>Prueba ampliando la búsqueda o publica la primera iniciativa para tu comunidad.</p>
            <a href="<?= e(url('ideas')) ?>" class="btn btn-primary btn-auto">Ver todas las ideas</a>
        </div>
    <?php else: ?>
        <div class="grid-3">
            <?php foreach ($ideas as $idea): ?>
                <article class="bi-card">
                    <a href="<?= e(url('idea/' . $idea['slug'])) ?>" class="bi-card__cover-wrap">
                        <img src="<?= e(uploads_url($idea['imagen_portada'] ?? '', 'general')) ?>" alt="<?= e($idea['titulo']) ?>" class="bi-card__cover" loading="lazy">
                    </a>
                    <div class="bi-card__top">
                        <span class="bi-badge bi-badge--cat">
                            <span class="material-symbols-rounded" aria-hidden="true"><?= e($idea['categoria_icono']) ?></span>
                            <span><?= e($idea['categoria_nombre']) ?></span>
                        </span>
                        <span class="bi-badge bi-badge--privacy">
                            <span class="material-symbols-rounded" aria-hidden="true"><?= $idea['visibility_mode'] === 'resumen_publico' ? 'lock' : 'public' ?></span>
                            <span><?= $idea['visibility_mode'] === 'resumen_publico' ? 'Resumen protegido' : 'Abierta' ?></span>
                        </span>
                    </div>

                    <h3 class="bi-card__title">
                        <a href="<?= e(url('idea/' . $idea['slug'])) ?>"><?= e($idea['titulo']) ?></a>
                    </h3>
                    <p class="bi-card__desc"><?= e($idea['descripcion_general']) ?></p>

                    <div class="bi-card__meta">
                        <span class="bi-card__meta-item">
                            <span class="material-symbols-rounded" aria-hidden="true">person</span>
                            <span><?= e($idea['autor_nombre']) ?></span>
                        </span>
                        <span class="bi-card__meta-item">
                            <span class="material-symbols-rounded" aria-hidden="true">location_on</span>
                            <span><?= e($idea['municipio_nombre']) ?>, <?= e($idea['provincia_nombre']) ?></span>
                        </span>
                    </div>

                    <div class="bi-card__meta">
                        <span class="bi-card__meta-item">
                            <span class="material-symbols-rounded" aria-hidden="true">thumb_up</span>
                            <span><?= (int)$idea['votos_count'] ?> apoyos</span>
                        </span>
                        <span class="bi-card__meta-item">
                            <span class="material-symbols-rounded" aria-hidden="true">handshake</span>
                            <span><?= (int)$idea['colaboraciones_count'] ?> colaboraciones</span>
                        </span>
                    </div>

                    <div class="bi-card__foot">
                        <span class="bi-badge bi-badge--stage"><?= e($stages[$idea['estado_desarrollo']] ?? $idea['estado_desarrollo']) ?></span>
                        <a href="<?= e(url('idea/' . $idea['slug'])) ?>" class="btn btn-outline btn-sm">Explorar</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
