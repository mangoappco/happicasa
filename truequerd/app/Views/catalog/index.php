<div class="catalog-wrap">

    <!-- Barra de Búsqueda y Filtros M3 (Embudo Limpio sin Duplicidad) -->
    <div class="catalog-toolbar">
        <form action="<?= url('catalogo') ?>" method="GET" id="filterForm">
            <?php if (!empty($filters['tipo'])): ?>
                <input type="hidden" name="tipo" value="<?= e($filters['tipo']) ?>">
            <?php endif; ?>
            <?php if (!empty($filters['intencion'])): ?>
                <input type="hidden" name="intencion" value="<?= e($filters['intencion']) ?>">
            <?php endif; ?>

            <!-- Bloque 1: Barra de búsqueda oficial M3 -->
            <div class="catalog-search-bar">
                <div class="catalog-search-box">
                    <span class="material-symbols-rounded catalog-search-icon">search</span>
                    <input type="text" 
                           name="q" 
                           class="form-control catalog-search-input" 
                           placeholder="¿Qué buscas? (ej. taladro, laptop, clases de inglés...)" 
                           value="<?= e($filters['q'] ?? '') ?>">
                </div>
                <button type="submit" class="btn btn-primary catalog-search-btn">
                    <span>Buscar</span>
                </button>
            </div>

            <!-- Bloque 2: Píldoras de Tipo de Oferta en 1 sola fila horizontal -->
            <div class="trd-chip-strip" aria-label="Tipo de oferta">
                <a href="<?= url('catalogo') ?>" class="trd-chip <?= (empty($filters['tipo']) && empty($filters['intencion'])) ? 'trd-chip--active' : '' ?>">
                    <span class="material-symbols-rounded sm">apps</span>
                    <span>Todos</span>
                </a>
                <a href="<?= url('necesidades') ?>" class="trd-chip trd-chip--need <?= (($filters['intencion'] ?? '') === 'necesito') ? 'trd-chip--active' : '' ?>">
                    <span class="material-symbols-rounded sm">campaign</span>
                    <span>Necesidades</span>
                </a>
                <a href="<?= url('catalogo?tipo=bien') ?>" class="trd-chip <?= (($filters['tipo'] ?? '') === 'bien') ? 'trd-chip--active' : '' ?>">
                    <span class="material-symbols-rounded sm">inventory_2</span>
                    <span>Bienes</span>
                </a>
                <a href="<?= url('catalogo?tipo=talento') ?>" class="trd-chip <?= (($filters['tipo'] ?? '') === 'talento') ? 'trd-chip--active' : '' ?>">
                    <span class="material-symbols-rounded sm">handyman</span>
                    <span>Talentos</span>
                </a>
                <a href="<?= url('donaciones') ?>" class="trd-chip <?= (($filters['tipo'] ?? '') === 'donacion') ? 'trd-chip--active' : '' ?>">
                    <span class="material-symbols-rounded sm">volunteer_activism</span>
                    <span>Donaciones</span>
                </a>
                <a href="<?= url('voluntariado') ?>" class="trd-chip <?= (($filters['tipo'] ?? '') === 'voluntariado') ? 'trd-chip--active' : '' ?>">
                    <span class="material-symbols-rounded sm">diversity_1</span>
                    <span>Voluntariado</span>
                </a>
            </div>

            <!-- Bloque 3: Refinadores Secundarios en Grid simétrico (44px, radio 12px) -->
            <div class="trd-secondary-filters">
                <select name="provincia" id="filtro_provincia" class="form-control trd-secondary-control" data-auto-submit="true" aria-label="Provincia">
                    <option value="">Todas las Provincias</option>
                    <?php foreach ($provincias as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= ((int)($filters['provincia_id'] ?? 0) === (int)$p['id']) ? 'selected' : '' ?>>
                            <?= e($p['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="categoria" class="form-control trd-secondary-control" data-auto-submit="true" aria-label="Categoría">
                    <option value="">Todas las Categorías</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ((int)($filters['categoria_id'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>>
                            <?= e($cat['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="rango_precio" class="form-control trd-secondary-control" data-auto-submit="true" aria-label="Escala de Valor">
                    <option value="">Cualquier Valor (RD$)</option>
                    <option value="gratis" <?= (($filters['rango_precio'] ?? '') === 'gratis') ? 'selected' : '' ?>>Gratis / Donación (RD$ 0)</option>
                    <option value="0-1000" <?= (($filters['rango_precio'] ?? '') === '0-1000') ? 'selected' : '' ?>>Debajo de RD$ 1,000</option>
                    <option value="1000-5000" <?= (($filters['rango_precio'] ?? '') === '1000-5000') ? 'selected' : '' ?>>RD$ 1,000 – RD$ 5,000</option>
                    <option value="5000-15000" <?= (($filters['rango_precio'] ?? '') === '5000-15000') ? 'selected' : '' ?>>RD$ 5,000 – RD$ 15,000</option>
                    <option value="15000+" <?= (($filters['rango_precio'] ?? '') === '15000+') ? 'selected' : '' ?>>Más de RD$ 15,000</option>
                </select>

                <label class="trd-toggle-chip <?= !empty($filters['disponible_hoy']) ? 'is-active' : '' ?>">
                    <input type="checkbox" name="disponible_hoy" value="1" <?= !empty($filters['disponible_hoy']) ? 'checked' : '' ?> data-auto-submit="true" class="filter-checkbox-input">
                    <span class="material-symbols-rounded filled sm">bolt</span>
                    <span>Disponible hoy</span>
                </label>

                <label class="trd-toggle-chip <?= !empty($filters['b2b']) ? 'is-active' : '' ?>">
                    <input type="checkbox" name="b2b" value="1" <?= !empty($filters['b2b']) ? 'checked' : '' ?> data-auto-submit="true" class="filter-checkbox-input">
                    <span class="material-symbols-rounded sm">storefront</span>
                    <span>Comercios B2B</span>
                </label>
            </div>
        </form>
    </div>

    <!-- Banners Publicitarios M3 (Patrocinio Local Sobrio) -->
    <?php if (!empty($banners)): ?>
        <div class="promo-banners-wrap">
            <?php foreach ($banners as $banner): ?>
                <a href="<?= url('banner/click/' . $banner['id']) ?>" target="_blank" rel="noopener noreferrer" class="promo-banner-card">
                    <div class="promo-banner-content">
                        <img src="<?= banner_img_url($banner['imagen_desktop']) ?>" 
                             alt="<?= e($banner['titulo']) ?>" 
                             class="promo-banner-thumb"
                             data-fallback="banner">
                        <div class="promo-banner-info">
                            <div class="promo-banner-title-row">
                                <strong class="promo-banner-title"><?= e($banner['titulo']) ?></strong>
                                <span class="promo-badge">PROMO</span>
                            </div>
                            <span class="promo-banner-subtitle">Por <?= e($banner['anunciante_nombre']) ?></span>
                        </div>
                    </div>
                    <span class="material-symbols-rounded sm icon-info no-shrink">open_in_new</span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Encabezado de Resultados y Botón de Publicar Rápido -->
    <div class="catalog-header-bar">
        <span class="catalog-counter-text">
            <?= count($items) ?> <?= (count($items) === 1) ? 'oferta activa' : 'ofertas activas' ?>
            <?php if (!empty($filters['provincia_id'])): ?>
                en <?= e(array_values(array_filter($provincias, fn($p) => $p['id'] == $filters['provincia_id']))[0]['nombre'] ?? 'RD') ?>
            <?php endif; ?>
            <?php if (!empty($filters['provincia_id']) || !empty($filters['categoria_id']) || !empty($filters['tipo']) || !empty($filters['rango_precio']) || !empty($filters['q']) || !empty($filters['disponible_hoy']) || !empty($filters['b2b'])): ?>
                · <a href="<?= url('catalogo') ?>" class="filter-clear-link">Limpiar filtros</a>
            <?php endif; ?>
        </span>

        <a href="<?= url('publicar') ?>" class="catalog-quick-offer">
            <span class="material-symbols-rounded sm">add_circle</span>
            <span>Ofrecer algo</span>
        </a>
    </div>

    <!-- Grilla de Tarjetas: Estilo Mercado Moderno (Foto 4:3, bordes táctiles, sin tarjetas anidadas) -->
    <?php if (empty($items)): ?>
        <div class="empty-state card card-padded">
            <div class="empty-state-icon">
                <span class="material-symbols-rounded lg">search_off</span>
            </div>
            <h2 class="empty-state-title">No hay publicaciones con estos filtros</h2>
            <p class="empty-state-desc">
                <?php if (!empty($filters['provincia_id'])): ?>
                    Aún no hay ofertas activas en esta provincia. ¡Sé el primero de tu comunidad en publicar!
                <?php else: ?>
                    No encontramos ningún bien o talento con ese criterio. Prueba limpiando los filtros o publica lo que buscas.
                <?php endif; ?>
            </p>
            <div class="flex-center gap-sm">
                <a href="<?= url('catalogo') ?>" class="btn btn-secondary btn-auto btn-sm">
                    <span>Ver todo el catálogo</span>
                </a>
                <a href="<?= url('publicar') ?>" class="btn btn-accent btn-auto btn-sm">
                    <span class="material-symbols-rounded sm">add_circle</span>
                    <span>Publicar mi oferta</span>
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="catalog-grid">
            <?php foreach ($items as $item): ?>
                <article class="product-card">
                    
                    <!-- Imagen a sangre con ratio 4:3 estricto -->
                    <div class="product-media">
                        <a href="<?= url('publicacion/' . $item['slug']) ?>">
                            <img src="<?= publication_img_url($item) ?>" 
                                 alt="<?= e($item['titulo']) ?>" 
                                 loading="lazy"
                                 data-fallback="<?= ($item['tipo'] ?? 'bien') === 'talento' ? 'talento' : 'bien' ?>">
                        </a>

                        <!-- Badges Superiores Flotantes -->
                        <div class="product-media-badges">
                            <?php if ($item['tipo'] === 'bien'): ?>
                                <span class="badge badge-bien">
                                    <span class="material-symbols-rounded sm">inventory_2</span>
                                    <span>Bien</span>
                                </span>
                            <?php elseif ($item['tipo'] === 'talento'): ?>
                                <span class="badge badge-talento">
                                    <span class="material-symbols-rounded sm">handyman</span>
                                    <span>Talento</span>
                                </span>
                            <?php elseif ($item['tipo'] === 'donacion'): ?>
                                <span class="badge badge-talento">
                                    <span class="material-symbols-rounded sm">volunteer_activism</span>
                                    <span>Donación</span>
                                </span>
                            <?php else: ?>
                                <span class="badge badge-bien">
                                    <span class="material-symbols-rounded sm">diversity_1</span>
                                    <span>Voluntariado</span>
                                </span>
                            <?php endif; ?>

                            <?php if (($item['intencion'] ?? 'ofrecer') === 'necesito'): ?>
                                <span class="badge badge-necesito">
                                    <span class="material-symbols-rounded sm">campaign</span>
                                    <span>Necesita</span>
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($item['disponible_hoy'])): ?>
                                <span class="badge badge-accent badge-disponible-flotante">
                                    <span class="material-symbols-rounded filled sm">bolt</span>
                                    <span>Disponible Hoy</span>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Cuerpo de la Tarjeta -->
                    <div class="product-body">
                        
                        <!-- Ubicación -->
                        <div class="product-location">
                            <span class="badge badge-location">
                                <?= e($item['municipio_nombre']) ?>, <?= e($item['provincia_nombre']) ?>
                            </span>
                        </div>

                        <!-- Título -->
                        <h2 class="product-title">
                            <a href="<?= url('publicacion/' . $item['slug']) ?>">
                                <?= e($item['titulo']) ?>
                            </a>
                        </h2>

                        <!-- Qué busca a cambio (Directo, sin adjetivos vacíos) -->
                        <div class="product-seeking">
                            <?php if (in_array($item['tipo'], ['donacion', 'voluntariado'], true)): ?>
                                <strong>Aporte:</strong> Sin retribución a cambio
                            <?php else: ?>
                                <strong>Busca:</strong> <?= e($item['que_busco_a_cambio']) ?>
                            <?php endif; ?>
                        </div>

                        <!-- Footer: Autor + Verificado + Valor Estimado -->
                        <div class="product-footer">
                            <div class="product-author-wrap">
                                <div class="avatar avatar-xs avatar-initials">
                                    <?= strtoupper(substr($item['autor_nombre'] ?? 'U', 0, 1)) ?>
                                </div>
                                <span class="product-author-name">
                                    <?php if (!empty($item['autor_es_b2b']) && !empty($item['autor_b2b_slug'])): ?>
                                        <a href="<?= url('comercio/' . $item['autor_b2b_slug']) ?>" title="Comercio Local Verificado">
                                            <?= e($item['autor_nombre_comercio'] ?? explode(' ', $item['autor_nombre'])[0]) ?>
                                        </a>
                                        <span class="material-symbols-rounded filled sm icon-primary" title="Comercio Verificado B2B">
                                            storefront
                                        </span>
                                    <?php else: ?>
                                        <span><?= e(explode(' ', $item['autor_nombre'])[0]) ?></span>
                                        <?php if ($item['autor_kyc_nivel'] === 'nivel_2_identidad' && $item['autor_kyc_estado'] === 'aprobado'): ?>
                                            <span class="material-symbols-rounded filled product-verified-badge" title="Verificado con Cédula">
                                                verified
                                            </span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </span>
                            </div>

                            <?php if (in_array($item['tipo'], ['donacion', 'voluntariado'], true)): ?>
                                <span class="price-tag product-price">
                                    <?= ($item['tipo'] === 'donacion') ? 'Gratis' : 'Voluntario' ?>
                                </span>
                            <?php elseif (!empty($item['valor_estimado_rd']) && (float)$item['valor_estimado_rd'] > 0): ?>
                                <span class="price-tag product-price">
                                    RD$ <?= number_format((float)$item['valor_estimado_rd'], 0) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Acción Táctil -->
                        <div class="product-action-btn-wrap">
                            <a href="<?= url('publicacion/' . $item['slug']) ?>" class="btn btn-outline btn-sm">
                                <span>Ver Propuesta</span>
                                <span class="material-symbols-rounded sm">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
