<?php require __DIR__ . '/_nav.php'; ?>

<div class="card card-padded">
    <div class="flex-between flex-wrap gap-md mb-20">
        <h2 class="card-title mb-0">
            <span class="material-symbols-rounded icon-primary">storefront</span>
            <span>Comercios Locales Verificados B2B (M1)</span>
        </h2>

        <!-- Filtros Rápidos -->
        <div class="flex-center gap-xs flex-wrap">
            <a href="<?= url('admin/comercios?estado=pendiente_revision') ?>"
               class="badge <?= ($estadoFiltro === 'pendiente_revision') ? 'badge-gold' : 'badge-muted' ?>">
                Pendientes
            </a>
            <a href="<?= url('admin/comercios?estado=aprobado') ?>"
               class="badge <?= ($estadoFiltro === 'aprobado') ? 'badge-green' : 'badge-muted' ?>">
                Aprobados
            </a>
            <a href="<?= url('admin/comercios?estado=rechazado') ?>"
               class="badge <?= ($estadoFiltro === 'rechazado') ? 'badge-terracotta' : 'badge-muted' ?>">
                Rechazados
            </a>
            <a href="<?= url('admin/comercios?estado=todos') ?>"
               class="badge <?= ($estadoFiltro === 'todos') ? 'badge-green' : 'badge-muted' ?>">
                Todos
            </a>
        </div>
    </div>

    <?php if (empty($list)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">
                <span class="material-symbols-rounded lg">storefront</span>
            </div>
            <h3 class="empty-state-title">No hay solicitudes comerciales en esta sección</h3>
            <p class="empty-state-desc">Las solicitudes de registro para Comercios B2B aparecerán aquí para su validación.</p>
        </div>
    <?php else: ?>
        <div class="proposal-items-select-list">
            <?php foreach ($list as $item): ?>
                <div class="deal-summary-card">
                    <div class="flex-between flex-wrap gap-md mb-12">
                        <div class="flex-center gap-md">
                            <img src="<?= avatar_url($item['avatar']) ?>"
                                 alt="<?= e($item['nombre_comercio']) ?>"
                                 class="avatar avatar-md"
                                 data-fallback="avatar">
                            <div>
                                <div class="flex-center gap-sm flex-wrap">
                                    <strong class="product-title mb-0"><?= e($item['nombre_comercio']) ?></strong>
                                    <span class="badge badge-muted">RNC: <?= e($item['rnc_comercio']) ?></span>
                                </div>
                                <div class="profile-location-text mt-4">
                                    <span>Representante: <?= e($item['nombre']) ?> (<?= e($item['telefono']) ?>)</span> &bull;
                                    <span>Rubro: <?= e($item['b2b_categoria']) ?></span> &bull;
                                    <span><?= e($item['provincia_nombre'] ?? 'RD') ?></span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <?php if ($item['b2b_estado'] === 'pendiente_revision'): ?>
                                <span class="badge badge-gold">Pendiente</span>
                            <?php elseif ($item['b2b_estado'] === 'aprobado'): ?>
                                <span class="badge badge-green">Aprobado</span>
                            <?php else: ?>
                                <span class="badge badge-terracotta">Rechazado</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="b2b-storefront-details mb-16">
                        <div class="b2b-meta-row">
                            <span class="material-symbols-rounded sm">schedule</span>
                            <span>Horario: <?= e($item['b2b_horario'] ?? 'No especificado') ?></span>
                        </div>
                        <?php if (!empty($item['b2b_whatsapp'])): ?>
                            <div class="b2b-meta-row">
                                <span class="material-symbols-rounded sm">chat</span>
                                <span>WhatsApp: <?= e($item['b2b_whatsapp']) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if ($item['b2b_estado'] === 'aprobado' && !empty($item['b2b_slug'])): ?>
                            <a href="<?= url('comercio/' . $item['b2b_slug']) ?>" target="_blank" class="detail-back-link">
                                <span class="material-symbols-rounded sm">open_in_new</span>
                                <span>Ver Vitrina Pública</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <?php if ($item['b2b_estado'] === 'pendiente_revision'): ?>
                        <div class="flex-between flex-wrap gap-md pt-12 border-top">
                            <form action="<?= url('admin/comercios/aprobar/' . $item['id']) ?>" method="POST" class="inline-flex">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-primary btn-auto">
                                    <span class="material-symbols-rounded sm">check_circle</span>
                                    <span>Aprobar Comercio B2B (+50 pts)</span>
                                </button>
                            </form>

                            <form action="<?= url('admin/comercios/rechazar/' . $item['id']) ?>" method="POST" class="chat-input-form flex-1">
                                <?= csrf_field() ?>
                                <input type="text" name="motivo" required placeholder="Motivo del rechazo (ej. RNC inválido)" class="form-control">
                                <button type="submit" class="btn btn-secondary btn-auto">
                                    <span class="material-symbols-rounded sm">cancel</span>
                                    <span>Rechazar</span>
                                </button>
                            </form>
                        </div>
                    <?php elseif ($item['b2b_estado'] === 'rechazado' && !empty($item['b2b_motivo_rechazo'])): ?>
                        <div class="form-text text-danger mb-0">
                            Motivo registrado: <?= e($item['b2b_motivo_rechazo']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
