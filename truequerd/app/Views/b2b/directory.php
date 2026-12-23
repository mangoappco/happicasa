<div class="catalog-wrap">
    <!-- Buscador y Filtro Territorial de Comercios B2B -->
    <div class="catalog-toolbar">
        <form action="<?= url('comercios') ?>" method="GET" id="filterForm">
            <div class="catalog-search-bar">
                <div class="catalog-search-box">
                    <span class="material-symbols-rounded catalog-search-icon">storefront</span>
                    <input type="text"
                           name="q"
                           value="<?= e($filters['q'] ?? '') ?>"
                           placeholder="Buscar ferretería, taller, tienda o rubro comercial..."
                           class="form-control catalog-search-input">
                </div>
                <button type="submit" class="btn btn-primary catalog-search-btn">
                    <span>Buscar</span>
                </button>
            </div>

            <div class="catalog-filter-strip">
                <select name="provincia" class="form-control filter-select" data-auto-submit="true">
                    <option value="">Todas las Provincias (RD)</option>
                    <?php foreach ($provincias as $prov): ?>
                        <option value="<?= (int)$prov['id'] ?>" <?= ((int)($filters['provincia_id'] ?? 0) === (int)$prov['id']) ? 'selected' : '' ?>>
                            <?= e($prov['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <?php if (!empty($filters['provincia_id']) || !empty($filters['q'])): ?>
                    <a href="<?= url('comercios') ?>" class="badge badge-muted filter-clear-link">
                        <span class="material-symbols-rounded sm">close</span>
                        <span>Limpiar</span>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="flex-between flex-wrap gap-md mb-20">
        <div>
            <h1 class="page-heading mb-4">Comercios Locales Verificados</h1>
            <p class="profile-location-text mb-0">Negocios dominicanos habilitados para intercambio de inventario, servicios y trueque B2B.</p>
        </div>

        <a href="<?= url('perfil/comercio') ?>" class="btn btn-secondary btn-auto btn-sm">
            <span class="material-symbols-rounded sm">add_business</span>
            <span>Registrar mi Negocio</span>
        </a>
    </div>

    <?php if (empty($stores)): ?>
        <div class="empty-state card">
            <div class="empty-state-icon">
                <span class="material-symbols-rounded lg">storefront</span>
            </div>
            <h3 class="empty-state-title">No hay comercios registrados en esta búsqueda</h3>
            <p class="empty-state-desc">Prueba limpiando los filtros o registra tu propio negocio local en TruequeRD.</p>
            <div class="flex-center gap-sm">
                <a href="<?= url('comercios') ?>" class="btn btn-secondary btn-auto">Ver todos</a>
                <a href="<?= url('perfil/comercio') ?>" class="btn btn-primary btn-auto">Solicitar Cuenta B2B</a>
            </div>
        </div>
    <?php else: ?>
        <div class="b2b-directory-grid">
            <?php foreach ($stores as $st): ?>
                <article class="b2b-store-card">
                    <div class="b2b-store-head">
                        <img src="<?= avatar_url($st['avatar']) ?>"
                             alt="<?= e($st['nombre_comercio']) ?>"
                             class="avatar avatar-md"
                             data-fallback="avatar">
                        <div class="flex-1 min-w-0">
                            <h2 class="b2b-store-title"><?= e($st['nombre_comercio']) ?></h2>
                            <span class="badge-b2b">
                                <span class="material-symbols-rounded filled sm">verified</span>
                                <span><?= e($st['b2b_categoria'] ?? 'Comercio B2B') ?></span>
                            </span>
                        </div>
                    </div>

                    <?php if (!empty($st['bio'])): ?>
                        <p class="form-text mb-0"><?= e(mb_strimwidth((string)$st['bio'], 0, 110, '...')) ?></p>
                    <?php endif; ?>

                    <div class="b2b-store-meta">
                        <div class="b2b-meta-row">
                            <span class="material-symbols-rounded sm">location_on</span>
                            <span><?= e($st['municipio_nombre'] ?? '') ?><?= !empty($st['provincia_nombre']) ? ', ' . e($st['provincia_nombre']) : '' ?></span>
                        </div>
                        <?php if (!empty($st['b2b_horario'])): ?>
                            <div class="b2b-meta-row">
                                <span class="material-symbols-rounded sm">schedule</span>
                                <span><?= e($st['b2b_horario']) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="b2b-meta-row">
                            <span class="material-symbols-rounded filled sm icon-gold">star</span>
                            <span><?= number_format((float)$st['calificacion_promedio'], 1) ?> &bull; <?= (int)$st['total_ofertas'] ?> ofertas activas</span>
                        </div>
                    </div>

                    <div class="b2b-store-footer">
                        <span class="badge badge-muted">RNC: <?= e($st['rnc_comercio']) ?></span>
                        <a href="<?= url('comercio/' . $st['b2b_slug']) ?>" class="btn btn-primary btn-auto btn-sm">
                            <span>Ver Vitrina</span>
                            <span class="material-symbols-rounded sm">arrow_forward</span>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
