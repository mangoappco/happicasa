<?php
declare(strict_types=1);
/** @var array $items */
/** @var array $packages */
/** @var array $provincias */
/** @var array $municipios */
/** @var array $filters */
?>
<section class="care-hero">
    <span class="care-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">verified_user</span>
        Directorio Verificado · CuidadoresRD
    </span>
    <h1 class="care-hero__title">Cuidadores, enfermeras y especialistas</h1>
    <p class="care-hero__subtitle">Filtra por nivel de atención, provincia y disponibilidad inmediata.</p>
</section>

<form id="catalogFilterForm" action="<?= e(url('proveedores')) ?>" method="GET" class="ap-funnel-form">
    <?php if (!empty($filters['package_id'])): ?>
        <input type="hidden" name="paquete" value="<?= (int)$filters['package_id'] ?>">
    <?php endif; ?>

    <div class="catalog-search-bar">
        <div class="catalog-search-box">
            <span class="material-symbols-rounded catalog-search-icon" aria-hidden="true">search</span>
            <input type="search" id="q" name="q" class="form-control catalog-search-input" value="<?= e($filters['q'] ?? '') ?>" placeholder="Buscar enfermera, especialidad o sector...">
        </div>
        <button type="submit" class="btn btn-primary catalog-search-btn">Buscar</button>
    </div>

    <div class="ap-category-strip" aria-label="Niveles de paquete">
        <a href="<?= e(url('proveedores')) ?>" class="ap-chip <?= empty($filters['package_id']) ? 'ap-chip--active' : '' ?>">
            <span>Todos los niveles</span>
        </a>
        <?php foreach ($packages as $pkg): ?>
            <?php $pid = (int)$pkg['id']; ?>
            <a href="<?= e(url('proveedores?paquete=' . $pid)) ?>" class="ap-chip <?= ((int)($filters['package_id'] ?? 0) === $pid) ? 'ap-chip--active' : '' ?>">
                <span class="material-symbols-rounded sm" aria-hidden="true"><?= e($pkg['icono']) ?></span>
                <span>Nivel <?= (int)$pkg['nivel'] ?> · <?= e($pkg['nombre']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="ap-secondary-filters">
        <select id="provincia" name="provincia" class="form-control ap-secondary-control" data-geo-provincia="municipio" aria-label="Provincia">
            <option value="">Todas las provincias</option>
            <?php foreach ($provincias as $p): ?>
                <option value="<?= (int)$p['id'] ?>" <?= ((int)($filters['provincia_id'] ?? 0) === (int)$p['id']) ? 'selected' : '' ?>>
                    <?= e($p['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="municipio" name="municipio" class="form-control ap-secondary-control" data-geo-municipio="municipio" aria-label="Municipio">
            <option value="">Todos los municipios</option>
            <?php foreach ($municipios as $m): ?>
                <option value="<?= (int)$m['id'] ?>" <?= ((int)($filters['municipio_id'] ?? 0) === (int)$m['id']) ? 'selected' : '' ?>>
                    <?= e($m['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label class="ap-toggle-chip <?= !empty($filters['disponible_hoy']) ? 'is-active' : '' ?>">
            <input type="checkbox" class="filter-checkbox-input" name="disponible_hoy" value="1" data-auto-submit="1" <?= !empty($filters['disponible_hoy']) ? 'checked' : '' ?>>
            <span class="material-symbols-rounded sm" aria-hidden="true">event_available</span>
            <span>Disponible hoy</span>
        </label>
    </div>
</form>

<div class="catalog-header-bar">
    <span class="catalog-counter-text"><?= count($items) ?> profesionales verificados</span>
    <a href="<?= e(url('registro-profesional')) ?>" class="catalog-quick-offer">
        <span class="material-symbols-rounded sm" aria-hidden="true">add_circle</span>
        <span>Únete al equipo</span>
    </a>
</div>

<?php if (empty($items)): ?>
    <div class="care-surface">
        <h2>No encontramos profesionales con esos filtros</h2>
        <a href="<?= e(url('proveedores')) ?>" class="btn btn-primary btn-auto">Ver todos</a>
    </div>
<?php else: ?>
    <div class="care-providers-grid">
        <?php foreach ($items as $pr): ?>
            <?php
            $minRate = number_format((float)($pr['tarifa_minima_rd'] ?? 1000), 0, '.', ',');
            $coverUrl = uploads_url($pr['foto_portada'] ?? '', 'general');
            $avatarUrl = avatar_url($pr['usuario_avatar'] ?? '');
            ?>
            <a href="<?= e(url('proveedor/' . urlencode((string)$pr['slug']))) ?>" class="care-pkg-card care-provider-card">
                <div class="care-provider-media">
                    <img src="<?= e($coverUrl) ?>" alt="<?= e($pr['titulo_profesional']) ?>" loading="lazy">
                </div>
                <div class="care-pkg-card__top">
                    <span class="care-pkg-level">
                        <span class="material-symbols-rounded sm" aria-hidden="true">verified_user</span>
                        Cédula OK
                    </span>
                    <?php if (!empty($pr['licencia_clinica_numero'])): ?>
                        <span class="care-pkg-badge-gold">Licencia Clínica</span>
                    <?php endif; ?>
                </div>
                <div class="care-provider-head">
                    <img src="<?= e($avatarUrl) ?>" alt="<?= e($pr['usuario_nombre']) ?>" class="avatar avatar-sm">
                    <div>
                        <h2 class="care-pkg-card__title"><?= e($pr['usuario_nombre']) ?></h2>
                        <p class="care-pkg-card__meta"><?= e($pr['especialidad_clinica']) ?> · <?= (int)$pr['anos_experiencia'] ?> años exp.</p>
                    </div>
                </div>
                <p class="care-pkg-card__meta">
                    <span class="material-symbols-rounded sm" aria-hidden="true">location_on</span>
                    <?= e($pr['municipio_nombre']) ?>, <?= e($pr['provincia_nombre']) ?>
                </p>
                <?php if (!empty($pr['paquetes_nombres'])): ?>
                    <p class="care-pkg-card__meta"><strong>Niveles:</strong> <?= e($pr['paquetes_nombres']) ?></p>
                <?php endif; ?>
                <div class="care-pkg-card__actions">
                    <span class="care-pkg-card__price">Desde RD$ <?= e($minRate) ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
