<?php
declare(strict_types=1);
/** @var array $categories */
/** @var array $specialists */
/** @var array $insumos */
/** @var array $provincias */
/** @var array $filters */

$activeCat = (string)($filters['categoria'] ?? '');
$activeProv = (int)($filters['provincia_id'] ?? 0);
$solo247 = !empty($filters['solo_24_7']);

$insumoTypeLabels = [
    'ataud_pintado'      => 'Ataúd Pintado a Mano',
    'ataud_ecologico'    => 'Ataúd Ecológico / Madera Noble',
    'urna_biodegradable' => 'Urna Biodegradable',
    'urna_artesanal'     => 'Urna Artesanal',
    'montaje_velacion'   => 'Montaje en el Hogar',
];
?>
<section class="care-legacy-banner">
    <span class="care-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">candle</span>
        Nivel 5 · Directorio Especializado de Acompañamiento y Servicios Fúnebres
    </span>
    <h1 class="care-hero__title">Homenajes de Vida · Acompañamiento Respetuoso y Ágil</h1>
    <p class="care-hero__subtitle">
        Conecta directamente con tanatólogos certificados, transporte fúnebre 24/7, gestores de trámites legales, coordinadores de ceremonia, psicólogos de duelo y talleres locales en República Dominicana.
    </p>
    <div class="care-legacy-actions">
        <a href="<?= e(url('homenajes-de-vida/disenar')) ?>" class="btn btn-primary btn-auto">
            <span class="material-symbols-rounded sm" aria-hidden="true">palette</span>
            <span>Diseña la despedida a su medida</span>
        </a>
        <a href="<?= e(url('homenajes-de-vida/conmemoraciones')) ?>" class="btn btn-outline btn-auto">
            <span class="material-symbols-rounded sm" aria-hidden="true">event_repeat</span>
            <span>Organizar conmemoración</span>
        </a>
        <a href="<?= e(url('registro-profesional')) ?>" class="btn btn-secondary btn-auto">
            <span class="material-symbols-rounded sm" aria-hidden="true">person_add</span>
            <span>Unirme como especialista Nivel 5</span>
        </a>
    </div>
</section>

<section aria-label="Filtrar especialistas Nivel 5" class="ap-funnel-form">
    <form action="<?= e(url('homenajes-de-vida')) ?>" method="GET">
        <div class="ap-category-strip">
            <a href="<?= e(url('homenajes-de-vida')) ?>" class="ap-chip <?= $activeCat === '' ? 'ap-chip--active' : '' ?>">
                <span class="material-symbols-rounded sm" aria-hidden="true">apps</span>
                <span>Todas</span>
            </a>
            <?php foreach ($categories as $catKey => $catMeta): ?>
                <a href="<?= e(url('homenajes-de-vida?categoria=' . urlencode($catKey) . ($activeProv > 0 ? '&provincia_id=' . $activeProv : '') . ($solo247 ? '&solo_24_7=1' : ''))) ?>"
                   class="ap-chip <?= $activeCat === $catKey ? 'ap-chip--active' : '' ?>">
                    <span class="material-symbols-rounded sm" aria-hidden="true"><?= e($catMeta['icon']) ?></span>
                    <span><?= e($catMeta['short']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="ap-secondary-filters">
            <select name="provincia_id" class="form-control ap-secondary-control" aria-label="Filtrar por provincia">
                <option value="">Todas las provincias</option>
                <?php foreach ($provincias as $p): ?>
                    <option value="<?= (int)$p['id'] ?>" <?= $activeProv === (int)$p['id'] ? 'selected' : '' ?>>
                        <?= e($p['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if ($activeCat !== ''): ?>
                <input type="hidden" name="categoria" value="<?= e($activeCat) ?>">
            <?php endif; ?>
            <label class="ap-checkbox-inline">
                <input type="checkbox" name="solo_24_7" value="1" <?= $solo247 ? 'checked' : '' ?>>
                <span>Atención 24/7</span>
            </label>
            <button type="submit" class="btn btn-primary btn-auto btn-sm">Filtrar</button>
        </div>
    </form>
</section>

<section aria-labelledby="specHeading">
    <div class="flex-between mb-16">
        <h2 id="specHeading" class="care-section-title">Especialistas y Aliados Verificados (<?= count($specialists) ?>)</h2>
    </div>

    <?php if (empty($specialists)): ?>
        <div class="care-surface">
            <p class="care-pkg-card__meta">No hay especialistas registrados con ese filtro en este momento. Puedes limpiar los filtros o diseñar la despedida para que nuestro equipo coordine en tu provincia.</p>
            <div class="care-legacy-actions">
                <a href="<?= e(url('homenajes-de-vida')) ?>" class="btn btn-outline btn-auto btn-sm">Ver todos los especialistas</a>
                <a href="<?= e(url('homenajes-de-vida/disenar')) ?>" class="btn btn-primary btn-auto btn-sm">Diseñar despedida</a>
            </div>
        </div>
    <?php else: ?>
        <div class="care-providers-grid">
            <?php foreach ($specialists as $sp): ?>
                <?php
                $catKey = (string)($sp['categoria_nivel5'] ?? '');
                $catInfo = $categories[$catKey] ?? ['short' => 'Especialista Nivel 5', 'icon' => 'verified_user'];
                $initials = strtoupper(substr((string)($sp['usuario_nombre'] ?? 'H'), 0, 2));
                ?>
                <article class="care-provider-card">
                    <?php if (!empty($sp['foto_portada'])): ?>
                        <div class="care-provider-cover-wrap">
                            <img src="<?= e(uploads_url($sp['foto_portada'], 'general')) ?>" alt="<?= e($sp['usuario_nombre']) ?>" class="care-provider-cover" loading="lazy">
                        </div>
                    <?php endif; ?>
                    <div class="care-provider-card__head">
                        <?php if (!empty($sp['usuario_avatar'])): ?>
                            <img src="<?= e(avatar_url($sp['usuario_avatar'])) ?>" alt="<?= e($sp['usuario_nombre']) ?>" class="care-provider-avatar-img" loading="lazy">
                        <?php else: ?>
                            <div class="care-provider-avatar-initials" aria-hidden="true"><?= e($initials) ?></div>
                        <?php endif; ?>
                        <div>
                            <span class="care-pkg-level">
                                <span class="material-symbols-rounded sm" aria-hidden="true"><?= e($catInfo['icon']) ?></span>
                                <?= e($catInfo['short']) ?>
                            </span>
                            <?php if (!empty($sp['disponible_24_7'])): ?>
                                <span class="care-badge-247">24/7</span>
                            <?php endif; ?>
                            <h3 class="care-provider-card__name"><?= e($sp['usuario_nombre']) ?></h3>
                            <div class="care-pkg-card__meta">
                                <?= e($sp['municipio_nombre']) ?>, <?= e($sp['provincia_nombre']) ?> · <?= (int)$sp['anos_experiencia'] ?> años exp.
                            </div>
                        </div>
                    </div>

                    <p class="care-provider-card__bio"><?= e($sp['biografia']) ?></p>

                    <div class="care-provider-card__foot">
                        <div class="care-pkg-card__meta">
                            Ref. desde <strong>RD$ <?= e(number_format((float)$sp['tarifa_referencial_rd'], 0, '.', ',')) ?></strong>
                        </div>
                        <div class="care-legacy-inline-btns">
                            <a href="<?= e(url('proveedor/' . $sp['slug'])) ?>" class="btn btn-outline btn-auto btn-sm">Ver perfil</a>
                            <a href="<?= e(url('homenajes-de-vida/disenar')) ?>" class="btn btn-primary btn-auto btn-sm">Incluir en despedida</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="care-section-spaced" aria-labelledby="insumosHeading">
    <div class="flex-between mb-16">
        <div>
            <h2 id="insumosHeading" class="care-section-title">Ataúdes y Urnas Personalizadas · Catálogo Base + Pedido Especial</h2>
            <p class="care-pkg-card__meta">Piezas listas para entrega inmediata por provincia y opción de intervención artística pintada a mano por artistas dominicanos.</p>
        </div>
    </div>

    <div class="care-insumos-grid">
        <?php foreach ($insumos as $ins): ?>
            <article class="care-surface care-insumo-card">
                <div class="flex-between">
                    <span class="care-pkg-level"><?= e($insumoTypeLabels[$ins['tipo']] ?? 'Insumo Nivel 5') ?></span>
                    <?php if (!empty($ins['entrega_inmediata'])): ?>
                        <span class="care-badge-immediate">Entrega inmediata</span>
                    <?php endif; ?>
                </div>
                <h3 class="care-insumo-card__title"><?= e($ins['titulo']) ?></h3>
                <p class="care-pkg-card__meta"><?= e($ins['descripcion']) ?></p>
                <?php if (!empty($ins['tematica_ejemplo'])): ?>
                    <p class="care-insumo-card__theme">
                        <strong>Personalización:</strong> <?= e($ins['tematica_ejemplo']) ?>
                    </p>
                <?php endif; ?>
                <div class="care-provider-card__foot">
                    <div class="care-pkg-card__meta">
                        <?= !empty($ins['provincia_nombre']) ? e($ins['provincia_nombre']) . ' · ' : 'Todo el país · ' ?>
                        <strong>RD$ <?= e(number_format((float)$ins['precio_referencial_rd'], 0, '.', ',')) ?></strong>
                    </div>
                    <a href="<?= e(url('homenajes-de-vida/disenar?insumo_id=' . (int)$ins['id'])) ?>" class="btn btn-outline btn-auto btn-sm">
                        Elegir y personalizar
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
