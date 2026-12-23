<?php require __DIR__ . '/_nav.php'; ?>

<!-- Formulario para Crear Nuevo Banner Publicitario -->
<div class="card card-padded mb-24">
    <h2 class="card-title">
        <span class="material-symbols-rounded icon-primary">add_photo_alternate</span>
        <span>Crear Nuevo Banner Publicitario (M3 Hipersegmentado)</span>
    </h2>

    <form action="<?= url('admin/banners/guardar') ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Nombre del Anunciante / Comercio RD (*)</label>
                <input type="text" name="anunciante_nombre" class="form-control" placeholder="Ej: Ferretería Dominicana, Taller Santiago..." required>
            </div>

            <div class="form-group">
                <label class="form-label">Título o Mensaje Clave del Anuncio (*)</label>
                <input type="text" name="titulo" class="form-control" placeholder="Ej: 20% de descuento en herramientas presentando TruequeRD" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Enlace de Destino (URL o WhatsApp) (*)</label>
                <input type="url" name="enlace_url" class="form-control" placeholder="https://mi-negocio.do o https://wa.me/1809..." required>
                <div class="form-text">Puede ser la web del comercio o enlace directo a su WhatsApp.</div>
            </div>

            <div class="form-group">
                <label class="form-label">Posición en Catálogo</label>
                <select name="posicion" class="form-control">
                    <option value="top_catalogo">Encabezado Superior del Catálogo (Top)</option>
                    <option value="entre_publicaciones">Entre Publicaciones (Feed)</option>
                    <option value="sidebar_catalogo">Barra Lateral (Desktop)</option>
                    <option value="footer">Pie de Catálogo</option>
                </select>
                <div class="form-text">Ubicación visual dentro de la interfaz pública.</div>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Segmentación Territorial (Provincia)</label>
                <select name="provincia_id" class="form-control">
                    <option value="">Toda la República Dominicana (Nacional)</option>
                    <?php foreach ($provincias as $prov): ?>
                        <option value="<?= $prov['id'] ?>"><?= e($prov['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text">Solo los usuarios de esta provincia verán el anuncio.</div>
            </div>

            <div class="form-group">
                <label class="form-label">Segmentación Temática (Categoría)</label>
                <select name="categoria_id" class="form-control">
                    <option value="">Todas las Categorías</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= e($cat['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text">Aparecerá cuando filtren por esta categoría.</div>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Fecha de Inicio de Publicación (*)</label>
                <input type="date" name="fecha_inicio" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Fecha de Vencimiento (*)</label>
                <input type="date" name="fecha_fin" class="form-control" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" required>
            </div>
        </div>

        <div class="form-group mb-24">
            <label class="form-label">Arte Creativo / Imagen del Banner (*)</label>
            <input type="file" name="imagen_desktop" accept="image/jpeg,image/png,image/webp" class="form-control" required>
            <div class="form-text">Formatos permitidos: JPG, PNG, WebP. Resolución recomendada: 1200×300 px (proporción 4:1 horizontal).</div>
        </div>

        <button type="submit" class="btn btn-primary btn-auto btn-lg">
            <span class="material-symbols-rounded sm">publish</span>
            <span>Publicar Banner Publicitario</span>
        </button>
    </form>
</div>

<!-- Listado de Banners Existentes -->
<div class="card card-padded">
    <h2 class="card-title">
        <span class="material-symbols-rounded icon-primary">campaign</span>
        <span>Banners Publicitarios en Circulación</span>
    </h2>

    <?php if (empty($banners)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">
                <span class="material-symbols-rounded lg">campaign</span>
            </div>
            <h3 class="empty-state-title">No hay banners en circulación</h3>
            <p class="empty-state-desc">Utiliza el formulario superior para crear la primera campaña de publicidad local segmentada.</p>
        </div>
    <?php else: ?>
        <div class="proposal-items-select-list">
            <?php foreach ($banners as $b): ?>
                <div class="deal-summary-card">
                    <div class="flex-between flex-wrap gap-md mb-12">
                        <img src="<?= banner_img_url($b['imagen_desktop']) ?>" 
                             alt="<?= e($b['titulo']) ?>" 
                             class="admin-banner-preview-thumb"
                             data-fallback="banner">
                        <div class="flex-1 min-w-0">
                            <div class="flex-center gap-sm">
                                <strong class="product-title mb-0"><?= e($b['titulo']) ?></strong>
                                <?php if ($b['activo']): ?>
                                    <span class="badge badge-green">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-muted">Pausado</span>
                                <?php endif; ?>
                            </div>
                            <div class="profile-location-text mt-4">
                                Anunciante: <strong><?= e($b['anunciante_nombre']) ?></strong> &bull;
                                Target: <strong><?= e($b['provincia_nombre'] ?? 'Nacional RD') ?></strong> &bull;
                                Cat: <strong><?= e($b['categoria_nombre'] ?? 'General') ?></strong>
                            </div>
                        </div>

                        <!-- Métricas CTR -->
                        <div class="text-right">
                            <div class="font-sm">
                                <strong><?= (int)$b['impresiones'] ?></strong> vistas &bull; 
                                <strong><?= (int)$b['clicks'] ?></strong> clics
                            </div>
                            <?php $ctr = ($b['impresiones'] > 0) ? round(($b['clicks'] / $b['impresiones']) * 100, 1) : 0.0; ?>
                            <div class="form-text mb-0">
                                CTR: <strong class="icon-primary"><?= $ctr ?>%</strong>
                            </div>
                        </div>
                    </div>

                    <div class="flex-between flex-wrap gap-sm pt-14 border-top font-sm">
                        <span class="form-text mb-0">
                            Vigencia: <?= date('d/m/Y', strtotime($b['fecha_inicio'])) ?> al <?= date('d/m/Y', strtotime($b['fecha_fin'])) ?>
                        </span>

                        <div class="flex-center gap-xs">
                            <!-- Alternar Activo / Pausado -->
                            <form action="<?= url('admin/banners/toggle/' . $b['id']) ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-secondary btn-auto btn-sm">
                                    <span class="material-symbols-rounded sm"><?= $b['activo'] ? 'pause' : 'play_arrow' ?></span>
                                    <span><?= $b['activo'] ? 'Pausar' : 'Activar' ?></span>
                                </button>
                            </form>

                            <!-- Eliminar -->
                            <form action="<?= url('admin/banners/eliminar/' . $b['id']) ?>" method="POST" data-confirm="¿Seguro que deseas eliminar este banner?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-auto btn-sm">
                                    <span class="material-symbols-rounded sm">delete</span>
                                    <span>Eliminar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
