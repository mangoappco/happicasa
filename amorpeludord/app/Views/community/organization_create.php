<?php
declare(strict_types=1);
/** @var array $provincias */
/** @var array $municipios */
/** @var array $user */
?>
<div class="ap-form-container">
    <?php
    $backUrl = url('organizaciones');
    $backLabel = 'Volver a organizaciones';
    require APP_PATH . '/Views/partials/_back_button.php';
    ?>

    <section class="ap-hero">
        <span class="ap-hero__eyebrow">
            <span class="material-symbols-rounded sm" aria-hidden="true">groups</span>
            Directorio Oficial
        </span>
        <h1 class="ap-hero__title">Registrar Organización o Refugio</h1>
    </section>

    <form action="<?= e(url('organizaciones/registrar')) ?>" method="POST" enctype="multipart/form-data" class="ap-surface">
        <?= csrf_field() ?>

        <div class="ap-filters__grid">
            <div class="form-group">
                <label for="nombre_org" class="form-label">Nombre de la organización *</label>
                <input type="text" id="nombre_org" name="nombre_org" class="form-control" required maxlength="160">
            </div>

            <div class="form-group">
                <label for="tipo_org" class="form-label">Tipo *</label>
                <select id="tipo_org" name="tipo_org" class="form-control" required>
                    <option value="fundacion">Fundación</option>
                    <option value="refugio">Refugio</option>
                    <option value="rescatista_independiente">Rescatista independiente</option>
                </select>
            </div>

            <div class="form-group">
                <label for="rnc_registro" class="form-label">RNC / Registro (opcional)</label>
                <input type="text" id="rnc_registro" name="rnc_registro" class="form-control" maxlength="40">
            </div>
        </div>

        <div class="ap-filters__grid">
            <div class="form-group">
                <label for="provincia_id" class="form-label">Provincia *</label>
                <select id="provincia_id" name="provincia_id" class="form-control" data-geo-provincia="municipio_id" required>
                    <option value="">Selecciona provincia</option>
                    <?php foreach ($provincias as $prov): ?>
                        <option value="<?= e((string)$prov['id']) ?>" <?= ((int)($user['provincia_id'] ?? 0) === (int)$prov['id']) ? 'selected' : '' ?>>
                            <?= e($prov['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="municipio_id" class="form-label">Municipio *</label>
                <select id="municipio_id" name="municipio_id" class="form-control" data-geo-municipio="municipio_id" required>
                    <option value="">Selecciona municipio</option>
                    <?php foreach ($municipios as $muni): ?>
                        <option value="<?= e((string)$muni['id']) ?>" <?= ((int)($user['municipio_id'] ?? 0) === (int)$muni['id']) ? 'selected' : '' ?>>
                            <?= e($muni['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="whatsapp_contacto" class="form-label">WhatsApp de contacto *</label>
                <input type="tel" id="whatsapp_contacto" name="whatsapp_contacto" class="form-control" required maxlength="25" placeholder="+18095550000">
            </div>
        </div>

        <div class="form-group">
            <label for="direccion" class="form-label">Dirección / Sector *</label>
            <input type="text" id="direccion" name="direccion" class="form-control" required maxlength="255">
        </div>

        <div class="form-group">
            <label for="descripcion" class="form-label">Descripción de su labor *</label>
            <textarea id="descripcion" name="descripcion" class="form-control" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-auto">Registrar en el directorio</button>
    </form>
</div>
