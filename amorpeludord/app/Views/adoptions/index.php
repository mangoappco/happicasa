<?php
declare(strict_types=1);
/** @var array $items */
/** @var int $totalItems */
/** @var array $provincias */
/** @var array $municipios */
/** @var array $filters */

$hasActiveFilters = !empty($filters['q']) || !empty($filters['especie']) || !empty($filters['tamano']) || !empty($filters['sexo']) || !empty($filters['provincia_id']) || !empty($filters['municipio_id']) || !empty($filters['vacunado']) || !empty($filters['esterilizado']);
?>
<section class="ap-hero">
    <span class="ap-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">favorite</span>
        República Dominicana · Adopción Responsable
    </span>
    <h1 class="ap-hero__title">Dales un hogar seguro para siempre</h1>
    <p class="ap-hero__subtitle">
        Conoce peludos en adopción con estado clínico transparente (vacunación, desparasitación y esterilización) y envía tu solicitud estructurada.
    </p>
</section>

<form id="catalogFilterForm" action="<?= e(url('adopciones')) ?>" method="GET" class="ap-funnel-form">
    <?php if (!empty($filters['especie'])): ?>
        <input type="hidden" name="especie" value="<?= e($filters['especie']) ?>">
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
                placeholder="Buscar por nombre, raza o carácter..."
                aria-label="Buscar por nombre, raza o carácter"
            >
        </div>
        <button type="submit" class="btn btn-primary catalog-search-btn">Buscar</button>
    </div>

    <!-- Bloque 3: Especies en 1 sola fila horizontal (sin duplicar en select) -->
    <div class="ap-category-strip" aria-label="Especies en adopción">
        <a href="<?= e(url('adopciones')) ?>" class="ap-chip <?= empty($filters['especie']) ? 'ap-chip--active' : '' ?>">
            <span class="material-symbols-rounded sm" aria-hidden="true">apps</span>
            <span>Todos</span>
        </a>
        <a href="<?= e(url('adopciones?especie=perro')) ?>" class="ap-chip <?= (($filters['especie'] ?? '') === 'perro') ? 'ap-chip--active' : '' ?>">
            <span class="material-symbols-rounded sm" aria-hidden="true">pets</span>
            <span>Perros</span>
        </a>
        <a href="<?= e(url('adopciones?especie=gato')) ?>" class="ap-chip <?= (($filters['especie'] ?? '') === 'gato') ? 'ap-chip--active' : '' ?>">
            <span class="material-symbols-rounded sm" aria-hidden="true">pets</span>
            <span>Gatos</span>
        </a>
        <a href="<?= e(url('adopciones?especie=otro')) ?>" class="ap-chip <?= (($filters['especie'] ?? '') === 'otro') ? 'ap-chip--active' : '' ?>">
            <span class="material-symbols-rounded sm" aria-hidden="true">cruelty_free</span>
            <span>Otros</span>
        </a>
    </div>

    <!-- Bloque 4: Refinadores secundarios alineados en Grid simétrico -->
    <div class="ap-secondary-filters ap-secondary-filters--5">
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

        <select id="tamano" name="tamano" class="form-control ap-secondary-control" data-auto-submit="1" aria-label="Tamaño">
            <option value="">Cualquier tamaño</option>
            <option value="pequeno" <?= (($filters['tamano'] ?? '') === 'pequeno') ? 'selected' : '' ?>>Pequeño</option>
            <option value="mediano" <?= (($filters['tamano'] ?? '') === 'mediano') ? 'selected' : '' ?>>Mediano</option>
            <option value="grande" <?= (($filters['tamano'] ?? '') === 'grande') ? 'selected' : '' ?>>Grande</option>
        </select>

        <label class="ap-toggle-chip <?= !empty($filters['vacunado']) ? 'is-active' : '' ?>">
            <input type="checkbox" class="filter-checkbox-input" name="vacunado" value="1" data-auto-submit="1" <?= !empty($filters['vacunado']) ? 'checked' : '' ?>>
            <span class="material-symbols-rounded sm" aria-hidden="true">vaccines</span>
            <span>Vacunado</span>
        </label>

        <label class="ap-toggle-chip <?= !empty($filters['esterilizado']) ? 'is-active' : '' ?>">
            <input type="checkbox" class="filter-checkbox-input" name="esterilizado" value="1" data-auto-submit="1" <?= !empty($filters['esterilizado']) ? 'checked' : '' ?>>
            <span class="material-symbols-rounded sm" aria-hidden="true">health_and_safety</span>
            <span>Esterilizado</span>
        </label>
    </div>
</form>

<div class="catalog-header-bar">
    <span class="catalog-counter-text">
        <?= (int)$totalItems ?> <?= ((int)$totalItems === 1) ? 'peludo en adopción' : 'peludos en adopción' ?>
        <?php if ($hasActiveFilters): ?>
            · <a href="<?= e(url('adopciones')) ?>" class="filter-clear-link">Limpiar filtros</a>
        <?php endif; ?>
    </span>
    <div class="ap-admin-actions">
        <?php if (is_authenticated()): ?>
            <a href="<?= e(url('adopciones/mis-solicitudes')) ?>" class="btn btn-secondary btn-auto btn-sm">
                <span class="material-symbols-rounded sm" aria-hidden="true">assignment</span>
                <span>Mis Solicitudes</span>
            </a>
        <?php endif; ?>
        <a href="<?= e(url('adopciones/publicar')) ?>" class="catalog-quick-offer">
            <span class="material-symbols-rounded sm" aria-hidden="true">add_circle</span>
            <span>Publicar en adopción</span>
        </a>
    </div>
</div>

<?php if (empty($items)): ?>
    <div class="ap-empty-state">
        <span class="material-symbols-rounded" aria-hidden="true">pets</span>
        <h2>No encontramos peludos con esos filtros</h2>
        <p>Prueba ampliando la provincia o limpiando los filtros actuales.</p>
        <a href="<?= e(url('adopciones')) ?>" class="btn btn-primary btn-auto">Ver todas las adopciones</a>
    </div>
<?php else: ?>
    <div class="ap-providers-grid">
        <?php foreach ($items as $pet): ?>
            <?php
            $fotoUrl = uploads_url($pet['foto_principal'] ?? '', 'general');
            $tamLabel = match ($pet['tamano'] ?? 'mediano') {
                'pequeno' => 'Pequeño',
                'grande'  => 'Grande',
                default   => 'Mediano',
            };
            ?>
            <a href="<?= e(url('adopcion/' . urlencode((string)$pet['slug']))) ?>" class="ap-provider-card">
                <div class="ap-provider-card__media">
                    <img src="<?= e($fotoUrl) ?>" alt="<?= e($pet['nombre_peludo']) ?>" loading="lazy">
                    <?php if (($pet['estado'] ?? '') === 'en_proceso'): ?>
                        <span class="ap-provider-card__badge-today">En proceso</span>
                    <?php else: ?>
                        <span class="ap-provider-card__badge-vet">Disponible</span>
                    <?php endif; ?>
                </div>

                <div class="ap-provider-card__body">
                    <div>
                        <h2 class="ap-provider-card__name"><?= e($pet['nombre_peludo']) ?></h2>
                        <p class="ap-provider-card__title">
                            <?= e(ucfirst((string)$pet['especie'])) ?> ·
                            <?= e(!empty($pet['raza']) ? $pet['raza'] : 'Mestizo') ?> ·
                            <?= e($pet['edad_aprox']) ?>
                        </p>
                    </div>

                    <div class="ap-provider-card__meta">
                        <span class="material-symbols-rounded sm" aria-hidden="true">location_on</span>
                        <span><?= e($pet['municipio_nombre']) ?>, <?= e($pet['provincia_nombre']) ?></span>
                    </div>

                    <div class="ap-clinical-badges">
                        <span class="ap-clinical-pill <?= !empty($pet['vacunado']) ? 'ap-clinical-pill--ok' : '' ?>">
                            <span class="material-symbols-rounded sm" aria-hidden="true">vaccines</span>
                            <?= !empty($pet['vacunado']) ? 'Vacunado' : 'Sin vacunas' ?>
                        </span>
                        <span class="ap-clinical-pill <?= !empty($pet['esterilizado']) ? 'ap-clinical-pill--ok' : '' ?>">
                            <span class="material-symbols-rounded sm" aria-hidden="true">health_and_safety</span>
                            <?= !empty($pet['esterilizado']) ? 'Esterilizado' : 'No esterilizado' ?>
                        </span>
                    </div>

                    <div class="ap-provider-card__footer">
                        <span class="ap-provider-card__price">Tamaño <?= e($tamLabel) ?> · <?= e(ucfirst((string)$pet['sexo'])) ?></span>
                        <span class="ap-provider-card__verified">
                            <span class="material-symbols-rounded sm" aria-hidden="true">volunteer_activism</span>
                            Adoptar
                        </span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
