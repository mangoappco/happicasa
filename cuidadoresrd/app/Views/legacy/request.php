<?php
declare(strict_types=1);
/** @var array $provincias */
/** @var array $municipios */
/** @var array $user */
/** @var bool $hasCareHistory */
?>
<div class="care-back-bar">
    <a href="<?= e(url('homenajes-de-vida')) ?>" class="btn btn-outline btn-auto btn-sm">
        <span class="material-symbols-rounded sm" aria-hidden="true">arrow_back</span>
        <span>Volver al Muro Conmemorativo</span>
    </a>
</div>

<section class="care-legacy-banner">
    <span class="care-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">candle</span>
        Nivel 5 · Publicación y Acompañamiento
    </span>
    <h1 class="care-hero__title">Publicar Homenaje o Solicitar Evaluación</h1>
    <p class="care-hero__subtitle">
        Elige si deseas compartir una dedicatoria gratuita (RD$ 0) en el Muro Conmemorativo o enviar una solicitud confidencial para acompañamiento paliativo o ceremonial.
    </p>
</section>

<div class="care-packages-grid">
    <section id="muro" class="care-surface">
        <h2>Publicar homenaje gratuito (RD$ 0)</h2>
        <p class="care-pkg-card__meta">
            Tu dedicatoria se mostrará en el Muro Conmemorativo de Homenajes de Vida sin costo alguno.
        </p>

        <form action="<?= e(url('homenajes-de-vida/muro')) ?>" method="POST">
            <?= csrf_field() ?>
            <div class="care-form-grid">
                <div class="form-group">
                    <label for="nombre_homenajeado" class="form-label">Nombre del ser querido *</label>
                    <input type="text" id="nombre_homenajeado" name="nombre_homenajeado" class="form-control" required maxlength="140">
                </div>
                <div class="form-group">
                    <label for="fechas_vida" class="form-label">Años de vida *</label>
                    <input type="text" id="fechas_vida" name="fechas_vida" class="form-control" required maxlength="80" placeholder="Ej. 1940 – 2026">
                </div>
            </div>
            <div class="care-form-grid">
                <div class="form-group">
                    <label for="relacion_familiar" class="form-label">Parentesco *</label>
                    <input type="text" id="relacion_familiar" name="relacion_familiar" class="form-control" required maxlength="80" placeholder="Ej. Madre / Abuelo">
                </div>
                <div class="form-group">
                    <label for="hm_prov" class="form-label">Provincia (opcional)</label>
                    <select id="hm_prov" name="provincia_id" class="form-control">
                        <option value="">Selecciona provincia</option>
                        <?php foreach ($provincias as $p): ?>
                            <option value="<?= (int)$p['id'] ?>"><?= e($p['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="dedicatoria" class="form-label">Mensaje conmemorativo *</label>
                <textarea id="dedicatoria" name="dedicatoria" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Publicar en el Muro (RD$ 0)</button>
        </form>
    </section>

    <aside id="evaluacion" class="care-surface">
        <h2>Evaluación Previa · Atención Paliativa o Ceremonial</h2>
        <p class="care-pkg-card__meta">
            Cada caso se evalúa con serenidad y confidencialidad. Tarifa base referencial: <strong>RD$ 8,000</strong> (las familias con cuidado activo o previo en CuidadoresRD reciben <strong>15% de descuento preferencial</strong> → RD$ 6,800).
        </p>

        <form action="<?= e(url('homenajes-de-vida/evaluar')) ?>" method="POST">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="ev_nombre" class="form-label">Nombre del familiar responsable *</label>
                <input type="text" id="ev_nombre" name="nombre_solicitante" class="form-control" value="<?= e($user['nombre'] ?? '') ?>" required maxlength="120">
            </div>
            <div class="form-group">
                <label for="ev_tel" class="form-label">WhatsApp de contacto *</label>
                <input type="tel" id="ev_tel" name="telefono_contacto" class="form-control" value="<?= e($user['telefono'] ?? '') ?>" required maxlength="25">
            </div>
            <div class="care-form-grid">
                <div class="form-group">
                    <label for="ev_prov" class="form-label">Provincia *</label>
                    <select id="ev_prov" name="provincia_id" class="form-control" data-geo-provincia="ev_muni" required>
                        <option value="">Selecciona provincia</option>
                        <?php foreach ($provincias as $p): ?>
                            <option value="<?= (int)$p['id'] ?>" <?= ((int)($user['provincia_id'] ?? 0) === (int)$p['id']) ? 'selected' : '' ?>><?= e($p['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="ev_muni" class="form-label">Municipio *</label>
                    <select id="ev_muni" name="municipio_id" class="form-control" data-geo-municipio="ev_muni" required>
                        <option value="">Selecciona municipio</option>
                        <?php foreach ($municipios as $m): ?>
                            <option value="<?= (int)$m['id'] ?>" <?= ((int)($user['municipio_id'] ?? 0) === (int)$m['id']) ? 'selected' : '' ?>><?= e($m['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="tipo_acompanamiento" class="form-label">Tipo de acompañamiento *</label>
                <select id="tipo_acompanamiento" name="tipo_acompanamiento" class="form-control" required>
                    <option value="paliativo_hogar">Acompañamiento paliativo en el hogar</option>
                    <option value="ceremonia_despedida">Ceremonia serena de despedida</option>
                    <option value="acompanamiento_integral">Acompañamiento integral familiar</option>
                </select>
            </div>
            <div class="form-group">
                <label class="ap-checkbox-inline">
                    <input type="checkbox" name="es_familia_activa" value="1" <?= $hasCareHistory ? 'checked' : '' ?>>
                    <span>Familia con historial de cuidado en CuidadoresRD (-15% preferencial)</span>
                </label>
            </div>
            <div class="form-group">
                <label for="detalles_necesidad" class="form-label">Contexto para análisis previo *</label>
                <textarea id="detalles_necesidad" name="detalles_necesidad" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Solicitar evaluación confidencial</button>
        </form>
    </aside>
</div>
