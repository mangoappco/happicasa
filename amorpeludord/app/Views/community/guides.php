<?php
declare(strict_types=1);
/** @var array $guides */
/** @var array $filters */

$temas = [
    'primeros_auxilios'    => 'Primeros auxilios',
    'vacunacion'           => 'Vacunación',
    'nutricion'            => 'Nutrición',
    'tenencia_responsable' => 'Tenencia responsable',
];
?>
<section class="ap-hero">
    <span class="ap-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">menu_book</span>
        Educación Veterinaria RD
    </span>
    <h1 class="ap-hero__title">Guías de Cuidados y Bienestar Animal</h1>
    <p class="ap-hero__subtitle">Protocolos prácticos redactados para el clima y contexto de República Dominicana.</p>
</section>

<form id="catalogFilterForm" action="<?= e(url('cuidados')) ?>" method="GET" class="ap-funnel-form">
    <?php if (!empty($filters['tema'])): ?>
        <input type="hidden" name="tema" value="<?= e($filters['tema']) ?>">
    <?php endif; ?>

    <!-- Bloque 2: Barra de búsqueda oficial M3 -->
    <div class="catalog-search-bar">
        <div class="catalog-search-box">
            <span class="material-symbols-rounded catalog-search-icon" aria-hidden="true">search</span>
            <input type="search" id="q" name="q" class="form-control catalog-search-input" value="<?= e($filters['q'] ?? '') ?>" placeholder="Buscar guía por tema, vacuna o síntoma..." aria-label="Buscar guía">
        </div>
        <button type="submit" class="btn btn-primary catalog-search-btn">Buscar</button>
    </div>

    <!-- Bloque 3: Temas en 1 fila -->
    <div class="ap-category-strip" aria-label="Temas de cuidado">
        <a href="<?= e(url('cuidados')) ?>" class="ap-chip <?= empty($filters['tema']) ? 'ap-chip--active' : '' ?>">
            <span>Todos los temas</span>
        </a>
        <?php foreach ($temas as $k => $lbl): ?>
            <a href="<?= e(url('cuidados?tema=' . urlencode($k))) ?>" class="ap-chip <?= (($filters['tema'] ?? '') === $k) ? 'ap-chip--active' : '' ?>">
                <span><?= e($lbl) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Bloque 4: Filtro por especie -->
    <div class="ap-secondary-filters">
        <select id="especie" name="especie" class="form-control ap-secondary-control" data-auto-submit="1" aria-label="Especie">
            <option value="">Todas las especies</option>
            <option value="perro" <?= (($filters['especie'] ?? '') === 'perro') ? 'selected' : '' ?>>Perros</option>
            <option value="gato" <?= (($filters['especie'] ?? '') === 'gato') ? 'selected' : '' ?>>Gatos</option>
            <option value="general" <?= (($filters['especie'] ?? '') === 'general') ? 'selected' : '' ?>>General</option>
        </select>
    </div>
</form>

<?php if (empty($guides)): ?>
    <div class="ap-empty-state">
        <span class="material-symbols-rounded" aria-hidden="true">menu_book</span>
        <h2>No encontramos guías con ese criterio</h2>
        <a href="<?= e(url('cuidados')) ?>" class="btn btn-primary btn-auto">Ver todas las guías</a>
    </div>
<?php else: ?>
    <div class="ap-providers-grid">
        <?php foreach ($guides as $g): ?>
            <a href="<?= e(url('cuidado/' . urlencode((string)$g['slug']))) ?>" class="ap-provider-card">
                <div class="ap-provider-card__body">
                    <div class="flex-between">
                        <span class="ap-org-type"><?= e($temas[$g['tema']] ?? $g['tema']) ?></span>
                        <span class="ap-clinical-pill"><?= e(ucfirst((string)$g['especie'])) ?></span>
                    </div>
                    <h2 class="ap-provider-card__name"><?= e($g['titulo']) ?></h2>
                    <p class="ap-provider-card__title"><?= e($g['resumen']) ?></p>
                    <div class="ap-provider-card__footer">
                        <span class="ap-provider-card__meta">Por <?= e($g['autor_nombre']) ?></span>
                        <span class="ap-provider-card__verified">Leer guía</span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
