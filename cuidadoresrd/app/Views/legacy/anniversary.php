<?php
declare(strict_types=1);
/** @var array $provincias */
/** @var array $municipios */
/** @var array $user */
/** @var bool $hasCareHistory */

$serviciosAniversario = [
    'altar_recuerdos'  => [
        'titulo' => 'Montaje conmemorativo o altar de recuerdos',
        'desc'   => 'Flores frescas, velas, marco o espacio para fotos, recuerdos personales y ambientación cálida.',
    ],
    'ceremonia_guiada' => [
        'titulo' => 'Ceremonia o encuentro guiado',
        'desc'   => 'Maestros de ceremonia, facilitadores espirituales, oraciones o lecturas de vida adaptadas al tono elegido.',
    ],
    'musica_vivo'      => [
        'titulo' => 'Música en vivo y detalles personalizados',
        'desc'   => 'Músicos para interpretar sus canciones favoritas, arreglos florales especiales o urnas conmemorativas.',
    ],
    'psicologia_duelo' => [
        'titulo' => 'Acompañamiento emocional en duelo',
        'desc'   => 'Apoyo de psicólogos o consejeros de duelo si la fecha resulta especialmente sensible para la familia.',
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
        <span class="material-symbols-rounded sm" aria-hidden="true">event_repeat</span>
        Homenajes de Vida · Conmemoraciones y Tributos
    </span>
    <h1 class="care-hero__title">Organiza una conmemoración o tributo familiar</h1>
    <p class="care-hero__subtitle">
        Prepara un encuentro respetuoso para recordar a tu ser querido con altar de recuerdos, ceremonia guiada, música en vivo o acompañamiento emocional en duelo.
    </p>
</section>

<form action="<?= e(url('homenajes-de-vida/conmemoraciones')) ?>" method="POST" class="care-surface ap-form-container">
    <?= csrf_field() ?>

    <div class="care-form-grid">
        <div class="form-group">
            <label for="an_nombre" class="form-label">Nombre del familiar solicitante *</label>
            <input type="text" id="an_nombre" name="nombre_solicitante" class="form-control" value="<?= e($user['nombre'] ?? '') ?>" required maxlength="120">
        </div>
        <div class="form-group">
            <label for="an_tel" class="form-label">WhatsApp de contacto *</label>
            <input type="tel" id="an_tel" name="telefono_contacto" class="form-control" value="<?= e($user['telefono'] ?? '') ?>" required maxlength="25">
        </div>
    </div>

    <div class="care-form-grid">
        <div class="form-group">
            <label for="nombre_homenajeado" class="form-label">Nombre del ser querido homenajeado *</label>
            <input type="text" id="nombre_homenajeado" name="nombre_homenajeado" class="form-control" required maxlength="140">
        </div>
        <div class="form-group">
            <label for="fecha_aniversario" class="form-label">Fecha de la conmemoración / encuentro *</label>
            <input type="date" id="fecha_aniversario" name="fecha_aniversario" class="form-control" required>
        </div>
    </div>

    <div class="care-form-grid">
        <div class="form-group">
            <label for="an_prov" class="form-label">Provincia *</label>
            <select id="an_prov" name="provincia_id" class="form-control" data-geo-provincia="an_muni" required>
                <option value="">Selecciona provincia</option>
                <?php foreach ($provincias as $p): ?>
                    <option value="<?= (int)$p['id'] ?>" <?= ((int)($user['provincia_id'] ?? 0) === (int)$p['id']) ? 'selected' : '' ?>>
                        <?= e($p['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="an_muni" class="form-label">Municipio *</label>
            <select id="an_muni" name="municipio_id" class="form-control" data-geo-municipio="an_muni" required>
                <option value="">Selecciona municipio</option>
                <?php foreach ($municipios as $m): ?>
                    <option value="<?= (int)$m['id'] ?>" <?= ((int)($user['municipio_id'] ?? 0) === (int)$m['id']) ? 'selected' : '' ?>>
                        <?= e($m['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="care-form-grid">
        <div class="form-group">
            <label for="lugar_encuentro" class="form-label">Lugar del encuentro *</label>
            <select id="lugar_encuentro" name="lugar_encuentro" class="form-control" required>
                <option value="hogar">En el hogar familiar</option>
                <option value="espacio_significativo">Jardín, finca o espacio significativo</option>
                <option value="iglesia_capilla">Iglesia o capilla</option>
            </select>
        </div>
        <div class="form-group">
            <label for="tono_ceremonia" class="form-label">Tono deseado *</label>
            <select id="tono_ceremonia" name="tono_ceremonia" class="form-control" required>
                <option value="recogido">Íntimo y recogido</option>
                <option value="celebratorio">Celebratorio de vida</option>
            </select>
        </div>
    </div>

    <h2>¿Qué deseas incluir en la conmemoración? *</h2>
    <div class="care-checklist-grid mb-16">
        <?php foreach ($serviciosAniversario as $sKey => $sMeta): ?>
            <label class="care-pkg-option">
                <span class="ap-checkbox-inline">
                    <input type="checkbox" name="servicios_aniversario[]" value="<?= e($sKey) ?>" <?= $sKey === 'altar_recuerdos' ? 'checked' : '' ?>>
                    <strong><?= e($sMeta['titulo']) ?></strong>
                </span>
                <p class="care-pkg-card__meta"><?= e($sMeta['desc']) ?></p>
            </label>
        <?php endforeach; ?>
    </div>

    <div class="form-group">
        <label for="canciones_detalles" class="form-label">Canciones favoritas, flores o detalles especiales (opcional)</label>
        <textarea id="canciones_detalles" name="canciones_detalles" class="form-control" rows="3" placeholder="Ej. Boleros favoritos, flores blancas, traslado de urna o apoyo emocional para adultos mayores"></textarea>
    </div>

    <div class="form-group">
        <label class="ap-checkbox-inline">
            <input type="checkbox" name="es_familia_activa" value="1" <?= $hasCareHistory ? 'checked' : '' ?>>
            <span>Familia con historial en CuidadoresRD (-15% preferencial)</span>
        </label>
    </div>

    <button type="submit" class="btn btn-primary btn-block">Solicitar coordinación de conmemoración</button>
</form>
