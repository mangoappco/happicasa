<?php
declare(strict_types=1);
/** @var array $user */
/** @var array|null $provider */
/** @var array $packages */
/** @var array $legacyCategories */
/** @var array $provincias */
/** @var array $municipios */

$selectedIds = $provider['package_ids'] ?? [];
$paquetesMap = $provider['paquetes_map'] ?? [];
$hasLic = !empty($provider['licencia_clinica_foto']);
$hasCf = !empty($provider['cedula_foto_frontal']);
$hasCr = !empty($provider['cedula_foto_reverso']);
?>
<div class="ap-form-container">
    <section class="care-hero">
        <span class="care-hero__eyebrow">
            <span class="material-symbols-rounded sm" aria-hidden="true">badge</span>
            Únete al Equipo · Posicionamiento Híbrido
        </span>
        <h1 class="care-hero__title">Registro de Cuidadoras, Enfermeras y Especialistas</h1>
        <p class="care-hero__subtitle">Elige los niveles en los que deseas posicionarte y decide si usas la tarifa sugerida o tu tarifa personalizada (recibes el 91% neto).</p>
    </section>

    <?php if (!empty($provider)): ?>
        <div class="alert alert-info">
            <div>Estado de verificación actual: <strong><?= e(ucfirst(str_replace('_', ' ', (string)$provider['verificacion_estado']))) ?></strong></div>
        </div>
    <?php endif; ?>

    <form id="providerRegistrationForm" action="<?= e(url('registro-profesional')) ?>" method="POST" enctype="multipart/form-data" class="care-surface">
        <?= csrf_field() ?>

        <div class="care-form-grid">
            <div class="form-group">
                <label for="nombre" class="form-label">Nombre completo *</label>
                <input type="text" id="nombre" name="nombre" class="form-control" value="<?= e($user['nombre'] ?? '') ?>" required maxlength="120">
            </div>
            <div class="form-group">
                <label for="titulo_profesional" class="form-label">Título profesional *</label>
                <input type="text" id="titulo_profesional" name="titulo_profesional" class="form-control" value="<?= e($provider['titulo_profesional'] ?? '') ?>" required maxlength="160" placeholder="Ej. Licenciada en Enfermería Geriátrica">
            </div>
        </div>

        <div class="care-form-grid">
            <div class="form-group">
                <label for="especialidad_clinica" class="form-label">Especialidad *</label>
                <input type="text" id="especialidad_clinica" name="especialidad_clinica" class="form-control" value="<?= e($provider['especialidad_clinica'] ?? '') ?>" required maxlength="140">
            </div>
            <div class="form-group">
                <label for="anos_experiencia" class="form-label">Años de experiencia</label>
                <input type="number" id="anos_experiencia" name="anos_experiencia" class="form-control" value="<?= e((string)($provider['anos_experiencia'] ?? 1)) ?>" min="0" max="60">
            </div>
        </div>

        <div class="care-form-grid">
            <div class="form-group">
                <label for="provincia_id" class="form-label">Provincia *</label>
                <select id="provincia_id" name="provincia_id" class="form-control" data-geo-provincia="municipio_id" required>
                    <option value="">Selecciona provincia</option>
                    <?php foreach ($provincias as $p): ?>
                        <option value="<?= (int)$p['id'] ?>" <?= ((int)($user['provincia_id'] ?? 0) === (int)$p['id']) ? 'selected' : '' ?>>
                            <?= e($p['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="municipio_id" class="form-label">Municipio *</label>
                <select id="municipio_id" name="municipio_id" class="form-control" data-geo-municipio="municipio_id" required>
                    <option value="">Selecciona municipio</option>
                    <?php foreach ($municipios as $m): ?>
                        <option value="<?= (int)$m['id'] ?>" <?= ((int)($user['municipio_id'] ?? 0) === (int)$m['id']) ? 'selected' : '' ?>>
                            <?= e($m['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="direccion_referencia" class="form-label">Sector / Zona</label>
                <input type="text" id="direccion_referencia" name="direccion_referencia" class="form-control" value="<?= e($user['direccion_referencia'] ?? '') ?>" maxlength="120">
            </div>
        </div>

        <h2>Paquetes y Tarifa (Sugerida o Libre)</h2>
        <?php foreach ($packages as $pkg): ?>
            <?php
            $pid = (int)$pkg['id'];
            $checked = in_array($pid, $selectedIds, true);
            $cfg = $paquetesMap[$pid] ?? [];
            $usaSug = !isset($cfg['usa_tarifa_sugerida']) || !empty($cfg['usa_tarifa_sugerida']);
            ?>
            <div class="care-pkg-option">
                <label class="ap-checkbox-inline">
                    <input type="checkbox" name="paquetes[]" value="<?= $pid ?>" data-requires-clinical="<?= (int)$pkg['requiere_licencia_clinica'] ?>" data-pkg-level="<?= (int)$pkg['nivel'] ?>" data-pkg-slug="<?= e($pkg['slug']) ?>" <?= $checked ? 'checked' : '' ?>>
                    <strong>Nivel <?= (int)$pkg['nivel'] ?> · <?= e($pkg['nombre']) ?></strong>
                    <span>(Base RD$ <?= e(number_format((float)$pkg['tarifa_base_rd'], 0, '.', ',')) ?> / <?= e($pkg['modalidad_tarifa']) ?>)</span>
                </label>

                <div class="care-form-grid mt-8">
                    <div class="form-group">
                        <label for="rate_mode_<?= $pid ?>" class="form-label">Modalidad de cobro</label>
                        <select id="rate_mode_<?= $pid ?>" name="rate_mode[<?= $pid ?>]" class="form-control" data-rate-mode="<?= $pid ?>">
                            <option value="sugerida" <?= $usaSug ? 'selected' : '' ?>>Usar tarifa sugerida del paquete</option>
                            <option value="personalizada" <?= !$usaSug ? 'selected' : '' ?>>Fijar tarifa libre personalizada</option>
                        </select>
                    </div>
                    <?php if ((string)$pkg['slug'] === 'happikid'): ?>
                        <?php $subOpt = (string)($cfg['subtipo_servicio'] ?? 'ambos'); ?>
                        <div class="form-group">
                            <label for="subtipo_<?= $pid ?>" class="form-label">Modalidad infantil (HappiKid)</label>
                            <select id="subtipo_<?= $pid ?>" name="subtipo_servicio[<?= $pid ?>]" class="form-control">
                                <option value="basico_sanos" <?= $subOpt === 'basico_sanos' ? 'selected' : '' ?>>Opción Básica · Niños sanos</option>
                                <option value="especializado_tea" <?= $subOpt === 'especializado_tea' ? 'selected' : '' ?>>Opción Especializada · Autismo / necesidades especiales</option>
                                <option value="ambos" <?= $subOpt === 'ambos' ? 'selected' : '' ?>>Ambas opciones (Básico y Especializado)</option>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>

                <div id="customRateBox_<?= $pid ?>" class="care-form-grid <?= $usaSug ? 'd-none' : '' ?>">
                    <div class="form-group">
                        <label for="custom_rate_<?= $pid ?>" class="form-label">Tarifa personalizada (RD$)</label>
                        <input type="number" id="custom_rate_<?= $pid ?>" name="custom_rate[<?= $pid ?>]" class="form-control" min="500" step="50" value="<?= e((string)max(500, (float)($cfg['tarifa_personalizada_rd'] ?? $pkg['tarifa_base_rd']))) ?>" <?= $usaSug ? 'disabled' : '' ?>>
                    </div>
                    <div class="form-group">
                        <label for="custom_mod_<?= $pid ?>" class="form-label">Unidad</label>
                        <select id="custom_mod_<?= $pid ?>" name="custom_modalidad[<?= $pid ?>]" class="form-control">
                            <?php foreach (['hora', 'visita', 'turno', 'dia', 'semana', 'servicio'] as $uMod): ?>
                                <option value="<?= e($uMod) ?>" <?= (($cfg['modalidad_personalizada'] ?? $pkg['modalidad_tarifa']) === $uMod) ? 'selected' : '' ?>>Por <?= e($uMod) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php
        $currentCat5 = (string)($provider['categoria_nivel5'] ?? 'ninguna');
        $showCat5 = in_array(5, $selectedIds, true) || $currentCat5 !== 'ninguna';
        ?>
        <div id="nivel5CategorySection" class="care-pkg-option <?= $showCat5 ? '' : 'd-none' ?>">
            <h3>Especialidad en Homenajes de Vida (Nivel 5)</h3>
            <div class="care-form-grid">
                <div class="form-group">
                    <label for="categoria_nivel5" class="form-label">Categoría de especialista Nivel 5 *</label>
                    <select id="categoria_nivel5" name="categoria_nivel5" class="form-control">
                        <option value="ninguna">Selecciona tu especialidad Nivel 5</option>
                        <?php foreach ($legacyCategories as $ck => $cm): ?>
                            <option value="<?= e($ck) ?>" <?= $currentCat5 === $ck ? 'selected' : '' ?>>
                                <?= e($cm['label']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="ap-checkbox-inline mt-16">
                        <input type="checkbox" name="disponible_24_7" value="1" <?= !empty($provider['disponible_24_7']) ? 'checked' : '' ?>>
                        <span>Disponible 24/7 para urgencias o traslados</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="biografia" class="form-label">Biografía y experiencia *</label>
            <textarea id="biografia" name="biografia" class="form-control" rows="3" required><?= e($provider['biografia'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label class="ap-checkbox-inline">
                <input type="checkbox" name="disponible_hoy" value="1" <?= !isset($provider) || !empty($provider['disponible_hoy']) ? 'checked' : '' ?>>
                Disponible hoy
            </label>
        </div>

        <h2>Documentación de Verificación e Imagen de Perfil</h2>
        <div class="care-form-grid">
            <div class="form-group">
                <label for="foto_portada" class="form-label">Foto de perfil / portada (opcional)</label>
                <input type="file" id="foto_portada" name="foto_portada" class="form-control" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="form-group">
                <label for="cedula_numero" class="form-label">Cédula Dominicana (11 dígitos) *</label>
                <input type="text" id="cedula_numero" name="cedula_numero" class="form-control" value="<?= e($provider['cedula_numero'] ?? '') ?>" required maxlength="20">
            </div>
        </div>
        <div class="care-form-grid">
            <div class="form-group">
                <label for="cedula_foto_frontal" class="form-label">Cédula Frontal <?= $hasCf ? '(opcional)' : '*' ?></label>
                <input type="file" id="cedula_foto_frontal" name="cedula_foto_frontal" class="form-control" accept="image/jpeg,image/png,image/webp" <?= $hasCf ? '' : 'required' ?>>
            </div>
            <div class="form-group">
                <label for="cedula_foto_reverso" class="form-label">Cédula Reverso <?= $hasCr ? '(opcional)' : '*' ?></label>
                <input type="file" id="cedula_foto_reverso" name="cedula_foto_reverso" class="form-control" accept="image/jpeg,image/png,image/webp" <?= $hasCr ? '' : 'required' ?>>
            </div>
        </div>

        <div id="clinicalLicenseSection" class="care-clinical-alert d-none" data-has-lic-doc="<?= $hasLic ? '1' : '0' ?>">
            <strong>Requisito Clínico Obligatorio (Niveles 1, 3 o 4):</strong>
            <div class="care-form-grid mt-8">
                <div class="form-group">
                    <label for="licencia_clinica_numero" class="form-label">Número de Exequátur / Licencia *</label>
                    <input type="text" id="licencia_clinica_numero" name="licencia_clinica_numero" class="form-control" value="<?= e($provider['licencia_clinica_numero'] ?? '') ?>" maxlength="80">
                </div>
                <div class="form-group">
                    <label for="licencia_clinica_foto" class="form-label">Foto de Licencia Clínica <?= $hasLic ? '(opcional)' : '*' ?></label>
                    <div class="care-file-picker" data-file-picker="1">
                        <input type="file" id="licencia_clinica_foto" name="licencia_clinica_foto" class="care-file-input-hidden" accept="image/jpeg,image/png,image/webp">
                        <button type="button" class="btn btn-secondary btn-sm btn-auto care-file-btn">Seleccionar archivo</button>
                        <span class="care-file-name">Ningún archivo seleccionado</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group mt-16">
            <label for="certificados_archivo" class="form-label">Certificados o Diplomas (Foto o PDF en almacenamiento privado)</label>
            <div class="care-file-picker" data-file-picker="1">
                <input type="file" id="certificados_archivo" name="certificados_archivo" class="care-file-input-hidden" accept="image/jpeg,image/png,image/webp,application/pdf">
                <button type="button" class="btn btn-secondary btn-sm btn-auto care-file-btn">
                    <span class="material-symbols-rounded sm" aria-hidden="true">upload_file</span>
                    <span>Seleccionar archivo</span>
                </button>
                <span class="care-file-name">Ningún archivo seleccionado</span>
            </div>
            <div class="form-text">
                Sube tu certificado, diploma o constancia de formación (JPG, PNG, WebP o PDF, máx. 6 MB). Se guarda en carpeta privada para revisión administrativa.
                <?php if (!empty($provider['certificados_archivo'])): ?>
                    <br>Estado actual: <strong><?= e(ucfirst((string)($provider['certificados_estado'] ?? 'pendiente'))) ?></strong>
                    · <a href="<?= e(uploads_url($provider['certificados_archivo'])) ?>" target="_blank">Ver archivo enviado</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="care-clause-box">
            <label class="ap-checkbox-inline">
                <input type="checkbox" name="acepta_clausula_antipagos" value="1" <?= !empty($provider['acepta_clausula_antipagos']) ? 'checked' : '' ?> required>
                <span>
                    <strong>Cláusula de Cumplimiento y Pagos en Plataforma (Obligatoria):</strong>
                    Acepto que <strong>está estrictamente prohibido acordar, solicitar o recibir pagos fuera de la plataforma CuidadoresRD / HappiCasaRD</strong>. Romper esta regla implica la <strong>expulsión definitiva de la aplicación</strong> y cancelación de la cuenta.
                </span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-auto">Enviar registro para verificación</button>
    </form>
</div>
