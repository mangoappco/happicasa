<?php
declare(strict_types=1);
/** @var array $pet */
/** @var bool $alreadyApplied */

$fotoUrl = uploads_url($pet['foto_principal'] ?? '', 'general');
$tamLabel = match ($pet['tamano'] ?? 'mediano') {
    'pequeno' => 'Pequeño',
    'grande'  => 'Grande',
    default   => 'Mediano',
};
$isOwner = is_authenticated() && ((int)(auth_user()['id'] ?? 0) === (int)$pet['usuario_id']);
?>

<?php
$backUrl = url('adopciones');
$backLabel = 'Volver a adopciones';
require APP_PATH . '/Views/partials/_back_button.php';
?>

<div class="ap-detail-layout">
    <div>
        <div class="ap-surface">
            <img src="<?= e($fotoUrl) ?>" alt="<?= e($pet['nombre_peludo']) ?>" class="ap-detail-cover">

            <h1 class="ap-hero__title"><?= e($pet['nombre_peludo']) ?></h1>
            <p class="ap-hero__subtitle">
                <?= e(ucfirst((string)$pet['especie'])) ?> ·
                <?= e(!empty($pet['raza']) ? $pet['raza'] : 'Mestizo') ?> ·
                <?= e($pet['municipio_nombre']) ?>, <?= e($pet['provincia_nombre']) ?>
            </p>

            <div class="ap-pet-meta-grid">
                <div class="ap-pet-meta-box">
                    <span class="ap-pet-meta-box__label">Edad aproximada</span>
                    <span class="ap-pet-meta-box__val"><?= e($pet['edad_aprox']) ?></span>
                </div>
                <div class="ap-pet-meta-box">
                    <span class="ap-pet-meta-box__label">Tamaño</span>
                    <span class="ap-pet-meta-box__val"><?= e($tamLabel) ?></span>
                </div>
                <div class="ap-pet-meta-box">
                    <span class="ap-pet-meta-box__label">Sexo</span>
                    <span class="ap-pet-meta-box__val"><?= e(ucfirst((string)$pet['sexo'])) ?></span>
                </div>
                <div class="ap-pet-meta-box">
                    <span class="ap-pet-meta-box__label">Estado</span>
                    <span class="ap-pet-meta-box__val"><?= e(ucfirst(str_replace('_', ' ', (string)$pet['estado']))) ?></span>
                </div>
            </div>

            <h2>Estado Clínico Transparente</h2>
            <div class="ap-clinical-badges">
                <span class="ap-clinical-pill <?= !empty($pet['vacunado']) ? 'ap-clinical-pill--ok' : '' ?>">
                    <span class="material-symbols-rounded sm" aria-hidden="true">vaccines</span>
                    <?= !empty($pet['vacunado']) ? 'Vacunado al día' : 'Vacunas pendientes' ?>
                </span>
                <span class="ap-clinical-pill <?= !empty($pet['desparasitado']) ? 'ap-clinical-pill--ok' : '' ?>">
                    <span class="material-symbols-rounded sm" aria-hidden="true">medication</span>
                    <?= !empty($pet['desparasitado']) ? 'Desparasitado' : 'Desparasitación pendiente' ?>
                </span>
                <span class="ap-clinical-pill <?= !empty($pet['esterilizado']) ? 'ap-clinical-pill--ok' : '' ?>">
                    <span class="material-symbols-rounded sm" aria-hidden="true">health_and_safety</span>
                    <?= !empty($pet['esterilizado']) ? 'Esterilizado' : 'Sin esterilizar' ?>
                </span>
            </div>

            <h2>Historia y carácter</h2>
            <p><?= nl2br(e($pet['descripcion'])) ?></p>
        </div>
    </div>

    <aside class="ap-surface">
        <h2>Solicitud de Adopción</h2>
        <p>Publicado por <strong><?= e($pet['publicador_nombre']) ?></strong></p>

        <?php if (!in_array($pet['estado'], ['disponible', 'en_proceso'], true)): ?>
            <div class="ap-status-banner">
                <span class="material-symbols-rounded" aria-hidden="true">info</span>
                <div>Este peludo ya fue adoptado o su publicación está pausada.</div>
            </div>
        <?php elseif (!is_authenticated()): ?>
            <p>Inicia sesión con tu número de WhatsApp para enviar una solicitud estructurada de adopción.</p>
            <a href="<?= e(url('login')) ?>" class="btn btn-primary btn-block">
                <span class="material-symbols-rounded" aria-hidden="true">login</span>
                Ingresar para solicitar adopción
            </a>
        <?php elseif ($isOwner): ?>
            <p>Esta es tu publicación. Puedes revisar las solicitudes recibidas desde tu panel.</p>
            <a href="<?= e(url('adopciones/mis-solicitudes')) ?>" class="btn btn-secondary btn-block">
                Ver solicitudes recibidas
            </a>
        <?php elseif ($alreadyApplied): ?>
            <div class="ap-status-banner ap-status-banner--success">
                <span class="material-symbols-rounded" aria-hidden="true">check_circle</span>
                <div>Ya enviaste una solicitud para <?= e($pet['nombre_peludo']) ?>.</div>
            </div>
            <a href="<?= e(url('adopciones/mis-solicitudes')) ?>" class="btn btn-secondary btn-block">
                Ver estado de mi solicitud
            </a>
        <?php else: ?>
            <form action="<?= e(url('adopcion/' . urlencode((string)$pet['slug']) . '/solicitar')) ?>" method="POST">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="tipo_vivienda" class="form-label">Tipo de vivienda *</label>
                    <select id="tipo_vivienda" name="tipo_vivienda" class="form-control" required>
                        <option value="">Selecciona una opción</option>
                        <option value="casa_propia">Casa propia</option>
                        <option value="casa_alquilada">Casa alquilada (acepta mascotas)</option>
                        <option value="apartamento">Apartamento (acepta mascotas)</option>
                        <option value="finca">Finca / Terreno amplio</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="ap-checkbox-inline">
                        <input type="checkbox" name="tiene_patio_cerrado" value="1">
                        Tengo patio o balcón cerrado seguro
                    </label>
                </div>

                <div class="form-group">
                    <label for="otros_animales" class="form-label">¿Tienes otras mascotas en casa?</label>
                    <input type="text" id="otros_animales" name="otros_animales" class="form-control" placeholder="Ej. 1 gata esterilizada, o Ninguna" maxlength="160">
                </div>

                <div class="form-group">
                    <label for="experiencia_previa" class="form-label">Experiencia previa con mascotas *</label>
                    <textarea id="experiencia_previa" name="experiencia_previa" class="form-control" rows="2" required placeholder="Cuéntanos si has cuidado perros o gatos antes."></textarea>
                </div>

                <div class="form-group">
                    <label for="motivo_adopcion" class="form-label">¿Por qué deseas adoptar a <?= e($pet['nombre_peludo']) ?>? *</label>
                    <textarea id="motivo_adopcion" name="motivo_adopcion" class="form-control" rows="3" required placeholder="Describe tu rutina diaria y el espacio que le brindarás."></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <span class="material-symbols-rounded" aria-hidden="true">volunteer_activism</span>
                    Enviar solicitud de adopción
                </button>
            </form>
        <?php endif; ?>
    </aside>
</div>
