<?php
declare(strict_types=1);
/** @var array $alerts */
/** @var array $provincias */
/** @var array $filters */
$activeTipo = (string)($filters['tipo_alerta'] ?? '');
$activeUrg = (string)($filters['urgencia'] ?? '');
?>
<section class="ap-hero">
    <span class="ap-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">campaign</span>
        Emergencias, Rescates y Animales Desaparecidos
    </span>
    <h1 class="ap-hero__title">Alertas y Reportes de Mascotas</h1>
    <p class="ap-hero__subtitle">Difunde casos de rescate urgente o reporta animales desaparecidos con su última ubicación registrada en República Dominicana.</p>
</section>

<form id="catalogFilterForm" action="<?= e(url('alertas')) ?>" method="GET" class="ap-funnel-form">
    <?php if ($activeTipo !== ''): ?>
        <input type="hidden" name="tipo_alerta" value="<?= e($activeTipo) ?>">
    <?php endif; ?>
    <?php if ($activeUrg !== ''): ?>
        <input type="hidden" name="urgencia" value="<?= e($activeUrg) ?>">
    <?php endif; ?>

    <!-- Bloque 2: Barra de búsqueda oficial M3 -->
    <div class="catalog-search-bar">
        <div class="catalog-search-box">
            <span class="material-symbols-rounded catalog-search-icon" aria-hidden="true">search</span>
            <input type="search" id="q" name="q" class="form-control catalog-search-input" value="<?= e($filters['q'] ?? '') ?>" placeholder="Buscar por zona, nombre de mascota, especie o descripción..." aria-label="Buscar alerta">
        </div>
        <button type="submit" class="btn btn-primary catalog-search-btn">Buscar</button>
    </div>

    <!-- Bloque 3: Tipo de Alerta / Urgencia en 1 fila -->
    <div class="ap-category-strip" aria-label="Tipo de reporte">
        <a href="<?= e(url('alertas')) ?>" class="ap-chip <?= ($activeTipo === '' && $activeUrg === '') ? 'ap-chip--active' : '' ?>">
            <span>Todas</span>
        </a>
        <a href="<?= e(url('alertas?tipo_alerta=desaparecido')) ?>" class="ap-chip <?= $activeTipo === 'desaparecido' ? 'ap-chip--active' : '' ?>">
            <span class="material-symbols-rounded sm" aria-hidden="true">pet_supplies</span>
            <span>Animales Desaparecidos</span>
        </a>
        <a href="<?= e(url('alertas?tipo_alerta=rescate')) ?>" class="ap-chip <?= $activeTipo === 'rescate' ? 'ap-chip--active' : '' ?>">
            <span class="material-symbols-rounded sm" aria-hidden="true">emergency</span>
            <span>Rescates Urgentes</span>
        </a>
        <a href="<?= e(url('alertas?urgencia=alta')) ?>" class="ap-chip <?= $activeUrg === 'alta' ? 'ap-chip--active' : '' ?>">
            <span>Urgencia Alta</span>
        </a>
    </div>

    <!-- Bloque 4: Provincia + botón publicar alerta -->
    <div class="ap-secondary-filters">
        <select id="provincia" name="provincia" class="form-control ap-secondary-control" data-auto-submit="1" aria-label="Provincia">
            <option value="">Todas las provincias</option>
            <?php foreach ($provincias as $prov): ?>
                <option value="<?= e((string)$prov['id']) ?>" <?= ((int)($filters['provincia_id'] ?? 0) === (int)$prov['id']) ? 'selected' : '' ?>>
                    <?= e($prov['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (is_authenticated()): ?>
            <button type="button" class="btn btn-accent ap-secondary-control" data-toggle-target="alertFormBox">
                <span class="material-symbols-rounded sm" aria-hidden="true">add_circle</span>
                <span>Publicar alerta o desaparecido</span>
            </button>
        <?php else: ?>
            <a href="<?= e(url('login')) ?>" class="btn btn-secondary ap-secondary-control">Ingresar para reportar</a>
        <?php endif; ?>
    </div>
</form>

<?php if (is_authenticated()): ?>
<section id="alertFormBox" class="ap-surface d-none">
    <h2>Publicar Alerta o Animal Desaparecido</h2>
    <form action="<?= e(url('alertas')) ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="ap-filters__grid">
            <div class="form-group">
                <label for="al_tipo" class="form-label">Tipo de reporte *</label>
                <select id="al_tipo" name="tipo_alerta" class="form-control" required>
                    <option value="desaparecido">Animal desaparecido / perdido</option>
                    <option value="rescate">Rescate urgente / emergencia</option>
                </select>
            </div>
            <div class="form-group">
                <label for="al_titulo" class="form-label">Título corto *</label>
                <input type="text" id="al_titulo" name="titulo" class="form-control" required maxlength="160" placeholder="Ej. Desaparecido: Max (Golden marrón) o Rescate en avenida...">
            </div>
            <div class="form-group">
                <label for="al_urg" class="form-label">Urgencia *</label>
                <select id="al_urg" name="urgencia" class="form-control" required>
                    <option value="alta">Alta</option>
                    <option value="media">Media</option>
                </select>
            </div>
            <div class="form-group">
                <label for="al_esp" class="form-label">Especie *</label>
                <select id="al_esp" name="especie" class="form-control" required>
                    <option value="perro">Perro</option>
                    <option value="gato">Gato</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
        </div>
        <div class="ap-filters__grid">
            <div class="form-group">
                <label for="al_prov" class="form-label">Provincia *</label>
                <select id="al_prov" name="provincia_id" class="form-control" data-geo-provincia="al_muni" required>
                    <option value="">Selecciona provincia</option>
                    <?php foreach ($provincias as $prov): ?>
                        <option value="<?= e((string)$prov['id']) ?>"><?= e($prov['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="al_muni" class="form-label">Municipio *</label>
                <select id="al_muni" name="municipio_id" class="form-control" data-geo-municipio="al_muni" required>
                    <option value="">Selecciona municipio</option>
                </select>
            </div>
            <div class="form-group">
                <label for="al_fecha" class="form-label">Fecha de extravío (si desaparecido)</label>
                <input type="date" id="al_fecha" name="fecha_extravio" class="form-control">
            </div>
            <div class="form-group">
                <label for="al_tel" class="form-label">WhatsApp de contacto *</label>
                <input type="tel" id="al_tel" name="telefono_contacto" class="form-control" required maxlength="25">
            </div>
        </div>
        <div class="form-group">
            <label for="al_ubic" class="form-label">Ubicación / Última vez visto *</label>
            <div class="ap-geo-row">
                <input type="text" id="al_ubic" name="ubicacion_referencia" class="form-control" required maxlength="255" placeholder="Ej. Parque Mirador Sur, Puerta 3">
                <button type="button" id="btnAlertGeo" class="btn btn-secondary btn-auto btn-sm">
                    <span class="material-symbols-rounded sm" aria-hidden="true">my_location</span>
                    <span>Usar mi ubicación</span>
                </button>
            </div>
            <input type="hidden" id="al_lat" name="latitud" value="">
            <input type="hidden" id="al_lng" name="longitud" value="">
            <small id="alertGeoStatus" class="form-text"></small>
        </div>
        <div class="form-group">
            <label for="al_foto" class="form-label">Fotografía (opcional)</label>
            <input type="file" id="al_foto" name="foto_alerta" class="form-control" accept="image/jpeg,image/png,image/webp">
        </div>
        <div class="form-group">
            <label for="al_desc" class="form-label">Señas particulares y detalles *</label>
            <textarea id="al_desc" name="descripcion" class="form-control" rows="3" required placeholder="Color, collar, tamaño o situación actual (sin abrir comentarios públicos)."></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-auto">Publicar reporte</button>
    </form>
</section>
<?php endif; ?>

<?php if (empty($alerts)): ?>
    <div class="ap-empty-state">
        <span class="material-symbols-rounded" aria-hidden="true">campaign</span>
        <h2>No hay alertas o reportes activos en este filtro</h2>
    </div>
<?php else: ?>
    <div class="ap-providers-grid">
        <?php foreach ($alerts as $al): ?>
            <?php
            $alId = (int)$al['id'];
            $isLost = (($al['tipo_alerta'] ?? 'rescate') === 'desaparecido');
            $waNum = preg_replace('/\D+/', '', (string)$al['telefono_contacto']);
            $waText = $isLost
                ? 'Hola, tengo información sobre el animal desaparecido en AmorPeludo: ' . $al['titulo']
                : 'Hola, vi la alerta de rescate en AmorPeludo: ' . $al['titulo'];
            $waUrl = 'https://wa.me/' . $waNum . '?text=' . rawurlencode($waText);
            $canEdit = is_authenticated() && ((int)(auth_user()['id'] ?? 0) === (int)$al['usuario_id'] || (auth_user()['rol'] ?? '') === 'admin');
            $hasCoords = !empty($al['latitud']) && !empty($al['longitud']);
            $mapUrl = $hasCoords ? 'https://www.google.com/maps?q=' . urlencode($al['latitud'] . ',' . $al['longitud']) : '';
            ?>
            <article class="ap-surface">
                <?php if (!empty($al['foto_alerta'])): ?>
                    <img src="<?= e(uploads_url($al['foto_alerta'], 'general')) ?>" alt="<?= e($al['titulo']) ?>" class="ap-alert-photo">
                <?php endif; ?>
                <div class="flex-between">
                    <span class="ap-urgency-badge <?= $isLost ? 'ap-alert-type--desaparecido' : 'ap-urgency-badge--' . e($al['urgencia']) ?>">
                        <?= $isLost ? 'Animal Desaparecido' : 'Urgencia ' . e(ucfirst((string)$al['urgencia'])) ?>
                    </span>
                    <span class="ap-vial-status ap-vial-status--<?= e($al['estado']) ?>">
                        <?= e(ucfirst(str_replace('_', ' ', (string)$al['estado']))) ?>
                    </span>
                </div>
                <h3><?= e($al['titulo']) ?></h3>
                <div class="ap-provider-card__meta">
                    <span class="material-symbols-rounded sm" aria-hidden="true">location_on</span>
                    <span><?= e($al['ubicacion_referencia']) ?> (<?= e($al['municipio_nombre']) ?>, <?= e($al['provincia_nombre']) ?>)</span>
                </div>
                <?php if ($isLost && !empty($al['fecha_extravio'])): ?>
                    <div class="ap-provider-card__meta">
                        <span class="material-symbols-rounded sm" aria-hidden="true">calendar_today</span>
                        <span>Extraviado el <?= e($al['fecha_extravio']) ?></span>
                    </div>
                <?php endif; ?>
                <p><?= e($al['descripcion']) ?></p>

                <div class="ap-admin-actions">
                    <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-auto btn-sm">
                        <span class="material-symbols-rounded sm" aria-hidden="true">chat</span>
                        <span><?= $isLost ? 'Reportar avistamiento' : 'Ayudar / WhatsApp' ?></span>
                    </a>
                    <?php if ($hasCoords): ?>
                        <a href="<?= e($mapUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-auto btn-sm">
                            <span class="material-symbols-rounded sm" aria-hidden="true">map</span>
                            <span>Ver en mapa</span>
                        </a>
                    <?php endif; ?>
                    <?php if ($canEdit && !in_array($al['estado'], ['rescatado', 'encontrado'], true)): ?>
                        <form action="<?= e(url('alertas/' . $alId . '/estado')) ?>" method="POST">
                            <?= csrf_field() ?>
                            <button type="submit" name="estado" value="<?= $isLost ? 'encontrado' : 'rescatado' ?>" class="btn btn-secondary btn-auto btn-sm">
                                <?= $isLost ? 'Marcar encontrado' : 'Marcar rescatado' ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
