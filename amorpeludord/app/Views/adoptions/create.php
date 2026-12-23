<?php
declare(strict_types=1);
/** @var array $provincias */
/** @var array $municipios */
/** @var array $user */
?>
<div class="ap-form-container">
    <section class="ap-hero">
        <span class="ap-hero__eyebrow">
            <span class="material-symbols-rounded sm" aria-hidden="true">favorite</span>
            Adopción Responsable
        </span>
        <h1 class="ap-hero__title">Publicar mascota en adopción</h1>
        <p class="ap-hero__subtitle">
            Detalla el estado clínico real del peludo para encontrarle una familia comprometida en República Dominicana.
        </p>
    </section>

    <form action="<?= e(url('adopciones/publicar')) ?>" method="POST" enctype="multipart/form-data" class="ap-surface">
        <?= csrf_field() ?>

        <div class="ap-filters__grid">
            <div class="form-group">
                <label for="nombre_peludo" class="form-label">Nombre del peludo *</label>
                <input type="text" id="nombre_peludo" name="nombre_peludo" class="form-control" required maxlength="100" placeholder="Ej. Toby">
            </div>

            <div class="form-group">
                <label for="especie" class="form-label">Especie *</label>
                <select id="especie" name="especie" class="form-control" required>
                    <option value="perro">Perro</option>
                    <option value="gato">Gato</option>
                    <option value="otro">Otro</option>
                </select>
            </div>

            <div class="form-group">
                <label for="raza" class="form-label">Raza (opcional)</label>
                <input type="text" id="raza" name="raza" class="form-control" maxlength="100" placeholder="Ej. Mestizo / Criollo">
            </div>
        </div>

        <div class="ap-filters__grid">
            <div class="form-group">
                <label for="tamano" class="form-label">Tamaño *</label>
                <select id="tamano" name="tamano" class="form-control" required>
                    <option value="pequeno">Pequeño</option>
                    <option value="mediano" selected>Mediano</option>
                    <option value="grande">Grande</option>
                </select>
            </div>

            <div class="form-group">
                <label for="sexo" class="form-label">Sexo *</label>
                <select id="sexo" name="sexo" class="form-control" required>
                    <option value="macho">Macho</option>
                    <option value="hembra">Hembra</option>
                </select>
            </div>

            <div class="form-group">
                <label for="edad_aprox" class="form-label">Edad aproximada *</label>
                <input type="text" id="edad_aprox" name="edad_aprox" class="form-control" required maxlength="60" placeholder="Ej. 5 meses / 2 años">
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
        </div>

        <div class="form-group">
            <label class="form-label">Estado clínico actual</label>
            <div class="ap-admin-actions">
                <label class="ap-checkbox-inline">
                    <input type="checkbox" name="vacunado" value="1">
                    Vacunado
                </label>
                <label class="ap-checkbox-inline">
                    <input type="checkbox" name="desparasitado" value="1">
                    Desparasitado
                </label>
                <label class="ap-checkbox-inline">
                    <input type="checkbox" name="esterilizado" value="1">
                    Esterilizado
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="descripcion" class="form-label">Historia, carácter y necesidades *</label>
            <textarea id="descripcion" name="descripcion" class="form-control" rows="4" required placeholder="Describe cómo fue rescatado, su temperamento con niños u otras mascotas y cuidados ideales."></textarea>
        </div>

        <div class="form-group">
            <label for="foto_principal" class="form-label">Fotografía principal *</label>
            <input type="file" id="foto_principal" name="foto_principal" class="form-control" accept="image/jpeg,image/png,image/webp" required>
        </div>

        <div class="ap-admin-actions">
            <a href="<?= e(url('adopciones')) ?>" class="btn btn-secondary btn-auto">Cancelar</a>
            <button type="submit" class="btn btn-primary btn-auto">
                <span class="material-symbols-rounded" aria-hidden="true">publish</span>
                Publicar en adopción
            </button>
        </div>
    </form>
</div>
