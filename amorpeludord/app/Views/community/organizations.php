<?php
declare(strict_types=1);
/** @var array $items */
/** @var array $provincias */
/** @var array $municipios */
/** @var array $filters */

$hasActiveFilters = !empty($filters['q']) || !empty($filters['tipo_org']) || !empty($filters['provincia_id']) || !empty($filters['municipio_id']);
$typeLabels = [
    'fundacion'               => 'Fundación',
    'refugio'                 => 'Refugio',
    'rescatista_independiente'=> 'Rescatista',
];
?>
<section class="ap-hero">
    <span class="ap-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">groups</span>
        República Dominicana · Red de Rescate
    </span>
    <h1 class="ap-hero__title">Organizaciones, Refugios y Rescatistas</h1>
    <p class="ap-hero__subtitle">Conecta con fundaciones, albergues y brigadas locales para apoyar rescates, hogares temporales y adopciones.</p>
</section>

<form id="catalogFilterForm" action="<?= e(url('organizaciones')) ?>" method="GET" class="ap-funnel-form">
    <?php if (!empty($filters['tipo_org'])): ?>
        <input type="hidden" name="tipo" value="<?= e($filters['tipo_org']) ?>">
    <?php endif; ?>

    <!-- Bloque 2: Barra de búsqueda oficial M3 -->
    <div class="catalog-search-bar">
        <div class="catalog-search-box">
            <span class="material-symbols-rounded catalog-search-icon" aria-hidden="true">search</span>
            <input type="search" id="q" name="q" class="form-control catalog-search-input" value="<?= e($filters['q'] ?? '') ?>" placeholder="Buscar fundación, refugio o sector..." aria-label="Buscar organización">
        </div>
        <button type="submit" class="btn btn-primary catalog-search-btn">Buscar</button>
    </div>

    <!-- Bloque 3: Tipo de organización en 1 fila -->
    <div class="ap-category-strip" aria-label="Tipo de organización">
        <a href="<?= e(url('organizaciones')) ?>" class="ap-chip <?= empty($filters['tipo_org']) ? 'ap-chip--active' : '' ?>">
            <span class="material-symbols-rounded sm" aria-hidden="true">apps</span>
            <span>Todas</span>
        </a>
        <?php foreach ($typeLabels as $k => $lbl): ?>
            <a href="<?= e(url('organizaciones?tipo=' . urlencode($k))) ?>" class="ap-chip <?= (($filters['tipo_org'] ?? '') === $k) ? 'ap-chip--active' : '' ?>">
                <span class="material-symbols-rounded sm" aria-hidden="true">volunteer_activism</span>
                <span><?= e($lbl) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Bloque 4: Filtros secundarios -->
    <div class="ap-secondary-filters">
        <select id="provincia" name="provincia" class="form-control ap-secondary-control" data-geo-provincia="municipio" aria-label="Provincia">
            <option value="">Todas las provincias</option>
            <?php foreach ($provincias as $prov): ?>
                <option value="<?= e((string)$prov['id']) ?>" <?= ((int)($filters['provincia_id'] ?? 0) === (int)$prov['id']) ? 'selected' : '' ?>>
                    <?= e($prov['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="municipio" name="municipio" class="form-control ap-secondary-control" data-geo-municipio="municipio" aria-label="Municipio">
            <option value="">Todos los municipios</option>
            <?php foreach ($municipios as $muni): ?>
                <option value="<?= e((string)$muni['id']) ?>" <?= ((int)($filters['municipio_id'] ?? 0) === (int)$muni['id']) ? 'selected' : '' ?>>
                    <?= e($muni['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</form>

<div class="catalog-header-bar">
    <span class="catalog-counter-text">
        <?= count($items) ?> <?= (count($items) === 1) ? 'organización activa' : 'organizaciones activas' ?>
        <?php if ($hasActiveFilters): ?>
            · <a href="<?= e(url('organizaciones')) ?>" class="filter-clear-link">Limpiar filtros</a>
        <?php endif; ?>
    </span>
    <a href="<?= e(url('organizaciones/registrar')) ?>" class="catalog-quick-offer">
        <span class="material-symbols-rounded sm" aria-hidden="true">add_circle</span>
        <span>Registrar organización</span>
    </a>
</div>

<?php if (empty($items)): ?>
    <div class="ap-empty-state">
        <span class="material-symbols-rounded" aria-hidden="true">groups</span>
        <h2>No encontramos organizaciones con esos filtros</h2>
        <a href="<?= e(url('organizaciones')) ?>" class="btn btn-primary btn-auto">Ver todas</a>
    </div>
<?php else: ?>
    <div class="ap-providers-grid">
        <?php foreach ($items as $org): ?>
            <article class="ap-provider-card">
                <div class="ap-provider-card__body">
                    <div class="flex-between">
                        <span class="ap-org-type"><?= e($typeLabels[$org['tipo_org']] ?? $org['tipo_org']) ?></span>
                        <?php if (!empty($org['verificada'])): ?>
                            <span class="ap-provider-card__verified">
                                <span class="material-symbols-rounded sm" aria-hidden="true">verified</span>
                                Verificada
                            </span>
                        <?php endif; ?>
                    </div>
                    <h2 class="ap-provider-card__name">
                        <a href="<?= e(url('organizacion/' . urlencode((string)$org['slug']))) ?>" class="ap-org-link">
                            <?= e($org['nombre_org']) ?>
                        </a>
                    </h2>
                    <div class="ap-provider-card__meta">
                        <span class="material-symbols-rounded sm" aria-hidden="true">location_on</span>
                        <span><?= e($org['municipio_nombre']) ?>, <?= e($org['provincia_nombre']) ?></span>
                    </div>
                    <p class="ap-provider-card__title"><?= e(mb_strimwidth((string)$org['descripcion'], 0, 120, '...')) ?></p>
                    <div class="ap-org-actions">
                        <a href="<?= e(url('organizacion/' . urlencode((string)$org['slug']))) ?>" class="btn btn-outline btn-auto btn-sm">Ver ficha</a>
                        <a href="<?= e(url('donaciones-centros?organizacion=' . (int)$org['id'])) ?>" class="btn btn-primary btn-auto btn-sm">Donar / Aportar</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
