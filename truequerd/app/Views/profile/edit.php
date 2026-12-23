<div class="form-card-container">
    <div class="card card-padded">
        <h1 class="card-title">
            <span class="material-symbols-rounded icon-primary">edit_location</span>
            <span>Editar Perfil y Ubicación en RD</span>
        </h1>

        <form action="<?= url('perfil/actualizar') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="nombre" class="form-label">Nombre Completo o Alias</label>
                <input type="text" id="nombre" name="nombre" class="form-control" value="<?= e($user['nombre']) ?>" required>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Correo Electrónico (Opcional)</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= e($user['email'] ?? '') ?>" placeholder="ejemplo@correo.com">
            </div>

            <!-- Geolocalización RD: Cascada de Provincias y Municipios -->
            <div class="grid-2">
                <div class="form-group">
                    <label for="provincia_id" class="form-label">Provincia de RD (*)</label>
                    <select id="provincia_id" name="provincia_id" class="form-control" data-geo-provincia="municipio_id" required>
                        <option value="">-- Selecciona tu Provincia --</option>
                        <?php foreach ($provincias as $prov): ?>
                            <option value="<?= $prov['id'] ?>" <?= ((int)$prov['id'] === (int)($user['provincia_id'] ?? 0)) ? 'selected' : '' ?>>
                                <?= e($prov['nombre']) ?> (<?= e($prov['region']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="municipio_id" class="form-label">Municipio / Distrito (*)</label>
                    <select id="municipio_id" name="municipio_id" class="form-control" data-geo-municipio="municipio_id" required>
                        <option value="">-- Selecciona un Municipio --</option>
                        <?php foreach ($municipios as $muni): ?>
                            <option value="<?= $muni['id'] ?>" <?= ((int)$muni['id'] === (int)($user['municipio_id'] ?? 0)) ? 'selected' : '' ?>>
                                <?= e($muni['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="direccion_referencia" class="form-label">Sector o Punto de Referencia</label>
                <input type="text" id="direccion_referencia" name="direccion_referencia" class="form-control" value="<?= e($user['direccion_referencia'] ?? '') ?>" placeholder="Ej: Piantini, Villa Mella, Los Jardines...">
            </div>

            <div class="form-group">
                <label for="avatar" class="form-label">Foto de Perfil (Opcional)</label>
                <?php if (!empty($user['avatar'])): ?>
                    <div class="avatar-preview-row">
                        <img src="<?= avatar_url($user['avatar']) ?>" alt="Avatar Actual" class="avatar avatar-md" data-fallback="avatar">
                        <span class="form-text mb-0">Foto actual de perfil</span>
                    </div>
                <?php endif; ?>
                <div class="tr-file-picker" data-file-picker="1">
                    <input type="file" id="avatar" name="avatar" class="tr-file-input-hidden" accept="image/jpeg,image/png,image/webp">
                    <button type="button" class="btn btn-secondary btn-sm btn-auto tr-file-btn">
                        <span class="material-symbols-rounded sm">upload_file</span>
                        <span>Seleccionar archivo</span>
                    </button>
                    <span class="tr-file-name">Ningún archivo seleccionado</span>
                </div>
                <div class="form-text">Se convertirá automáticamente a formato WebP optimizado.</div>
            </div>

            <div class="form-group">
                <label for="bio" class="form-label">Biografía / Presentación</label>
                <textarea id="bio" name="bio" class="form-control" rows="3" placeholder="Cuéntale a la comunidad qué te gusta intercambiar o cuáles talentos tienes..."><?= e($user['bio'] ?? '') ?></textarea>
            </div>

            <div class="tr-section-divider">
                <h2 class="card-title">
                    <span class="material-symbols-rounded icon-primary">workspace_premium</span>
                    <span>Credenciales y Modalidad de Servicio</span>
                </h2>
            </div>

            <div class="form-group">
                <label for="titulo_especialidad" class="form-label">Nombre del Título, Oficio o Especialidad (Opcional)</label>
                <input type="text" id="titulo_especialidad" name="titulo_especialidad" class="form-control" value="<?= e($user['titulo_especialidad'] ?? '') ?>" placeholder="Ej: Electricista Certificado, Diseñadora Gráfica, Enfermería...">
            </div>

            <div class="form-group">
                <label for="credencial_archivo" class="form-label">Título, Diploma o Certificado (Almacenamiento Privado)</label>
                <div class="tr-file-picker" data-file-picker="1">
                    <input type="file" id="credencial_archivo" name="credencial_archivo" class="tr-file-input-hidden" accept="image/jpeg,image/png,image/webp,application/pdf">
                    <button type="button" class="btn btn-secondary btn-sm btn-auto tr-file-btn">
                        <span class="material-symbols-rounded sm">upload_file</span>
                        <span>Seleccionar archivo</span>
                    </button>
                    <span class="tr-file-name">Ningún archivo seleccionado</span>
                </div>
                <div class="form-text">
                    Acepta JPG, PNG, WebP o PDF (máx. 6 MB). Se guarda en carpeta privada fuera de acceso público para revisión administrativa.
                    <?php if (!empty($user['credencial_archivo'])): ?>
                        <br>Estado actual: <strong><?= e(ucfirst((string)($user['credencial_estado'] ?? 'pendiente'))) ?></strong>
                        · <a href="<?= uploads_url($user['credencial_archivo']) ?>" target="_blank">Ver archivo enviado</a>
                    <?php endif; ?>
                </div>
            </div>

            <?php $mod = $user['modalidad_servicio'] ?? 'solo_trueque'; ?>
            <div class="form-group">
                <label for="modalidad_servicio" class="form-label">Modalidad de Servicio</label>
                <select id="modalidad_servicio" name="modalidad_servicio" class="form-control">
                    <option value="solo_trueque" <?= $mod === 'solo_trueque' ? 'selected' : '' ?>>Solo Trueque (Intercambio directo sin comisión)</option>
                    <option value="solo_pago_online" <?= $mod === 'solo_pago_online' ? 'selected' : '' ?>>Solo Pago Online (91% proveedor / 9% HappiCasaRD)</option>
                    <option value="ambos" <?= $mod === 'ambos' ? 'selected' : '' ?>>Ambos (Acepto Trueque y Pago Online)</option>
                </select>
            </div>

            <div id="tarifaFieldsWrap" class="deal-summary-card mb-20 <?= $mod === 'solo_trueque' ? 'd-none' : '' ?>">
                <div class="grid-2">
                    <div class="form-group">
                        <label for="tarifa_tipo" class="form-label">Tipo de Tarifa (*)</label>
                        <select id="tarifa_tipo" name="tarifa_tipo" class="form-control">
                            <option value="por_hora" <?= ($user['tarifa_tipo'] ?? '') === 'por_hora' ? 'selected' : '' ?>>Por hora</option>
                            <option value="por_servicio" <?= ($user['tarifa_tipo'] ?? '') === 'por_servicio' ? 'selected' : '' ?>>Por servicio</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tarifa_moneda" class="form-label">Moneda (*)</label>
                        <select id="tarifa_moneda" name="tarifa_moneda" class="form-control">
                            <option value="DOP" <?= ($user['tarifa_moneda'] ?? 'DOP') === 'DOP' ? 'selected' : '' ?>>Pesos Dominicanos (DOP)</option>
                            <option value="USD" <?= ($user['tarifa_moneda'] ?? 'DOP') === 'USD' ? 'selected' : '' ?>>Dólares (USD)</option>
                        </select>
                    </div>
                </div>
                <div class="form-group mb-8">
                    <label for="tarifa_monto" class="form-label">Monto de la Tarifa (*)</label>
                    <input type="number" id="tarifa_monto" name="tarifa_monto" class="form-control" min="1" step="0.01" value="<?= e((string)($user['tarifa_monto'] ?? '')) ?>" placeholder="Ej: 1500.00">
                </div>
                <div id="tarifaSplitPreview" class="form-text mb-0"></div>
            </div>

            <div class="form-action-buttons">
                <button type="submit" class="btn btn-primary form-action-btn-primary">
                    Guardar Cambios
                </button>
                <a href="<?= url('perfil') ?>" class="btn btn-outline form-action-btn-secondary">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
