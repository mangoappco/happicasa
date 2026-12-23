<?php
declare(strict_types=1);
/** @var array $categories */
/** @var array $subcategories */
/** @var array $provincias */
/** @var array $municipios */
/** @var array $stages */
?>
<?php require APP_PATH . '/Views/partials/_back_button.php'; ?>

<section class="bi-surface">
    <h1>Publicar Nueva Idea</h1>
    <p class="bi-card__desc">Registra tu propuesta con control granular de visibilidad y sello técnico de autoría (SHA-256 + fecha y hora).</p>

    <div class="bi-legal-box">
        <strong>Aviso Legal de Autoría y Protección Intelectual:</strong>
        Banco de Ideas RD registra una huella digital técnica (<code>SHA-256</code>), la fecha/hora exacta de publicación y la visibilidad que elijas como respaldo de anterioridad dentro de la plataforma; sin embargo, <strong>esto no sustituye ni constituye un registro legal oficial ante la Oficina Nacional de la Propiedad Industrial (ONAPI)</strong>.
    </div>

    <form action="<?= e(url('publicar-idea')) ?>" method="POST" enctype="multipart/form-data" class="ap-form-stack">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="titulo" class="form-label">Título de la idea *</label>
            <input type="text" id="titulo" name="titulo" class="form-control" maxlength="160" required placeholder="Ej. Sistema comunitario de captación de agua de lluvia en escuelas">
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="categoria_id" class="form-label">Categoría oficial *</label>
                <select id="categoria_id" name="categoria_id" class="form-control" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e((string)$cat['id']) ?>"><?= e($cat['codigo'] . '. ' . $cat['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="subcategoria_id" class="form-label">Subtema</label>
                <select id="subcategoria_id" name="subcategoria_id" class="form-control">
                    <option value="">Selecciona un subtema</option>
                    <?php foreach ($subcategories as $sub): ?>
                        <?php if ((int)$sub['categoria_id'] === (int)($categories[0]['id'] ?? 1)): ?>
                            <option value="<?= e((string)$sub['id']) ?>"><?= e($sub['nombre']) ?></option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="provincia_id" class="form-label">Provincia *</label>
                <select id="provincia_id" name="provincia_id" class="form-control" data-geo-province="1" data-target-municipality="#municipio_id" required>
                    <?php foreach ($provincias as $prov): ?>
                        <option value="<?= e((string)$prov['id']) ?>"><?= e($prov['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="municipio_id" class="form-label">Municipio *</label>
                <select id="municipio_id" name="municipio_id" class="form-control" required>
                    <?php foreach ($municipios as $mun): ?>
                        <option value="<?= e((string)$mun['id']) ?>"><?= e($mun['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="estado_desarrollo" class="form-label">Estado de desarrollo *</label>
                <select id="estado_desarrollo" name="estado_desarrollo" class="form-control" required>
                    <?php foreach ($stages as $stKey => $stLabel): ?>
                        <option value="<?= e($stKey) ?>"><?= e($stLabel) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="visibility_mode" class="form-label">Visibilidad intelectual *</label>
                <select id="visibility_mode" name="visibility_mode" class="form-control" required>
                    <option value="resumen_publico">Resumen Público (oculta Solución y Adjuntos hasta aprobar colaborador)</option>
                    <option value="abierta_completa">Abierta Completa (muestra la solución a toda la comunidad)</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="descripcion_general" class="form-label">Descripción general (siempre pública) *</label>
            <textarea id="descripcion_general" name="descripcion_general" class="form-control" rows="3" required placeholder="Resumen claro de qué trata la iniciativa y a quién beneficia."></textarea>
        </div>

        <div class="form-group">
            <label for="problema_resuelve" class="form-label">Problema que resuelve (siempre público) *</label>
            <textarea id="problema_resuelve" name="problema_resuelve" class="form-control" rows="3" required placeholder="Describe la necesidad real en República Dominicana que atiende tu idea."></textarea>
        </div>

        <div class="form-group">
            <label for="solucion_propuesta" class="form-label">Solución propuesta (protegida si eliges Resumen Público) *</label>
            <textarea id="solucion_propuesta" name="solucion_propuesta" class="form-control" rows="4" required placeholder="Detalla cómo funcionará la solución, metodología o diferenciador clave."></textarea>
        </div>

        <div class="form-group">
            <label for="necesidades_trueque" class="form-label">Talentos o recursos que necesitas (conecta con TruequeRD)</label>
            <input type="text" id="necesidades_trueque" name="necesidades_trueque" class="form-control" maxlength="255" placeholder="Ej. diseño gráfico carpintería programación transporte">
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="imagen_portada" class="form-label">Imagen de portada opcional (JPG, PNG o WebP)</label>
                <input type="file" id="imagen_portada" name="imagen_portada" class="form-control" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="form-group">
                <label for="adjunto_documento" class="form-label">Documento técnico opcional (PDF o imagen)</label>
                <input type="file" id="adjunto_documento" name="adjunto_documento" class="form-control" accept="application/pdf,image/jpeg,image/png,image/webp">
            </div>
        </div>

        <div class="form-group">
            <label class="bi-check-label">
                <input type="checkbox" name="aviso_legal_aceptado" value="1" required>
                <span>Acepto que Banco de Ideas RD registre sello de tiempo, autoría técnica SHA-256 y la visibilidad elegida, entendiendo que no sustituye un registro legal ante ONAPI.</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-auto">
            <span class="material-symbols-rounded sm" aria-hidden="true">verified_user</span>
            <span>Publicar Idea con Sello SHA-256</span>
        </button>
    </form>
</section>
