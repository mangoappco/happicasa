<div class="catalog-container">
    <div class="mb-16">
        <a href="<?= url('comercios') ?>" class="detail-back-link">
            <span class="material-symbols-rounded sm">arrow_back</span>
            <span>Directorio de Comercios</span>
        </a>
    </div>

    <!-- Cabecera Limpia de Vitrina Comercial (Sin Card-itis) -->
    <section class="b2b-storefront-header">
        <div class="b2b-storefront-identity">
            <img src="<?= avatar_url($store['avatar']) ?>"
                 alt="<?= e($store['nombre_comercio']) ?>"
                 class="avatar avatar-lg"
                 data-fallback="avatar">

            <div class="flex-1 min-w-0">
                <h1 class="b2b-storefront-title"><?= e($store['nombre_comercio']) ?></h1>

                <div class="b2b-storefront-badges">
                    <span class="badge-b2b">
                        <span class="material-symbols-rounded filled sm">verified</span>
                        <span>Comercio Local Verificado</span>
                    </span>
                    <span class="badge badge-muted">
                        <span class="material-symbols-rounded sm">category</span>
                        <span><?= e($store['b2b_categoria'] ?? 'Negocio RD') ?></span>
                    </span>
                    <span class="badge badge-muted">
                        <span>RNC: <?= e($store['rnc_comercio']) ?></span>
                    </span>
                </div>

                <?php if (!empty($store['bio'])): ?>
                    <p class="b2b-storefront-bio"><?= e($store['bio']) ?></p>
                <?php endif; ?>

                <div class="b2b-storefront-details">
                    <div class="b2b-meta-row">
                        <span class="material-symbols-rounded sm icon-primary">location_on</span>
                        <span>
                            <?= e($store['municipio_nombre'] ?? '') ?>
                            <?= !empty($store['provincia_nombre']) ? ', ' . e($store['provincia_nombre']) : '' ?>
                            <?= !empty($store['direccion_referencia']) ? ' (' . e($store['direccion_referencia']) . ')' : '' ?>
                        </span>
                    </div>

                    <?php if (!empty($store['b2b_horario'])): ?>
                        <div class="b2b-meta-row">
                            <span class="material-symbols-rounded sm icon-primary">schedule</span>
                            <span><?= e($store['b2b_horario']) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="b2b-meta-row">
                        <span class="material-symbols-rounded filled sm icon-gold">star</span>
                        <span><?= number_format((float)$store['calificacion_promedio'], 1) ?> (<?= (int)$store['total_calificaciones'] ?> reseñas) &bull; <?= (int)$store['total_trueques_completados'] ?> trueques</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="b2b-storefront-actions">
            <?php if (!empty($store['b2b_whatsapp'])): ?>
                <?php $waNum = preg_replace('/\D/', '', (string)$store['b2b_whatsapp']); ?>
                <a href="https://wa.me/<?= e($waNum) ?>?text=<?= urlencode('Saludos, vi su comercio ' . $store['nombre_comercio'] . ' en TruequeRD y me interesa intercambiar.') ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-primary">
                    <span class="material-symbols-rounded sm">chat</span>
                    <span>Contactar por WhatsApp</span>
                </a>
            <?php endif; ?>

            <div class="profile-location-text text-center">
                Representante: <?= e($store['nombre']) ?>
            </div>
        </div>
    </section>

    <!-- Catálogo Activo del Comercio -->
    <div class="flex-between mb-20">
        <h2 class="section-heading mb-0">Inventario y Servicios Disponibles (<?= count($items) ?>)</h2>
    </div>

    <?php if (empty($items)): ?>
        <div class="empty-state card">
            <div class="empty-state-icon">
                <span class="material-symbols-rounded lg">inventory_2</span>
            </div>
            <h3 class="empty-state-title">Este comercio no tiene ofertas activas en este momento</h3>
            <p class="empty-state-desc">Explora otros comercios verificados o el catálogo general de República Dominicana.</p>
            <a href="<?= url('catalogo') ?>" class="btn btn-primary btn-auto">Explorar Catálogo</a>
        </div>
    <?php else: ?>
        <div class="catalog-grid">
            <?php foreach ($items as $item): ?>
                <article class="product-card">
                    <div class="product-media">
                        <a href="<?= url('publicacion/' . $item['slug']) ?>">
                            <img src="<?= publication_img_url($item) ?>"
                                 alt="<?= e($item['titulo']) ?>"
                                 loading="lazy"
                                 data-fallback="<?= ($item['tipo'] ?? 'bien') === 'talento' ? 'talento' : 'bien' ?>">
                        </a>
                        <div class="product-media-badges">
                            <span class="badge <?= ($item['tipo'] === 'bien') ? 'badge-bien' : 'badge-talento' ?>">
                                <span class="material-symbols-rounded sm"><?= ($item['tipo'] === 'bien') ? 'inventory_2' : 'handyman' ?></span>
                                <span><?= ($item['tipo'] === 'bien') ? 'Bien' : 'Talento' ?></span>
                            </span>
                        </div>
                    </div>

                    <div class="product-body">
                        <div class="product-location">
                            <span class="badge badge-muted">
                                <span class="material-symbols-rounded sm">location_on</span>
                                <span><?= e($item['municipio_nombre']) ?>, <?= e($item['provincia_nombre']) ?></span>
                            </span>
                        </div>

                        <h3 class="product-title">
                            <a href="<?= url('publicacion/' . $item['slug']) ?>">
                                <?= e($item['titulo']) ?>
                            </a>
                        </h3>

                        <div class="product-seeking">
                            <span class="material-symbols-rounded sm">swap_horiz</span>
                            <span>Busca: <?= e($item['que_busco_a_cambio']) ?></span>
                        </div>

                        <div class="product-footer">
                            <div class="product-price">
                                <?php if (!empty($item['valor_estimado_rd'])): ?>
                                    RD$ <?= number_format((float)$item['valor_estimado_rd'], 0) ?>
                                <?php else: ?>
                                    A convenir
                                <?php endif; ?>
                            </div>
                            <a href="<?= url('publicacion/' . $item['slug']) ?>" class="btn btn-secondary btn-auto btn-sm">
                                <span>Ver Oferta</span>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Opiniones y Reseñas de la Comunidad -->
    <?php require __DIR__ . '/../partials/_reviews_list.php'; ?>
</div>
