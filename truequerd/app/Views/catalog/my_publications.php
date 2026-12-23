<div class="barter-list-container">
    <div class="barter-header-row">
        <div>
            <h1 class="barter-header-title">
                <span class="material-symbols-rounded icon-primary">inventory_2</span>
                <span>Mis Publicaciones</span>
            </h1>
            <p class="barter-header-desc">
                Gestiona tus ofertas activas y dales mayor visibilidad en tu comunidad.
            </p>
        </div>
        <a href="<?= url('publicar') ?>" class="btn btn-accent btn-auto btn-sm">
            <span class="material-symbols-rounded sm">add_circle</span>
            <span>Publicar Ítem</span>
        </a>
    </div>

    <?php if (empty($items)): ?>
        <div class="empty-state card card-padded">
            <div class="empty-state-icon">
                <span class="material-symbols-rounded lg">inventory_2</span>
            </div>
            <h2 class="empty-state-title">Aún no tienes ofertas publicadas</h2>
            <p class="empty-state-desc">
                Publica un bien que no uses o tus horas de talento para comenzar a intercambiar en tu provincia.
            </p>
            <a href="<?= url('publicar') ?>" class="btn btn-primary btn-auto">
                <span class="material-symbols-rounded sm">add_circle</span>
                <span>Publicar mi primer ítem</span>
            </a>
        </div>
    <?php else: ?>
        <div class="data-list">
            <?php foreach ($items as $item): ?>
                <div class="data-list-row">
                    <div class="barter-item-card-row">
                        <img src="<?= publication_img_url($item) ?>" 
                             alt="<?= e($item['titulo']) ?>" 
                             class="item-thumb-sm"
                             data-fallback="<?= ($item['tipo'] ?? 'bien') === 'talento' ? 'talento' : 'bien' ?>">

                        <div class="flex-1 min-w-0">
                            <div class="flex-between mb-4">
                                <span class="badge badge-muted">
                                    <span class="material-symbols-rounded sm"><?= ($item['tipo'] === 'bien') ? 'inventory_2' : 'handyman' ?></span>
                                    <span><?= ($item['tipo'] === 'bien') ? 'Bien' : 'Talento' ?></span>
                                </span>
                                <span class="badge badge-green">
                                    <?= ucfirst($item['estado']) ?>
                                </span>
                                <?php if (!empty($item['disponible_hoy'])): ?>
                                    <span class="badge badge-terracotta">
                                        <span class="material-symbols-rounded filled sm">bolt</span>
                                        <span>Hoy</span>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h3 class="product-title mb-4">
                                <a href="<?= url('publicacion/' . $item['slug']) ?>">
                                    <?= e($item['titulo']) ?>
                                </a>
                            </h3>

                            <div class="profile-location-text">
                                <?= e($item['municipio_nombre']) ?>, <?= e($item['provincia_nombre']) ?> &bull; <?= (int)$item['visualizaciones'] ?> vistas
                            </div>
                        </div>
                    </div>

                    <div class="data-list-actions">
                        <?php if (empty($item['disponible_hoy'])): ?>
                            <a href="<?= url('publicacion/destacar/' . $item['id']) ?>" class="btn btn-secondary btn-auto btn-sm">
                                <span class="material-symbols-rounded filled sm icon-accent">bolt</span>
                                <span>Impulsar</span>
                            </a>
                        <?php endif; ?>

                        <a href="<?= url('publicacion/' . $item['slug']) ?>" class="btn btn-outline btn-auto btn-sm">
                            <span>Ver</span>
                            <span class="material-symbols-rounded sm">arrow_forward</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
