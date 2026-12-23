<?php
declare(strict_types=1);
/** @var array $reports */
/** @var array $provincias */
/** @var array $filters */

$estadoLabels = [
    'reportado'          => 'Reportado',
    'en_camino'          => 'Brigada en camino',
    'levantado_atendido' => 'Atendido / Levantado',
];
?>
<section class="ap-hero">
    <span class="ap-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">local_hospital</span>
        Respuesta Rápida · Vía Pública RD
    </span>
    <h1 class="ap-hero__title">Brigada de Levantamiento Vial</h1>
    <p class="ap-hero__subtitle">Reporta animales heridos o en riesgo en autopistas, avenidas y calles para coordinar rescate inmediato con organizaciones cercanas.</p>
</section>

<form id="catalogFilterForm" action="<?= e(url('brigada-vial')) ?>" method="GET" class="ap-funnel-form">
    <?php if (!empty($filters['estado'])): ?>
        <input type="hidden" name="estado" value="<?= e($filters['estado']) ?>">
    <?php endif; ?>

    <!-- Bloque 2: Barra de búsqueda oficial M3 -->
    <div class="catalog-search-bar">
        <div class="catalog-search-box">
            <span class="material-symbols-rounded catalog-search-icon" aria-hidden="true">search</span>
            <input type="search" id="q" name="q" class="form-control catalog-search-input" value="<?= e($filters['q'] ?? '') ?>" placeholder="Buscar avenida, autopista o situación..." aria-label="Buscar reporte vial">
        </div>
        <button type="submit" class="btn btn-primary catalog-search-btn">Buscar</button>
    </div>

    <!-- Bloque 3: Estados en 1 fila -->
    <div class="ap-category-strip" aria-label="Estado de reportes">
        <a href="<?= e(url('brigada-vial')) ?>" class="ap-chip <?= empty($filters['estado']) ? 'ap-chip--active' : '' ?>">
            <span class="material-symbols-rounded sm" aria-hidden="true">apps</span>
            <span>Todos</span>
        </a>
        <?php foreach ($estadoLabels as $k => $lbl): ?>
            <a href="<?= e(url('brigada-vial?estado=' . urlencode($k))) ?>" class="ap-chip <?= (($filters['estado'] ?? '') === $k) ? 'ap-chip--active' : '' ?>">
                <span><?= e($lbl) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Bloque 4: Filtro por provincia + botón para abrir formulario de reporte -->
    <div class="ap-secondary-filters">
        <select id="provincia" name="provincia" class="form-control ap-secondary-control" data-auto-submit="1" aria-label="Provincia">
            <option value="">Todas las provincias</option>
            <?php foreach ($provincias as $prov): ?>
                <option value="<?= e((string)$prov['id']) ?>" <?= ((int)($filters['provincia_id'] ?? 0) === (int)$prov['id']) ? 'selected' : '' ?>>
                    <?= e($prov['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="button" class="btn btn-accent ap-secondary-control" data-toggle-target="brigadaReportFormBox">
            <span class="material-symbols-rounded sm" aria-hidden="true">add_alert</span>
            <span>Reportar caso vial</span>
        </button>
    </div>
</form>

<section id="brigadaReportFormBox" class="ap-surface d-none">
    <h2>Nuevo Reporte de Emergencia Vial</h2>
    <form action="<?= e(url('brigada-vial')) ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="ap-filters__grid">
            <div class="form-group">
                <label for="bv_prov" class="form-label">Provincia *</label>
                <select id="bv_prov" name="provincia_id" class="form-control" data-geo-provincia="bv_muni" required>
                    <option value="">Selecciona provincia</option>
                    <?php foreach ($provincias as $prov): ?>
                        <option value="<?= e((string)$prov['id']) ?>"><?= e($prov['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="bv_muni" class="form-label">Municipio *</label>
                <select id="bv_muni" name="municipio_id" class="form-control" data-geo-municipio="bv_muni" required>
                    <option value="">Selecciona municipio</option>
                </select>
            </div>
            <div class="form-group">
                <label for="bv_esp" class="form-label">Especie *</label>
                <select id="bv_esp" name="especie" class="form-control" required>
                    <option value="perro">Perro</option>
                    <option value="gato">Gato</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="ubicacion_vial" class="form-label">Ubicación vial exacta / Punto de referencia *</label>
            <input type="text" id="ubicacion_vial" name="ubicacion_vial" class="form-control" required maxlength="255" placeholder="Ej. Autopista Duarte km 11, dirección Cibao">
        </div>
        <div class="form-group">
            <label for="descripcion_situacion" class="form-label">Descripción de la situación *</label>
            <textarea id="descripcion_situacion" name="descripcion_situacion" class="form-control" rows="3" required></textarea>
        </div>
        <div class="form-group">
            <label for="foto_reporte" class="form-label">Foto de referencia (opcional)</label>
            <input type="file" id="foto_reporte" name="foto_reporte" class="form-control" accept="image/jpeg,image/png,image/webp">
        </div>
        <button type="submit" class="btn btn-primary btn-auto">Enviar reporte vial</button>
    </form>
</section>

<?php if (empty($reports)): ?>
    <div class="ap-empty-state">
        <span class="material-symbols-rounded" aria-hidden="true">check_circle</span>
        <h2>No hay reportes viales en este filtro</h2>
    </div>
<?php else: ?>
    <div class="ap-providers-grid">
        <?php foreach ($reports as $rep): ?>
            <?php $repId = (int)$rep['id']; ?>
            <article class="ap-surface">
                <div class="flex-between">
                    <span class="ap-vial-status ap-vial-status--<?= e($rep['estado']) ?>">
                        <?= e($estadoLabels[$rep['estado']] ?? $rep['estado']) ?>
                    </span>
                    <span class="ap-org-type"><?= e(ucfirst((string)$rep['especie'])) ?></span>
                </div>
                <h3><?= e($rep['ubicacion_vial']) ?></h3>
                <div class="ap-provider-card__meta">
                    <span class="material-symbols-rounded sm" aria-hidden="true">location_on</span>
                    <span><?= e($rep['municipio_nombre']) ?>, <?= e($rep['provincia_nombre']) ?></span>
                </div>
                <p><?= e($rep['descripcion_situacion']) ?></p>
                <?php if (!empty($rep['organizacion_nombre'])): ?>
                    <p><strong>Atendido por:</strong> <?= e($rep['organizacion_nombre']) ?></p>
                <?php endif; ?>

                <?php if (is_authenticated() && $rep['estado'] !== 'levantado_atendido'): ?>
                    <form action="<?= e(url('brigada-vial/' . $repId . '/estado')) ?>" method="POST" class="ap-admin-actions">
                        <?= csrf_field() ?>
                        <?php if ($rep['estado'] === 'reportado'): ?>
                            <button type="submit" name="estado" value="en_camino" class="btn btn-secondary btn-auto btn-sm">Marcar en camino</button>
                        <?php endif; ?>
                        <button type="submit" name="estado" value="levantado_atendido" class="btn btn-primary btn-auto btn-sm">Marcar atendido</button>
                    </form>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
