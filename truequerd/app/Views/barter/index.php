<div class="barter-list-container">
    <div class="barter-header-row">
        <div>
            <h1 class="barter-header-title">
                <span class="material-symbols-rounded icon-primary">handshake</span>
                <span>Mis Trueques y Negociaciones</span>
            </h1>
            <p class="barter-header-desc">
                Chatea con otros miembros, acuerda puntos de entrega y valida con PIN.
            </p>
        </div>
        <a href="<?= url('catalogo') ?>" class="btn btn-outline btn-auto btn-sm">
            <span class="material-symbols-rounded sm">explore</span>
            <span>Explorar</span>
        </a>
    </div>

    <?php if (empty($proposals)): ?>
        <div class="empty-state card card-padded">
            <div class="empty-state-icon">
                <span class="material-symbols-rounded lg">chat_bubble_outline</span>
            </div>
            <h2 class="empty-state-title">No tienes trueques activos aún</h2>
            <p class="empty-state-desc">
                Explora el catálogo de tu provincia y haz tu primera propuesta de intercambio directo o mixto.
            </p>
            <a href="<?= url('catalogo') ?>" class="btn btn-primary btn-auto">
                <span class="material-symbols-rounded sm">explore</span>
                <span>Explorar ofertas en mi zona</span>
            </a>
        </div>
    <?php else: ?>
        <div class="data-list">
            <?php foreach ($proposals as $prop): ?>
                <?php 
                    $isProposer = ((int)$prop['usuario_proponente_id'] === $userId);
                    $partnerName = $isProposer ? $prop['receptor_nombre'] : $prop['proponente_nombre'];
                    $roleLabel = $isProposer ? 'Propuesta enviada a' : 'Propuesta recibida de';
                ?>
                <div class="data-list-row">
                    
                    <div class="barter-item-card-row">
                        <img src="<?= uploads_url($prop['target_imagen'], 'bien') ?>" 
                             alt="<?= e($prop['target_titulo']) ?>" 
                             class="barter-item-thumb"
                             data-fallback="bien">

                        <div class="flex-1 min-w-0">
                            <div class="flex-between mb-4">
                                <span class="badge badge-muted">
                                    <?= e($prop['codigo_propuesta']) ?>
                                </span>

                                <?php if ($prop['estado'] === 'pendiente'): ?>
                                    <span class="badge badge-muted">
                                        <span class="material-symbols-rounded sm">schedule</span>
                                        <span>Pendiente</span>
                                    </span>
                                <?php elseif ($prop['estado'] === 'aceptada'): ?>
                                    <span class="badge badge-green">
                                        <span class="material-symbols-rounded filled sm">check_circle</span>
                                        <span>Aceptada</span>
                                    </span>
                                <?php elseif ($prop['estado'] === 'en_negociacion'): ?>
                                    <span class="badge badge-terracotta">
                                        <span class="material-symbols-rounded sm">chat</span>
                                        <span>En Chat</span>
                                    </span>
                                <?php elseif ($prop['estado'] === 'completada'): ?>
                                    <span class="badge badge-green">
                                        <span class="material-symbols-rounded filled sm">verified</span>
                                        <span>Completada</span>
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-muted">
                                        <?= ucfirst($prop['estado']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h3 class="product-title mb-4">
                                <?= e($prop['target_titulo']) ?>
                            </h3>

                            <div class="profile-location-text">
                                <?= $roleLabel ?>: <strong><?= e($partnerName) ?></strong>
                            </div>
                        </div>
                    </div>

                    <!-- Botón de Acción -->
                    <div class="data-list-actions">
                        <a href="<?= url('trueque/chat/' . $prop['id']) ?>" class="btn btn-secondary btn-auto btn-sm">
                            <span class="material-symbols-rounded sm">chat</span>
                            <span>Abrir Chat & Cierre</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
