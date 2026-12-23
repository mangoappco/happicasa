<?php
declare(strict_types=1);
/** @var array $user */
/** @var array|null $provider */
/** @var array $categorias */
/** @var array $provincias */
/** @var array $municipios */

$selectedCats = $provider['categoria_ids'] ?? [];
$requiresVetChecked = false;
foreach ($categorias as $cat) {
    if ((int)$cat['requiere_licencia_vet'] === 1 && in_array((int)$cat['id'], $selectedCats, true)) {
        $requiresVetChecked = true;
        break;
    }
}
$hasVetDoc = !empty($provider['licencia_vet_foto']);
$hasCedulaFrente = !empty($provider['cedula_foto_frontal']);
$hasCedulaReverso = !empty($provider['cedula_foto_reverso']);
?>
<div class="ap-form-container">
    <section class="ap-hero">
        <span class="ap-hero__eyebrow">
            <span class="material-symbols-rounded" aria-hidden="true">verified_user</span>
            Verificación Escalonada de Proveedores
        </span>
        <h1 class="ap-hero__title">Ofrece tus servicios en AmorPeludo</h1>
        <p class="ap-hero__subtitle">
            Para proteger a las familias y sus mascotas, todos los proveedores verifican su cédula de identidad.
            Si seleccionas Veterinaria a domicilio, deberás adjuntar tu licencia médica / exequátur.
        </p>
    </section>

    <?php if (!empty($provider)): ?>
        <?php
        $estado = (string)($provider['verificacion_estado'] ?? 'pendiente_revision');
        $bannerClass = $estado === 'aprobado' ? 'ap-status-banner--success' : ($estado === 'rechazado' ? 'ap-status-banner--warning' : '');
        ?>
        <div class="ap-status-banner <?= e($bannerClass) ?>">
            <span class="material-symbols-rounded" aria-hidden="true">info</span>
            <div>
                <strong>Estado de tu solicitud: <?= e(ucfirst(str_replace('_', ' ', $estado))) ?></strong>
                <?php if ($estado === 'rechazado' && !empty($provider['verificacion_motivo_rechazo'])): ?>
                    <p>Motivo: <?= e($provider['verificacion_motivo_rechazo']) ?></p>
                <?php elseif ($estado === 'pendiente_revision'): ?>
                    <p>Nuestro equipo está revisando tus documentos. Puedes actualizar tu perfil si lo necesitas.</p>
                <?php else: ?>
                    <p>Tu perfil está activo y visible en el catálogo público.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <form id="providerRegistrationForm" action="<?= e(url('soy-proveedor')) ?>" method="POST" enctype="multipart/form-data" class="ap-surface">
        <?= csrf_field() ?>

        <div class="ap-filters__grid">
            <div class="form-group">
                <label for="nombre" class="form-label">Nombre completo *</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    class="form-control"
                    value="<?= e($user['nombre'] ?? '') ?>"
                    required
                    maxlength="120"
                >
            </div>

            <div class="form-group">
                <label for="titulo_profesional" class="form-label">Título profesional *</label>
                <input
                    type="text"
                    id="titulo_profesional"
                    name="titulo_profesional"
                    class="form-control"
                    value="<?= e($provider['titulo_profesional'] ?? '') ?>"
                    placeholder="Ej. Paseador certificado y cuidador canino"
                    required
                    maxlength="160"
                >
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Servicios que ofreces *</label>
            <div class="ap-services-checkbox-grid">
                <?php foreach ($categorias as $cat): ?>
                    <?php
                    $catId = (int)$cat['id'];
                    $checked = in_array($catId, $selectedCats, true) ? 'checked' : '';
                    $reqVet = ((int)$cat['requiere_licencia_vet'] === 1) ? '1' : '0';
                    ?>
                    <label class="ap-service-option">
                        <input
                            type="checkbox"
                            name="categorias[]"
                            value="<?= e((string)$catId) ?>"
                            data-requires-vet="<?= e($reqVet) ?>"
                            <?= $checked ?>
                        >
                        <span>
                            <span class="ap-service-option__title"><?= e($cat['nombre']) ?></span>
                            <span class="ap-service-option__desc"><?= e($cat['descripcion']) ?></span>
                        </span>
                    </label>
                <?php endforeach; ?>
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
                <label for="direccion_referencia" class="form-label">Sector / Zona de referencia</label>
                <input
                    type="text"
                    id="direccion_referencia"
                    name="direccion_referencia"
                    class="form-control"
                    value="<?= e($user['direccion_referencia'] ?? '') ?>"
                    placeholder="Ej. Piantini, Naco, Bella Vista"
                    maxlength="120"
                >
            </div>
        </div>

        <div class="ap-filters__grid">
            <div class="form-group">
                <label for="tarifa_desde_rd" class="form-label">Tarifa desde (RD$) *</label>
                <input
                    type="number"
                    id="tarifa_desde_rd"
                    name="tarifa_desde_rd"
                    class="form-control"
                    value="<?= e((string)($provider['tarifa_desde_rd'] ?? '500')) ?>"
                    min="0"
                    step="50"
                    required
                >
            </div>

            <div class="form-group">
                <label for="modalidad_tarifa" class="form-label">Modalidad *</label>
                <select id="modalidad_tarifa" name="modalidad_tarifa" class="form-control" required>
                    <?php
                    $mods = [
                        'por_hora'     => 'Por hora',
                        'por_dia'      => 'Por día',
                        'por_visita'   => 'Por visita',
                        'por_servicio' => 'Por servicio',
                    ];
                    foreach ($mods as $val => $label):
                    ?>
                        <option value="<?= e($val) ?>" <?= (($provider['modalidad_tarifa'] ?? 'por_visita') === $val) ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="anos_experiencia" class="form-label">Años de experiencia</label>
                <input
                    type="number"
                    id="anos_experiencia"
                    name="anos_experiencia"
                    class="form-control"
                    value="<?= e((string)($provider['anos_experiencia'] ?? '1')) ?>"
                    min="0"
                    max="60"
                >
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Especies que atiendes</label>
            <div class="ap-admin-actions">
                <label class="ap-checkbox-inline">
                    <input type="checkbox" name="acepta_perros" value="1" <?= !isset($provider) || !empty($provider['acepta_perros']) ? 'checked' : '' ?>>
                    Perros
                </label>
                <label class="ap-checkbox-inline">
                    <input type="checkbox" name="acepta_gatos" value="1" <?= !isset($provider) || !empty($provider['acepta_gatos']) ? 'checked' : '' ?>>
                    Gatos
                </label>
                <label class="ap-checkbox-inline">
                    <input type="checkbox" name="acepta_otros" value="1" <?= !empty($provider['acepta_otros']) ? 'checked' : '' ?>>
                    Otros / Exóticos
                </label>
                <label class="ap-checkbox-inline">
                    <input type="checkbox" name="disponible_hoy" value="1" <?= !isset($provider) || !empty($provider['disponible_hoy']) ? 'checked' : '' ?>>
                    Disponible hoy
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="descripcion_servicio" class="form-label">Biografía y descripción del servicio *</label>
            <textarea
                id="descripcion_servicio"
                name="descripcion_servicio"
                class="form-control"
                rows="4"
                required
                placeholder="Cuéntale a las familias sobre tu experiencia, certificaciones y cómo cuidas a las mascotas."
            ><?= e($provider['descripcion_servicio'] ?? '') ?></textarea>
        </div>

        <hr>

        <h2>Documentación de Verificación</h2>

        <div class="form-group">
            <label for="cedula_numero" class="form-label">Número de Cédula Dominicana (11 dígitos) *</label>
            <input
                type="text"
                id="cedula_numero"
                name="cedula_numero"
                class="form-control"
                value="<?= e($provider['cedula_numero'] ?? '') ?>"
                placeholder="001-0000000-0"
                required
                maxlength="20"
            >
        </div>

        <div class="ap-filters__grid">
            <div class="form-group">
                <label for="cedula_foto_frontal" class="form-label">Cédula de Identidad (Frontal) <?= $hasCedulaFrente ? '(opcional si ya subiste)' : '*' ?></label>
                <input
                    type="file"
                    id="cedula_foto_frontal"
                    name="cedula_foto_frontal"
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp"
                    <?= $hasCedulaFrente ? '' : 'required' ?>
                >
            </div>

            <div class="form-group">
                <label for="cedula_foto_reverso" class="form-label">Cédula de Identidad (Reverso) <?= $hasCedulaReverso ? '(opcional si ya subiste)' : '*' ?></label>
                <input
                    type="file"
                    id="cedula_foto_reverso"
                    name="cedula_foto_reverso"
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp"
                    <?= $hasCedulaReverso ? '' : 'required' ?>
                >
            </div>

            <div class="form-group">
                <label for="foto_portada" class="form-label">Foto de portada (opcional)</label>
                <input
                    type="file"
                    id="foto_portada"
                    name="foto_portada"
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp"
                >
            </div>
        </div>

        <div id="vetLicenseSection" class="ap-vet-alert <?= $requiresVetChecked ? '' : 'd-none' ?>" data-has-vet-doc="<?= $hasVetDoc ? '1' : '0' ?>">
            <h3>
                <span class="material-symbols-rounded" aria-hidden="true">medical_services</span>
                Requisito Obligatorio: Licencia / Exequátur Veterinario
            </h3>
            <p>Seleccionaste <strong>Veterinaria a domicilio</strong>. Debes ingresar tu número de exequátur y adjuntar tu licencia médica veterinaria vigente.</p>

            <div class="ap-filters__grid">
                <div class="form-group">
                    <label for="licencia_vet_numero" class="form-label">Número de Exequátur *</label>
                    <input
                        type="text"
                        id="licencia_vet_numero"
                        name="licencia_vet_numero"
                        class="form-control"
                        value="<?= e($provider['licencia_vet_numero'] ?? '') ?>"
                        placeholder="Ej. EXQ-RD-48912"
                        maxlength="80"
                    >
                </div>

                <div class="form-group">
                    <label for="licencia_vet_foto" class="form-label">Foto / Documento de Licencia Veterinaria <?= $hasVetDoc ? '(opcional si ya subiste)' : '*' ?></label>
                    <input
                        type="file"
                        id="licencia_vet_foto"
                        name="licencia_vet_foto"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp"
                    >
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="certificados_archivo" class="form-label">Certificados o Diplomas (Veterinaria / Estética Animal — Foto o PDF)</label>
            <div class="ap-file-picker" data-file-picker="1">
                <input type="file" id="certificados_archivo" name="certificados_archivo" class="ap-file-input-hidden" accept="image/jpeg,image/png,image/webp,application/pdf">
                <button type="button" class="btn btn-secondary btn-sm ap-file-btn">
                    <span class="material-symbols-rounded sm" aria-hidden="true">upload_file</span>
                    Seleccionar archivo
                </button>
                <span class="ap-file-name">Ningún archivo seleccionado</span>
            </div>
            <div class="form-text">
                Se almacena en carpeta privada para revisión administrativa (JPG, PNG, WebP o PDF, máx. 6 MB).
                <?php if (!empty($provider['certificados_archivo'])): ?>
                    <br>Estado actual: <strong><?= e(ucfirst((string)($provider['certificados_estado'] ?? 'pendiente'))) ?></strong>
                    · <a href="<?= e(uploads_url($provider['certificados_archivo'])) ?>" target="_blank">Ver archivo enviado</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="ap-admin-actions">
            <button type="submit" class="btn btn-primary">
                <span class="material-symbols-rounded" aria-hidden="true">send</span>
                Enviar solicitud de verificación
            </button>
        </div>
    </form>
</div>
