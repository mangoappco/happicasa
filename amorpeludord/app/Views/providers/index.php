<?php
declare(strict_types=1);
/** @var array $items */
/** @var int $totalItems */
/** @var array $categorias */
/** @var array $provincias */
/** @var array $municipios */
/** @var array $filters */

$hasActiveFilters = !empty($filters['q']) || !empty($filters['categoria_id']) || !empty($filters['provincia_id']) || !empty($filters['municipio_id']) || !empty($filters['especie']) || !empty($filters['disponible_hoy']);

$shortLabels = [
    'paseadores-de-perros'       => 'Paseadores',
    'cuidado-en-casa-dueno'      => 'Cuidado en casa',
    'hospedaje-casa-cuidador'    => 'Hospedaje',
    'estetica-grooming-domicilio'=> 'Estética',
    'veterinaria-a-domicilio'    => 'Veterinaria',
];
?>
<section class="ap-hero">
    <span class="ap-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">verified</span>
        República Dominicana · Proveedores Verificados
    </span>
    <h1 class="ap-hero__title">Cuidado profesional y confiable para tu mascota</h1>
    <p class="ap-hero__subtitle">
        Paseadores, cuidadores en casa, hospedaje, estética y veterinarios a domicilio con identidad verificada.
    </p>
</section>

<form id="catalogFilterForm" action="<?= e(url('catalogo')) ?>" method="GET" class="ap-funnel-form">
    <?php if (!empty($filters['categoria_id'])): ?>
        <input type="hidden" name="categoria" value="<?= (int)$filters['categoria_id'] ?>">
    <?php endif; ?>

    <!-- Bloque 2: Barra de búsqueda oficial Material Design 3 -->
    <div class="catalog-search-bar">
        <div class="catalog-search-box">
            <span class="material-symbols-rounded catalog-search-icon" aria-hidden="true">search</span>
            <input
                type="search"
                id="q"
                name="q"
                class="form-control catalog-search-input"
                value="<?= e($filters['q'] ?? '') ?>"
                placeholder="Buscar paseador, veterinario o sector..."
                aria-label="Buscar paseador, veterinario o sector"
            >
        </div>
        <button type="submit" class="btn btn-primary catalog-search-btn">Buscar</button>
    </div>

    <!-- Bloque 3: Categorías principales en 1 sola fila -->
    <div class="ap-category-strip" aria-label="Categorías de servicio">
        <a href="<?= e(url('catalogo')) ?>" class="ap-chip <?= empty($filters['categoria_id']) ? 'ap-chip--active' : '' ?>">
            <span class="material-symbols-rounded sm" aria-hidden="true">apps</span>
            <span>Todos</span>
        </a>
        <?php foreach ($categorias as $cat): ?>
            <?php
            $catId = (int)$cat['id'];
            $isActive = ((int)($filters['categoria_id'] ?? 0) === $catId);
            $chipText = $shortLabels[$cat['slug']] ?? $cat['nombre'];
            ?>
            <a href="<?= e(url('catalogo?categoria=' . $catId)) ?>"
               class="ap-chip <?= $isActive ? 'ap-chip--active' : '' ?>">
                <span class="material-symbols-rounded sm" aria-hidden="true"><?= e($cat['icono']) ?></span>
                <span><?= e($chipText) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Bloque 4: Refinadores secundarios en Grid de 4 columnas iguales -->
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

        <select id="especie" name="especie" class="form-control ap-secondary-control" data-auto-submit="1" aria-label="Especie">
            <option value="">Cualquier especie</option>
            <option value="perros" <?= (($filters['especie'] ?? '') === 'perros') ? 'selected' : '' ?>>Perros</option>
            <option value="gatos" <?= (($filters['especie'] ?? '') === 'gatos') ? 'selected' : '' ?>>Gatos</option>
            <option value="otros" <?= (($filters['especie'] ?? '') === 'otros') ? 'selected' : '' ?>>Exóticos / Aves</option>
        </select>

        <label class="ap-toggle-chip <?= !empty($filters['disponible_hoy']) ? 'is-active' : '' ?>">
            <input type="checkbox" class="filter-checkbox-input" name="disponible_hoy" value="1" data-auto-submit="1" <?= !empty($filters['disponible_hoy']) ? 'checked' : '' ?>>
            <span class="material-symbols-rounded sm" aria-hidden="true">event_available</span>
            <span>Disponible hoy</span>
        </label>
    </div>
</form>

<div class="catalog-header-bar">
    <span class="catalog-counter-text">
        <?= (int)$totalItems ?> <?= ((int)$totalItems === 1) ? 'proveedor verificado' : 'proveedores verificados' ?>
        <?php if ($hasActiveFilters): ?>
            · <a href="<?= e(url('catalogo')) ?>" class="filter-clear-link">Limpiar filtros</a>
        <?php endif; ?>
    </span>
    <a href="<?= e(url('soy-proveedor')) ?>" class="catalog-quick-offer">
        <span class="material-symbols-rounded sm" aria-hidden="true">add_circle</span>
        <span>Ofrecer mis servicios</span>
    </a>
</div>

<?php if (empty($items)): ?>
    <div class="ap-empty-state">
        <span class="material-symbols-rounded" aria-hidden="true">search_off</span>
        <h2>No encontramos proveedores con esos filtros</h2>
        <p>Intenta ampliar la provincia o limpiar los filtros de búsqueda.</p>
        <a href="<?= e(url('catalogo')) ?>" class="btn btn-primary btn-auto">Ver todos los proveedores</a>
    </div>
<?php else: ?>
    <div class="ap-providers-grid">
        <?php foreach ($items as $prov): ?>
            <?php
            $coverUrl = uploads_url($prov['foto_portada'] ?? '', 'general');
            $avatarUrl = avatar_url($prov['usuario_avatar'] ?? '');
            $rate = number_format((float)($prov['tarifa_desde_rd'] ?? 0), 0, '.', ',');
            $modalidadLabel = str_replace('_', ' ', (string)($prov['modalidad_tarifa'] ?? 'por visita'));
            ?>
            <a href="<?= e(url('proveedor/' . urlencode((string)$prov['slug']))) ?>" class="ap-provider-card">
                <div class="ap-provider-card__media">
                    <img src="<?= e($coverUrl) ?>" alt="<?= e($prov['titulo_profesional']) ?>" loading="lazy">
                    <?php if (!empty($prov['es_veterinario'])): ?>
                        <span class="ap-provider-card__badge-vet">
                            <span class="material-symbols-rounded sm" aria-hidden="true">medical_services</span>
                            Veterinario Verificado
                        </span>
                    <?php endif; ?>
                    <?php if (!empty($prov['disponible_hoy'])): ?>
                        <span class="ap-provider-card__badge-today">Disponible hoy</span>
                    <?php endif; ?>
                </div>

                <div class="ap-provider-card__body">
                    <div class="ap-provider-card__header">
                        <img src="<?= e($avatarUrl) ?>" alt="<?= e($prov['usuario_nombre']) ?>" class="ap-provider-card__avatar">
                        <div>
                            <h2 class="ap-provider-card__name"><?= e($prov['usuario_nombre']) ?></h2>
                            <p class="ap-provider-card__title"><?= e($prov['titulo_profesional']) ?></p>
                        </div>
                    </div>

                    <div class="ap-provider-card__meta">
                        <span class="material-symbols-rounded sm" aria-hidden="true">location_on</span>
                        <span><?= e($prov['municipio_nombre']) ?>, <?= e($prov['provincia_nombre']) ?></span>
                    </div>

                    <?php if (!empty($prov['servicios_nombres'])): ?>
                        <div class="ap-provider-card__services">
                            <?= e($prov['servicios_nombres']) ?>
                        </div>
                    <?php endif; ?>

                    <div class="ap-provider-card__footer">
                        <span class="ap-provider-card__price">Desde RD$ <?= e($rate) ?> / <?= e($modalidadLabel) ?></span>
                        <span class="ap-provider-card__verified">
                            <span class="material-symbols-rounded sm" aria-hidden="true">verified_user</span>
                            Cédula OK
                        </span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
