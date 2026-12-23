<?php require __DIR__ . '/_nav.php'; ?>

<div class="card card-padded">
    <div class="flex-between flex-wrap gap-md mb-20">
        <h2 class="card-title mb-0">
            <span class="material-symbols-rounded filled icon-gold">verified</span>
            <span>Solicitudes de Verificación KYC (Cédula RD)</span>
        </h2>

        <!-- Filtros Rápidos -->
        <div class="flex-center gap-xs flex-wrap">
            <a href="<?= url('admin/kyc?estado=pendiente_revision') ?>" 
               class="badge <?= ($estadoFiltro === 'pendiente_revision') ? 'badge-gold' : 'badge-muted' ?>">
                Pendientes
            </a>
            <a href="<?= url('admin/kyc?estado=aprobado') ?>" 
               class="badge <?= ($estadoFiltro === 'aprobado') ? 'badge-green' : 'badge-muted' ?>">
                Aprobados
            </a>
            <a href="<?= url('admin/kyc?estado=rechazado') ?>" 
               class="badge <?= ($estadoFiltro === 'rechazado') ? 'badge-terracotta' : 'badge-muted' ?>">
                Rechazados
            </a>
            <a href="<?= url('admin/kyc?estado=todos') ?>" 
               class="badge <?= ($estadoFiltro === 'todos') ? 'badge-green' : 'badge-muted' ?>">
                Todos
            </a>
        </div>
    </div>

    <?php if (empty($list)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">
                <span class="material-symbols-rounded lg">verified</span>
            </div>
            <h3 class="empty-state-title">No hay solicitudes en esta sección</h3>
            <p class="empty-state-desc">Todas las verificaciones de identidad con Cédula RD están al día.</p>
        </div>
    <?php else: ?>
        <div class="proposal-items-select-list">
            <?php foreach ($list as $item): ?>
                <div class="deal-summary-card">
                    <div class="flex-between flex-wrap gap-md mb-16">
                        <div>
                            <div class="flex-center gap-sm">
                                <strong class="product-title mb-0"><?= e($item['nombre']) ?></strong>
                                <?php if ($item['kyc_estado'] === 'aprobado'): ?>
                                    <span class="badge badge-gold">
                                        <span class="material-symbols-rounded filled sm">verified</span>
                                        <span>Nivel 2 Aprobado</span>
                                    </span>
                                <?php elseif ($item['kyc_estado'] === 'pendiente_revision'): ?>
                                    <span class="badge badge-terracotta">
                                        <span class="material-symbols-rounded filled sm">hourglass_top</span>
                                        <span>Pendiente de Revisión</span>
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-muted">Rechazado</span>
                                <?php endif; ?>
                            </div>
                            <div class="profile-location-text gap-md mt-4 flex-wrap">
                                <span><span class="material-symbols-rounded sm">phone</span> <?= e($item['telefono']) ?></span>
                                <?php if (!empty($item['provincia_nombre'])): ?>
                                    <span><span class="material-symbols-rounded sm">location_on</span> <?= e($item['municipio_nombre'] ?? $item['provincia_nombre']) ?></span>
                                <?php endif; ?>
                                <span><span class="material-symbols-rounded sm">calendar_today</span> <?= date('d/m/Y H:i', strtotime($item['actualizado_en'] ?? $item['creado_en'])) ?></span>
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="form-text mb-0">Número de Cédula</span>
                            <strong class="font-bold icon-primary">
                                <?= e($item['cedula_numero'] ?? 'No especificado') ?>
                            </strong>
                        </div>
                    </div>

                    <!-- Visualizador de Fotos de Cédula Frontal y Dorsal -->
                    <div class="grid-2 mb-20">
                        <!-- Foto Frontal -->
                        <div class="deal-summary-card text-center">
                            <span class="metric-lbl mb-8">
                                FOTO FRONTAL DE LA CÉDULA
                            </span>
                            <?php if (!empty($item['cedula_foto_frontal'])): ?>
                                <a href="<?= uploads_url($item['cedula_foto_frontal']) ?>" target="_blank" title="Clic para ampliar">
                                    <img src="<?= uploads_url($item['cedula_foto_frontal'], 'general') ?>" 
                                         alt="Cédula Frontal" 
                                         class="admin-banner-preview-thumb w-full"
                                         data-fallback="general">
                                </a>
                                <span class="form-text mt-4">Clic para ampliar en nueva pestaña</span>
                            <?php else: ?>
                                <div class="form-text py-20">
                                    Foto frontal no disponible
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Foto Reverso -->
                        <div class="deal-summary-card text-center">
                            <span class="metric-lbl mb-8">
                                FOTO DORSAL (REVERSO CON CÓDIGO)
                            </span>
                            <?php if (!empty($item['cedula_foto_reverso'])): ?>
                                <a href="<?= uploads_url($item['cedula_foto_reverso']) ?>" target="_blank" title="Clic para ampliar">
                                    <img src="<?= uploads_url($item['cedula_foto_reverso'], 'general') ?>" 
                                         alt="Cédula Reverso" 
                                         class="admin-banner-preview-thumb w-full"
                                         data-fallback="general">
                                </a>
                                <span class="form-text mt-4">Clic para ampliar en nueva pestaña</span>
                            <?php else: ?>
                                <div class="form-text py-20">
                                    Foto dorsal no disponible
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($item['credencial_archivo'])): ?>
                        <div class="deal-summary-card mb-16">
                            <div class="flex-between flex-wrap gap-md mb-8">
                                <div>
                                    <strong>Título / Diploma / Certificado (Almacenamiento Privado)</strong>
                                    <?php if (!empty($item['titulo_especialidad'])): ?>
                                        <div class="form-text mb-0">Especialidad: <?= e($item['titulo_especialidad']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-center gap-sm">
                                    <span class="badge badge-muted">Estado: <?= e(ucfirst((string)($item['credencial_estado'] ?? 'pendiente'))) ?></span>
                                    <a href="<?= uploads_url($item['credencial_archivo']) ?>" target="_blank" class="btn btn-secondary btn-sm btn-auto">
                                        <span class="material-symbols-rounded sm">description</span>
                                        <span>Abrir Credencial</span>
                                    </a>
                                </div>
                            </div>
                            <?php if (($item['credencial_estado'] ?? '') !== 'aprobado'): ?>
                                <div class="flex-between flex-wrap gap-md pt-8 border-top">
                                    <form action="<?= url('admin/credencial/rechazar/' . $item['id']) ?>" method="POST" class="chat-input-form flex-1">
                                        <?= csrf_field() ?>
                                        <input type="text" name="motivo_rechazo" placeholder="Motivo de rechazo de credencial..." required class="form-control">
                                        <button type="submit" class="btn btn-secondary btn-auto">Rechazar Título</button>
                                    </form>
                                    <form action="<?= url('admin/credencial/aprobar/' . $item['id']) ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-primary btn-auto">Aprobar Título / Credencial</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($item['kyc_motivo_rechazo'])): ?>
                        <div class="alert alert-error mb-16">
                            <strong>Motivo de rechazo registrado:</strong> <?= e($item['kyc_motivo_rechazo']) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Acciones de Aprobación / Rechazo -->
                    <?php if ($item['kyc_estado'] === 'pendiente_revision' || $item['kyc_estado'] === 'rechazado'): ?>
                        <div class="flex-between flex-wrap gap-md pt-14 border-top">
                            <!-- Formulario Rechazo -->
                            <form action="<?= url('admin/kyc/rechazar/' . $item['id']) ?>" method="POST" class="chat-input-form flex-1">
                                <?= csrf_field() ?>
                                <input type="text" name="motivo" placeholder="Motivo de rechazo (ej: fotos ilegibles)..." 
                                       required class="form-control">
                                <button type="submit" class="btn btn-secondary btn-auto">
                                    <span class="material-symbols-rounded sm">close</span>
                                    <span>Rechazar</span>
                                </button>
                            </form>

                            <!-- Formulario Aprobación -->
                            <form action="<?= url('admin/kyc/aprobar/' . $item['id']) ?>" method="POST" data-confirm="¿Confirmas que los datos y fotos de la cédula son legítimos? Se otorgará Nivel 2 y 50 puntos de reputación.">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-primary btn-auto">
                                    <span class="material-symbols-rounded filled sm">verified</span>
                                    <span>Aprobar Cédula (Nivel 2)</span>
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
