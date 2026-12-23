<?php
declare(strict_types=1);
/** @var array $provincias */
/** @var array $municipios */
/** @var array $user */
/** @var bool $hasCareHistory */
/** @var array $insumos */
/** @var array $categories */
/** @var int $selectedInsumo */

$estilos = [
    'intima_hogar' => [
        'titulo' => 'Ceremonia Íntima en el Hogar',
        'icon'   => 'home',
        'desc'   => 'Montaje cálido en casa con iluminación suave, flores naturales, sillas y coordinación completa sin salir de su entorno familiar.',
    ],
    'naturaleza_espacio' => [
        'titulo' => 'Despedida en la Naturaleza / Espacio Significativo',
        'icon'   => 'park',
        'desc'   => 'Ceremonias al aire libre (jardín, campo, playa o finca familiar) con permisos y logística resueltos.',
    ],
    'celebracion_vida' => [
        'titulo' => 'Celebración de Vida (Tributo Personalizado)',
        'icon'   => 'music_note',
        'desc'   => 'Encuentro enfocado en su historia, música favorita, fotografías, proyección de recuerdos y palabras guiadas por un maestro de ceremonia.',
    ],
    'tradicional_espiritual' => [
        'titulo' => 'Despedida Tradicional o Espiritual',
        'icon'   => 'candle',
        'desc'   => 'Acompañamiento religioso o espiritual adaptado respetuosamente a las creencias y ritos de la familia.',
    ],
];
?>
<div class="care-back-bar">
    <a href="<?= e(url('homenajes-de-vida')) ?>" class="btn btn-outline btn-auto btn-sm">
        <span class="material-symbols-rounded sm" aria-hidden="true">arrow_back</span>
        <span>Volver al Directorio de Homenajes</span>
    </a>
</div>

<section class="care-legacy-banner">
    <span class="care-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">palette</span>
        Experiencia Familiar · Homenajes de Vida
    </span>
    <h1 class="care-hero__title">Diseña la despedida a su medida</h1>
    <p class="care-hero__subtitle">
        Arma paso a paso el homenaje según la personalidad, valores y deseos de tu ser querido. Las familias con historial activo o previo en CuidadoresRD reciben <strong>15% de descuento preferencial</strong>.
    </p>
</section>

<form id="legacyDesignerForm" action="<?= e(url('homenajes-de-vida/disenar')) ?>" method="POST" class="care-designer-layout">
    <?= csrf_field() ?>

    <div class="care-designer-steps">
        <section class="care-surface">
            <h2>1. Estilo de despedida (el ambiente)</h2>
            <div class="care-style-grid">
                <?php foreach ($estilos as $eKey => $eInfo): ?>
                    <label class="care-style-option">
                        <input type="radio" name="estilo_despedida" value="<?= e($eKey) ?>" <?= $eKey === 'intima_hogar' ? 'checked' : '' ?>>
                        <div class="care-style-option__body">
                            <div class="care-style-option__head">
                                <span class="material-symbols-rounded sm" aria-hidden="true"><?= e($eInfo['icon']) ?></span>
                                <strong><?= e($eInfo['titulo']) ?></strong>
                            </div>
                            <p class="care-pkg-card__meta"><?= e($eInfo['desc']) ?></p>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="care-surface">
            <h2>2. Ataúdes y urnas personalizadas (el sello distintivo)</h2>
            <p class="care-pkg-card__meta">Elige una pieza base disponible por provincia o solicita una intervención artística pintada a mano.</p>

            <div class="form-group">
                <label for="insumo_id" class="form-label">Catálogo base / pedido especial</label>
                <select id="insumo_id" name="insumo_id" class="form-control">
                    <option value="0" data-price="0">Solo coordinación y equipo (sin ataúd/urna)</option>
                    <?php foreach ($insumos as $ins): ?>
                        <?php $iid = (int)$ins['id']; ?>
                        <option value="<?= $iid ?>"
                                data-price="<?= (float)$ins['precio_referencial_rd'] ?>"
                                <?= $selectedInsumo === $iid ? 'selected' : '' ?>>
                            <?= e($ins['titulo']) ?> — RD$ <?= e(number_format((float)$ins['precio_referencial_rd'], 0, '.', ',')) ?>
                            <?= !empty($ins['provincia_nombre']) ? ' (' . e($ins['provincia_nombre']) . ')' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="personalizacion_ataud" class="form-label">Personalización artística o dedicatoria en la pieza (opcional)</label>
                <textarea id="personalizacion_ataud" name="personalizacion_ataud" class="form-control" rows="2" placeholder="Ej. Paisaje dominicano, flores favoritas, colores suaves, motivo musical o mensaje pintado a mano"></textarea>
            </div>
        </section>

        <section class="care-surface">
            <h2>3. Equipo profesional y logística requerida *</h2>
            <p class="care-pkg-card__meta">Selecciona los especialistas que necesita la familia para este acompañamiento:</p>
            <div class="care-checklist-grid">
                <?php foreach ($categories as $catKey => $catMeta): ?>
                    <label class="care-pkg-option">
                        <span class="ap-checkbox-inline">
                            <input type="checkbox" name="servicios_requeridos[]" value="<?= e($catKey) ?>" <?= $catKey === 'coordinador_duelo' ? 'checked' : '' ?>>
                            <span class="material-symbols-rounded sm" aria-hidden="true"><?= e($catMeta['icon']) ?></span>
                            <strong><?= e($catMeta['label']) ?></strong>
                        </span>
                        <p class="care-pkg-card__meta"><?= e($catMeta['desc']) ?></p>
                    </label>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <aside class="care-surface care-designer-summary">
        <h2>4. Ubicación, urgencia y envío</h2>

        <div class="form-group">
            <label for="ds_nombre" class="form-label">Nombre del familiar responsable *</label>
            <input type="text" id="ds_nombre" name="nombre_solicitante" class="form-control" value="<?= e($user['nombre'] ?? '') ?>" required maxlength="120">
        </div>

        <div class="form-group">
            <label for="ds_tel" class="form-label">WhatsApp de contacto *</label>
            <input type="tel" id="ds_tel" name="telefono_contacto" class="form-control" value="<?= e($user['telefono'] ?? '') ?>" required maxlength="25">
        </div>

        <div class="care-form-grid">
            <div class="form-group">
                <label for="ds_prov" class="form-label">Provincia *</label>
                <select id="ds_prov" name="provincia_id" class="form-control" data-geo-provincia="ds_muni" required>
                    <option value="">Selecciona provincia</option>
                    <?php foreach ($provincias as $p): ?>
                        <option value="<?= (int)$p['id'] ?>" <?= ((int)($user['provincia_id'] ?? 0) === (int)$p['id']) ? 'selected' : '' ?>>
                            <?= e($p['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="ds_muni" class="form-label">Municipio *</label>
                <select id="ds_muni" name="municipio_id" class="form-control" data-geo-municipio="ds_muni" required>
                    <option value="">Selecciona municipio</option>
                    <?php foreach ($municipios as $m): ?>
                        <option value="<?= (int)$m['id'] ?>" <?= ((int)($user['municipio_id'] ?? 0) === (int)$m['id']) ? 'selected' : '' ?>>
                            <?= e($m['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="ds_urgencia" class="form-label">Prioridad de atención *</label>
            <select id="ds_urgencia" name="urgencia" class="form-control" required>
                <option value="inmediata_24_7">Atención inmediata 24/7 (traslado o preparación urgente)</option>
                <option value="programada">Planificación programada con tiempo</option>
            </select>
        </div>

        <div class="form-group">
            <label class="ap-checkbox-inline">
                <input type="checkbox" id="ds_familia_activa" name="es_familia_activa" value="1" <?= $hasCareHistory ? 'checked' : '' ?>>
                <span>Familia con historial en CuidadoresRD (-15% preferencial)</span>
            </label>
        </div>

        <div class="form-group">
            <label for="detalles_adicionales" class="form-label">Indicaciones especiales (opcional)</label>
            <textarea id="detalles_adicionales" name="detalles_adicionales" class="form-control" rows="2" placeholder="Lugar exacto, horario estimado o necesidades particulares"></textarea>
        </div>

        <div class="care-sim-summary" aria-live="polite">
            <div class="care-sim-row">
                <span>Coordinación base + pieza</span>
                <strong id="dsBaseVal">RD$ 8,000.00</strong>
            </div>
            <div class="care-sim-row">
                <span>Beneficio familia activa (15%)</span>
                <strong id="dsDescVal">- RD$ 0.00</strong>
            </div>
            <div class="care-sim-row care-sim-row--total">
                <span>Estimado referencial</span>
                <strong id="dsTotalVal">RD$ 8,000.00</strong>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block mt-16">Enviar diseño de despedida</button>
    </aside>
</form>
