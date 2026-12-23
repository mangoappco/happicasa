<div class="form-page-container">
    <div class="mb-16">
        <a href="<?= url('perfil') ?>" class="detail-back-link">
            <span class="material-symbols-rounded sm">arrow_back</span>
            <span>Volver a mi perfil</span>
        </a>
    </div>

    <div class="card card-padded">
        <h1 class="page-heading mb-8">Cuenta Comercio Local (B2B)</h1>
        <p class="profile-location-text mb-24">
            Habilita tu negocio dominicano en el directorio oficial, muestra tu RNC verificado y obtén una vitrina pública para intercambiar inventario o servicios corporativos.
        </p>

        <?php $b2bEstado = $user['b2b_estado'] ?? 'no_solicitado'; ?>

        <?php if ($b2bEstado === 'aprobado' && !empty($user['es_comercio_b2b'])): ?>
            <div class="b2b-status-banner approved">
                <span class="material-symbols-rounded filled icon-primary">verified</span>
                <div class="flex-1">
                    <strong>Comercio B2B Activo y Verificado</strong>
                    <div class="form-text mb-8">Tu vitrina pública está visible en el directorio de República Dominicana.</div>
                    <?php if (!empty($user['b2b_slug'])): ?>
                        <a href="<?= url('comercio/' . $user['b2b_slug']) ?>" class="btn btn-primary btn-auto btn-sm">
                            <span class="material-symbols-rounded sm">storefront</span>
                            <span>Ver mi Vitrina Pública</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php elseif ($b2bEstado === 'pendiente_revision'): ?>
            <div class="b2b-status-banner pending">
                <span class="material-symbols-rounded icon-gold">hourglass_top</span>
                <div>
                    <strong>Solicitud en Revisión</strong>
                    <div class="form-text mb-0">Nuestro equipo administrativo está validando los datos y el RNC de tu comercio.</div>
                </div>
            </div>
        <?php elseif ($b2bEstado === 'rechazado'): ?>
            <div class="b2b-status-banner rejected">
                <span class="material-symbols-rounded icon-danger">error</span>
                <div>
                    <strong>Solicitud Observada / Rechazada</strong>
                    <div class="form-text mb-0">Motivo: <?= e($user['b2b_motivo_rechazo'] ?? 'Verifica los datos ingresados.') ?></div>
                </div>
            </div>
        <?php endif; ?>

        <form action="<?= url('perfil/comercio') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="nombre_comercio" class="form-label">Nombre Comercial / Razón Social</label>
                <input type="text"
                       id="nombre_comercio"
                       name="nombre_comercio"
                       class="form-control"
                       required
                       minlength="3"
                       value="<?= e($user['nombre_comercio'] ?? '') ?>"
                       placeholder="Ej: Ferretería Cibao Central, Taller Automotriz Duarte...">
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="rnc_comercio" class="form-label">RNC o Cédula Comercial</label>
                    <input type="text"
                           id="rnc_comercio"
                           name="rnc_comercio"
                           class="form-control"
                           required
                           value="<?= e($user['rnc_comercio'] ?? '') ?>"
                           placeholder="Ej: 1-30-45678-9 o 001-1234567-8">
                    <div class="form-text">Validado contra registro DGII / Identidad local.</div>
                </div>

                <div class="form-group">
                    <label for="b2b_categoria" class="form-label">Rubro o Sector Comercial</label>
                    <select id="b2b_categoria" name="b2b_categoria" class="form-control" required>
                        <option value="">Selecciona un sector...</option>
                        <?php
                            $rubros = [
                                'Ferretería y Construcción',
                                'Tecnología y Electrónica',
                                'Hogar, Muebles y Decoración',
                                'Automotriz y Repuestos',
                                'Moda, Calzado y Textil',
                                'Gastronomía y Alimentos',
                                'Salud, Belleza y Estética',
                                'Educación, Librería y Papelería',
                                'Servicios Técnicos y Profesionales',
                                'Otros Comercios'
                            ];
                            $actualRubro = $user['b2b_categoria'] ?? '';
                        ?>
                        <?php foreach ($rubros as $rubro): ?>
                            <option value="<?= e($rubro) ?>" <?= ($actualRubro === $rubro) ? 'selected' : '' ?>>
                                <?= e($rubro) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="b2b_horario" class="form-label">Horario de Atención</label>
                    <input type="text"
                           id="b2b_horario"
                           name="b2b_horario"
                           class="form-control"
                           required
                           value="<?= e($user['b2b_horario'] ?? '') ?>"
                           placeholder="Ej: Lun-Sáb 8:30 AM - 6:00 PM">
                </div>

                <div class="form-group">
                    <label for="b2b_whatsapp" class="form-label">WhatsApp Comercial (Opcional)</label>
                    <input type="text"
                           id="b2b_whatsapp"
                           name="b2b_whatsapp"
                           class="form-control"
                           value="<?= e($user['b2b_whatsapp'] ?? $user['telefono'] ?? '') ?>"
                           placeholder="Ej: +18095551234">
                </div>
            </div>

            <div class="form-action-buttons mt-20">
                <a href="<?= url('perfil') ?>" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">
                    <span class="material-symbols-rounded sm">storefront</span>
                    <span><?= ($b2bEstado === 'aprobado') ? 'Actualizar Datos del Comercio' : 'Enviar Solicitud de Comercio B2B' ?></span>
                </button>
            </div>
        </form>
    </div>
</div>
