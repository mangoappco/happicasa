<?php require __DIR__ . '/_nav.php'; ?>

<div class="card card-padded">
    <!-- Pestañas de Moderación -->
    <div class="flex-between flex-wrap gap-md mb-20 pb-12 border-bottom">
        <div class="flex-center gap-xs">
            <a href="<?= url('admin/moderacion?tab=publicaciones') ?>" 
               class="badge admin-tab-link <?= ($tab === 'publicaciones') ? 'badge-green' : 'badge-muted' ?>">
                <span class="material-symbols-rounded sm">inventory_2</span>
                <span>Publicaciones</span>
            </a>

            <a href="<?= url('admin/moderacion?tab=usuarios') ?>" 
               class="badge admin-tab-link <?= ($tab === 'usuarios') ? 'badge-green' : 'badge-muted' ?>">
                <span class="material-symbols-rounded sm">people</span>
                <span>Usuarios & Comunidad</span>
            </a>
        </div>

        <!-- Buscador -->
        <form action="<?= url('admin/moderacion') ?>" method="GET" class="chat-input-form">
            <input type="hidden" name="tab" value="<?= e($tab) ?>">
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="Buscar por nombre, teléfono o título..." class="form-control">
            <button type="submit" class="btn btn-secondary btn-auto">
                <span class="material-symbols-rounded sm">search</span>
            </button>
        </form>
    </div>

    <?php if ($tab === 'publicaciones'): ?>
        <!-- Listado Estructurado de Publicaciones (Cero Tablas Rotas en Móvil) -->
        <?php if (empty($items)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <span class="material-symbols-rounded lg">inventory_2</span>
                </div>
                <h3 class="empty-state-title">No hay publicaciones con esos criterios</h3>
                <p class="empty-state-desc">Prueba cambiando el texto de búsqueda o el filtro de estado.</p>
            </div>
        <?php else: ?>
            <div class="data-list">
                <?php foreach ($items as $pub): ?>
                    <div class="data-list-row">
                        <div class="barter-item-card-row">
                            <img src="<?= publication_img_url($pub) ?>" 
                                 alt="<?= e($pub['titulo']) ?>" 
                                 class="item-thumb-sm"
                                 data-fallback="<?= ($pub['tipo'] ?? 'bien') === 'talento' ? 'talento' : 'bien' ?>">
                            <div class="flex-1 min-w-0">
                                <a href="<?= url('publicacion/' . $pub['slug']) ?>" target="_blank" class="product-title">
                                    <?= e($pub['titulo']) ?>
                                    <span class="material-symbols-rounded sm">open_in_new</span>
                                </a>
                                <div class="profile-location-text mt-4">
                                    Autor: <?= e($pub['autor_nombre']) ?> &bull; <?= e($pub['provincia_nombre']) ?>
                                </div>
                            </div>
                        </div>

                        <div class="data-list-actions flex-center gap-sm">
                            <?php if ($pub['estado'] === 'activa'): ?>
                                <span class="badge badge-green">Activa</span>
                            <?php elseif ($pub['estado'] === 'pausada'): ?>
                                <span class="badge badge-muted">Pausada</span>
                            <?php else: ?>
                                <span class="badge badge-terracotta"><?= e($pub['estado']) ?></span>
                            <?php endif; ?>

                            <!-- Acciones de Estado -->
                            <form action="<?= url('admin/moderacion/publicacion/' . $pub['id']) ?>" method="POST" class="inline-flex">
                                <?= csrf_field() ?>
                                <?php if ($pub['estado'] === 'activa'): ?>
                                    <input type="hidden" name="estado" value="pausada">
                                    <button type="submit" class="btn btn-secondary btn-auto btn-sm" title="Pausar publicación">
                                        <span class="material-symbols-rounded sm">pause</span>
                                        <span>Pausar</span>
                                    </button>
                                <?php else: ?>
                                    <input type="hidden" name="estado" value="activa">
                                    <button type="submit" class="btn btn-secondary btn-auto btn-sm" title="Activar publicación">
                                        <span class="material-symbols-rounded sm">play_arrow</span>
                                        <span>Activar</span>
                                    </button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <!-- Listado Estructurado de Usuarios (Cero Tablas Rotas en Móvil) -->
        <?php if (empty($items)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <span class="material-symbols-rounded lg">person_search</span>
                </div>
                <h3 class="empty-state-title">No hay usuarios con esos criterios</h3>
                <p class="empty-state-desc">Intenta buscar por otro número de teléfono o nombre.</p>
            </div>
        <?php else: ?>
            <div class="data-list">
                <?php foreach ($items as $u): ?>
                    <div class="data-list-row">
                        <div class="flex-1 min-w-0">
                            <div class="flex-center gap-sm justify-start">
                                <strong class="product-title mb-0"><?= e($u['nombre']) ?></strong>
                                <?php if ($u['kyc_nivel'] === 'nivel_2_identidad'): ?>
                                    <span class="material-symbols-rounded filled sm icon-gold" title="Verificado Cédula">verified</span>
                                <?php endif; ?>
                                <span class="badge badge-muted"><?= e($u['rol']) ?></span>
                            </div>
                            <div class="profile-location-text mt-4">
                                <span><?= e($u['telefono']) ?></span> &bull;
                                <span><?= (int)$u['reputacion_puntos'] ?> pts</span> &bull;
                                <span><?= e($u['provincia_nombre'] ?? 'Sin provincia') ?></span>
                            </div>
                        </div>

                        <div class="data-list-actions flex-center gap-sm">
                            <?php if ($u['estado'] === 'activo'): ?>
                                <span class="badge badge-green">Activo</span>
                            <?php elseif ($u['estado'] === 'suspendido'): ?>
                                <span class="badge badge-gold">Suspendido</span>
                            <?php else: ?>
                                <span class="badge badge-terracotta">Bloqueado</span>
                            <?php endif; ?>

                            <!-- Botón Cambiar Estado de Usuario -->
                            <form action="<?= url('admin/moderacion/usuario/' . $u['id']) ?>" method="POST" class="inline-flex">
                                <?= csrf_field() ?>
                                <?php if ($u['estado'] === 'activo'): ?>
                                    <input type="hidden" name="estado" value="suspendido">
                                    <button type="submit" class="btn btn-secondary btn-auto btn-sm" title="Suspender cuenta de usuario">
                                        <span class="material-symbols-rounded sm">block</span>
                                        <span>Suspender</span>
                                    </button>
                                <?php else: ?>
                                    <input type="hidden" name="estado" value="activo">
                                    <button type="submit" class="btn btn-secondary btn-auto btn-sm" title="Reactivar usuario">
                                        <span class="material-symbols-rounded sm">check_circle</span>
                                        <span>Reactivar</span>
                                    </button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
