<?php require __DIR__ . '/_nav.php'; ?>

<div class="card card-padded">
    <div class="flex-between flex-wrap gap-md mb-20">
        <h2 class="card-title mb-0">
            <span class="material-symbols-rounded filled icon-accent">bolt</span>
            <span>Gestión de Impulsores M2: "Disponible Hoy"</span>
        </h2>

        <!-- Filtros Rápidos -->
        <div class="flex-center gap-xs flex-wrap">
            <a href="<?= url('admin/destacados?estado=pendiente') ?>" 
               class="badge <?= ($estadoFiltro === 'pendiente') ? 'badge-terracotta' : 'badge-muted' ?>">
                Pendientes
            </a>
            <a href="<?= url('admin/destacados?estado=aprobado') ?>" 
               class="badge <?= ($estadoFiltro === 'aprobado') ? 'badge-green' : 'badge-muted' ?>">
                Aprobados
            </a>
            <a href="<?= url('admin/destacados?estado=rechazado') ?>" 
               class="badge <?= ($estadoFiltro === 'rechazado') ? 'badge-terracotta' : 'badge-muted' ?>">
                Rechazados
            </a>
            <a href="<?= url('admin/destacados?estado=todos') ?>" 
               class="badge <?= ($estadoFiltro === 'todos') ? 'badge-green' : 'badge-muted' ?>">
                Todos
            </a>
        </div>
    </div>

    <?php if (empty($solicitudes)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">
                <span class="material-symbols-rounded filled lg icon-accent">bolt</span>
            </div>
            <h3 class="empty-state-title">No hay solicitudes de destacado en esta sección</h3>
            <p class="empty-state-desc">Todos los paquetes de "Disponible Hoy" han sido procesados.</p>
        </div>
    <?php else: ?>
        <div class="proposal-items-select-list">
            <?php foreach ($solicitudes as $req): ?>
                <div class="deal-summary-card">
                    <div class="flex-between flex-wrap gap-md mb-16">
                        <!-- Información de la Publicación -->
                        <div class="deal-item-row flex-1 min-w-0">
                            <img src="<?= uploads_url($req['publicacion_imagen'], 'bien') ?>" 
                                 alt="<?= e($req['publicacion_titulo']) ?>" 
                                 class="proposal-target-img"
                                 data-fallback="bien">
                            <div class="flex-1 min-w-0">
                                <a href="<?= url('publicacion/' . $req['publicacion_slug']) ?>" target="_blank" class="product-title">
                                    <?= e($req['publicacion_titulo']) ?>
                                    <span class="material-symbols-rounded sm">open_in_new</span>
                                </a>
                                <div class="profile-location-text mt-4">
                                    <span>Solicitado por: <strong><?= e($req['usuario_nombre']) ?></strong></span> &bull;
                                    <span><span class="material-symbols-rounded sm">phone</span> <?= e($req['usuario_telefono']) ?></span>
                                </div>
                                <div class="form-text mt-4 mb-0">
                                    Fecha solicitud: <?= date('d/m/Y H:i', strtotime($req['creado_en'])) ?>
                                </div>
                            </div>
                        </div>

                        <!-- Estado y Monto -->
                        <div class="text-right">
                            <div class="mb-4">
                                <?php if ($req['estado'] === 'aprobado'): ?>
                                    <span class="badge badge-green">
                                        <span class="material-symbols-rounded filled sm">bolt</span>
                                        <span>Activo hasta <?= date('d/m/Y', strtotime($req['vence_en'])) ?></span>
                                    </span>
                                <?php elseif ($req['estado'] === 'pendiente'): ?>
                                    <span class="badge badge-terracotta">
                                        <span class="material-symbols-rounded filled sm">hourglass_top</span>
                                        <span>Pendiente de Aprobación</span>
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-muted">Rechazado</span>
                                <?php endif; ?>
                            </div>
                            <strong class="detail-price-rd">
                                RD$ <?= number_format((float)$req['monto_rd'], 2) ?>
                            </strong>
                            <div class="form-text mb-0">
                                Paquete: <strong><?= (int)$req['dias_duracion'] ?> Días</strong> (<?= e($req['metodo_pago']) ?>)
                            </div>
                        </div>
                    </div>

                    <!-- Comprobante de Pago y Referencia -->
                    <div class="deal-summary-card flex-between flex-wrap gap-md mb-16">
                        <div>
                            <span class="metric-lbl">REFERENCIA DE TRANSACCIÓN:</span>
                            <span class="font-bold icon-primary">
                                <?= e($req['referencia_pago'] ?? 'Sin referencia textual') ?>
                            </span>
                        </div>

                        <?php if (!empty($req['comprobante_imagen'])): ?>
                            <a href="<?= uploads_url($req['comprobante_imagen']) ?>" target="_blank" class="btn btn-secondary btn-auto btn-sm">
                                <span class="material-symbols-rounded sm">receipt_long</span>
                                <span>Ver Comprobante Bancario</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($req['notas_admin'])): ?>
                        <div class="form-text mb-12">
                            <strong>Notas de administración:</strong> <?= e($req['notas_admin']) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Acciones de Aprobación / Rechazo -->
                    <?php if ($req['estado'] === 'pendiente'): ?>
                        <div class="flex-between flex-wrap gap-md pt-14 border-top">
                            <!-- Formulario Rechazo -->
                            <form action="<?= url('admin/destacados/rechazar/' . $req['id']) ?>" method="POST" class="chat-input-form flex-1">
                                <?= csrf_field() ?>
                                <input type="text" name="notas_admin" placeholder="Motivo de rechazo (ej: transferencia no localizada)..." 
                                       required class="form-control">
                                <button type="submit" class="btn btn-secondary btn-auto">
                                    <span class="material-symbols-rounded sm">close</span>
                                    <span>Rechazar</span>
                                </button>
                            </form>

                            <!-- Formulario Aprobación -->
                            <form action="<?= url('admin/destacados/aprobar/' . $req['id']) ?>" method="POST" data-confirm="¿Confirmas que el pago fue recibido? La publicación se destacará por <?= (int)$req['dias_duracion'] ?> días.">
                                <?= csrf_field() ?>
                                <input type="hidden" name="notas_admin" value="Pago validado con éxito.">
                                <button type="submit" class="btn btn-accent btn-auto">
                                    <span class="material-symbols-rounded filled sm">bolt</span>
                                    <span>Aprobar Impulso (<?= (int)$req['dias_duracion'] ?> Días)</span>
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
