<div class="detail-container">

    <!-- Botón Volver y Categoría -->
    <div class="detail-top-nav">
        <a href="<?= url('catalogo') ?>" class="detail-back-link">
            <span class="material-symbols-rounded sm">arrow_back</span>
            <span>Volver al catálogo</span>
        </a>
        <span class="badge badge-muted">
            <?= e($item['categoria_nombre']) ?>
        </span>
    </div>

    <!-- Tarjeta Principal del Ítem -->
    <div class="card detail-card">
        
        <!-- Foto Principal de Portada -->
        <div class="detail-media-hero">
            <img id="mainPhotoImg" 
                 src="<?= publication_img_url($item) ?>" 
                 alt="<?= e($item['titulo']) ?>" 
                 class="detail-hero-img"
                 data-fallback="<?= ($item['tipo'] ?? 'bien') === 'talento' ? 'talento' : 'bien' ?>">

            <!-- Badges sobre la foto -->
            <div class="detail-hero-badges">
                <?php
                    $tipoIcon = match ($item['tipo']) {
                        'talento'      => 'handyman',
                        'donacion'     => 'volunteer_activism',
                        'voluntariado' => 'diversity_1',
                        default        => 'inventory_2',
                    };
                    $tipoLabel = match ($item['tipo']) {
                        'talento'      => 'Talento u Oficio',
                        'donacion'     => 'Donación Gratuita',
                        'voluntariado' => 'Voluntariado',
                        default        => 'Bien Físico',
                    };
                    $esAporteGratuito = in_array($item['tipo'], ['donacion', 'voluntariado'], true);
                ?>
                <span class="badge badge-bien">
                    <span class="material-symbols-rounded sm"><?= $tipoIcon ?></span>
                    <span><?= $tipoLabel ?></span>
                </span>
                <?php if (!empty($item['disponible_hoy'])): ?>
                    <span class="badge badge-accent badge-disponible-flotante">
                        <span class="material-symbols-rounded filled sm">bolt</span>
                        <span>Disponible Hoy</span>
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Galería de Miniaturas si existen -->
        <?php if (!empty($galeria)): ?>
            <div class="detail-gallery-strip">
                <img src="<?= publication_img_url($item) ?>" 
                     alt="Portada" 
                     class="detail-gallery-thumb active" 
                     data-gallery-src="<?= publication_img_url($item) ?>"
                     data-fallback="<?= ($item['tipo'] ?? 'bien') === 'talento' ? 'talento' : 'bien' ?>">
                <?php foreach ($galeria as $gImg): ?>
                    <img src="<?= uploads_url($gImg, $item['tipo'] ?? 'bien') ?>" 
                         alt="Foto adicional" 
                         class="detail-gallery-thumb" 
                         data-gallery-src="<?= uploads_url($gImg, $item['tipo'] ?? 'bien') ?>"
                         data-fallback="<?= ($item['tipo'] ?? 'bien') === 'talento' ? 'talento' : 'bien' ?>">
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Contenido Detallado -->
        <div class="detail-body">
            <div class="detail-title-row">
                <div>
                    <h1 class="detail-title">
                        <?= e($item['titulo']) ?>
                    </h1>
                    <div class="detail-location-row">
                        <span class="material-symbols-rounded sm icon-primary">location_on</span>
                        <span><?= e($item['municipio_nombre']) ?>, <strong><?= e($item['provincia_nombre']) ?> (RD)</strong></span>
                        <span>&bull;</span>
                        <span><?= (int)$item['visualizaciones'] ?> vistas</span>
                    </div>
                </div>

                <!-- Valor Referencial -->
                <div class="detail-price-box">
                    <?php if ($esAporteGratuito): ?>
                        <div class="price-tag detail-price-rd">
                            <?= ($item['tipo'] === 'donacion') ? 'Gratis / Donación' : 'Voluntariado' ?>
                        </div>
                    <?php elseif (!empty($item['valor_estimado_rd'])): ?>
                        <div class="price-tag detail-price-rd">
                            RD$ <?= number_format((float)$item['valor_estimado_rd'], 0) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- QUÉ BUSCO A CAMBIO (Nodo 4A / 5A) -->
            <div class="detail-seeking-box">
                <?php if ($esAporteGratuito): ?>
                    <div class="detail-seeking-label">
                        <span class="material-symbols-rounded sm">volunteer_activism</span>
                        <span>Aporte Comunitario Sin Retribución</span>
                    </div>
                    <div class="detail-seeking-text">
                        <?= ($item['tipo'] === 'donacion') ? 'Artículo donado gratuitamente para quien lo necesite.' : 'Servicio de voluntariado ofrecido sin esperar nada a cambio.' ?>
                    </div>
                <?php else: ?>
                    <div class="detail-seeking-label">
                        <span class="material-symbols-rounded sm">swap_horiz</span>
                        <span>¿Qué busca a cambio el propietario?</span>
                    </div>
                    <div class="detail-seeking-text">
                        <?= e($item['que_busco_a_cambio']) ?>
                    </div>
                    <div class="detail-seeking-mode">
                        <?php if (!empty($item['permite_trueque_mixto'])): ?>
                            <span class="material-symbols-rounded filled sm icon-success">check_circle</span>
                            <span>Acepta trueque directo o mixto (con diferencia en RD$)</span>
                        <?php else: ?>
                            <span class="material-symbols-rounded sm">lock</span>
                            <span>Solo trueque directo (sin dinero)</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Descripción y Ficha Técnica -->
            <div class="detail-desc-block">
                <h2 class="card-title">Descripción de la oferta</h2>
                <p class="detail-desc-text">
                    <?= e($item['descripcion']) ?>
                </p>
            </div>

            <?php if (in_array($item['tipo'], ['bien', 'donacion'], true)): ?>
                <div class="detail-spec-grid">
                    <div>
                        <span class="metric-lbl">Estado del Bien:</span>
                        <div class="product-author-name">
                            <?= ucfirst(str_replace('_', ' ', $item['estado_bien'])) ?>
                        </div>
                    </div>
                    <div>
                        <span class="metric-lbl">Impacto Ecológico:</span>
                        <div class="product-author-name icon-primary">
                            <span class="material-symbols-rounded filled sm">eco</span>
                            <span><?= number_format((float)$item['peso_estimado_kg'], 1) ?> kg reutilizados</span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Perfil del Ofertante Comunitario -->
            <div class="detail-author-card">
                <div class="product-author-wrap flex-1">
                    <?php if (!empty($item['autor_avatar'])): ?>
                        <img src="<?= avatar_url($item['autor_avatar']) ?>" alt="<?= e($item['autor_nombre']) ?>" class="avatar avatar-md" data-fallback="avatar">
                    <?php else: ?>
                        <div class="avatar avatar-md avatar-initials">
                            <?= strtoupper(substr($item['autor_nombre'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>

                    <div class="flex-1 min-w-0">
                        <div class="product-author-name">
                            <?php if (!empty($item['autor_es_b2b']) && !empty($item['autor_b2b_slug'])): ?>
                                <a href="<?= url('comercio/' . $item['autor_b2b_slug']) ?>" class="product-title mb-0">
                                    <?= e($item['autor_nombre_comercio']) ?>
                                </a>
                                <span class="badge-b2b">
                                    <span class="material-symbols-rounded filled sm">storefront</span>
                                    <span>Comercio Verificado</span>
                                </span>
                            <?php else: ?>
                                <span><?= e($item['autor_nombre']) ?></span>
                                <?php if ($item['autor_kyc_nivel'] === 'nivel_2_identidad' && $item['autor_kyc_estado'] === 'aprobado'): ?>
                                    <span class="badge badge-kyc-2">
                                        <span class="material-symbols-rounded filled sm">verified</span>
                                        <span>Verificado</span>
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-kyc-1">
                                        <span>Nivel 1</span>
                                    </span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <div class="profile-location-text">
                            <span class="material-symbols-rounded filled sm icon-gold">verified</span>
                            <span><?= (int)$item['autor_trueques'] ?> trueques completados</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botones de Acción (Proponer Trueque y Viralizar WhatsApp) -->
            <div class="detail-actions-bar">
                <?php if (is_authenticated() && (int)$item['usuario_id'] === (int)auth_user()['id']): ?>
                    <a href="<?= url('publicacion/destacar/' . $item['id']) ?>" class="btn btn-accent btn-lg">
                        <span class="material-symbols-rounded filled">bolt</span>
                        <span>Impulsar con "Disponible Hoy"</span>
                    </a>
                <?php else: ?>
                    <a href="<?= url('trueque/proponer/' . $item['id']) ?>" class="btn btn-accent btn-lg">
                        <span class="material-symbols-rounded"><?= $esAporteGratuito ? 'volunteer_activism' : 'handshake' ?></span>
                        <span><?= ($item['tipo'] === 'donacion') ? 'Solicitar Donación' : (($item['tipo'] === 'voluntariado') ? 'Solicitar Voluntariado' : 'Proponer Trueque') ?></span>
                    </a>
                <?php endif; ?>

                <!-- BOTÓN VIRALIZACIÓN ESTADOS WHATSAPP (Nodo 5B) -->
                <button type="button" id="btnOpenStoryModal" class="btn btn-whatsapp btn-lg">
                    <span class="material-symbols-rounded">share</span>
                    <span>Compartir en Estado de WhatsApp</span>
                </button>
            </div>

        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL GENERADOR DE TARJETAS PARA ESTADOS DE WHATSAPP (1080x1920) -->
<!-- ========================================================================= -->
<div id="storyModal" class="modal-overlay">
    <div class="modal-dialog">
        
        <div class="modal-header-row">
            <div class="card-title">
                <span class="material-symbols-rounded sm icon-success">share</span>
                <span>Tarjeta para Estado de WhatsApp</span>
            </div>
            <button type="button" id="btnCloseStoryModal" class="modal-close-btn">
                <span class="material-symbols-rounded">close</span>
            </button>
        </div>

        <p class="empty-state-desc">
            Imagen vertical (9:16 - 1080x1920) con tu oferta y código QR directo para compartir en Estados.
        </p>

        <!-- Contenedor del Canvas Renderizado -->
        <div class="modal-canvas-box">
            <canvas id="storyCanvas" width="1080" height="1920"></canvas>
        </div>

        <!-- Botones de Descarga y Compartir -->
        <div class="detail-actions-bar">
            <button type="button" id="btnCompartirStory" class="btn btn-whatsapp">
                <span class="material-symbols-rounded sm">send</span>
                <span>Compartir en WhatsApp</span>
            </button>

            <button type="button" id="btnDescargarStory" class="btn btn-outline">
                <span class="material-symbols-rounded sm">download</span>
                <span>Descargar Imagen (PNG)</span>
            </button>
        </div>

    </div>
</div>

<!-- Datos JSON para el Canvas Modular (Sin inline scripts) -->
<script type="application/json" id="storyDataJson">
<?= json_encode([
    'title' => $item['titulo'],
    'tipo' => $item['tipo'],
    'categoria' => $item['categoria_nombre'],
    'location' => $item['municipio_nombre'] . ', ' . $item['provincia_nombre'] . ' (RD)',
    'queBusco' => $item['que_busco_a_cambio'],
    'autor' => $item['autor_nombre'],
    'esVerificado' => ($item['autor_kyc_nivel'] === 'nivel_2_identidad' && $item['autor_kyc_estado'] === 'aprobado'),
    'reputacion' => (int)$item['autor_reputacion'],
    'precio' => !empty($item['valor_estimado_rd']) ? 'RD$ ' . number_format((float)$item['valor_estimado_rd'], 0) : '',
    'imageUrl' => publication_img_url($item),
    'itemUrl' => url('publicacion/' . $item['slug'])
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>
