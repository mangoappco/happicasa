<?php
declare(strict_types=1);
/** @var array $centers */
/** @var array $organizations */
/** @var array $allCenters */
/** @var array $allOrganizations */
/** @var string $selectedDestino */
/** @var array $recentDonations */
/** @var array $provincias */
/** @var array $regiones */
/** @var array $insumosCatalogo */
/** @var array $filters */

$estadoLabels = [
    'recaudando'      => 'Recaudando',
    'en_construccion' => 'En construcción',
    'operativo'       => 'Operativo',
];
$orgTypeLabels = [
    'refugio'                  => 'Refugio',
    'fundacion'                => 'Fundación',
    'rescatista_independiente' => 'Rescatista',
];
$activeTipo = (string)($filters['tipo'] ?? '');
$activeRegion = (string)($filters['region'] ?? '');
?>
<section class="ap-hero">
    <span class="ap-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">volunteer_activism</span>
        Red Nacional Conectada por HappiCasaRD · Transparencia Estructurada
    </span>
    <h1 class="ap-hero__title">Centros Veterinarios Regionales y Refugios</h1>
    <p class="ap-hero__subtitle">
        <strong>Misión:</strong> Que ningún animal se quede sin atención veterinaria por falta de recursos en RD. Comenzamos con 4 centros regionales —inaugurando nuestro modelo piloto en la Costa Norte— junto a organizaciones y refugios aliados.
    </p>
</section>

<form id="catalogFilterForm" action="<?= e(url('donaciones-centros')) ?>" method="GET" class="ap-funnel-form">
    <?php if ($activeTipo !== ''): ?>
        <input type="hidden" name="tipo" value="<?= e($activeTipo) ?>">
    <?php endif; ?>

    <div class="catalog-search-bar">
        <div class="catalog-search-box">
            <span class="material-symbols-rounded catalog-search-icon" aria-hidden="true">search</span>
            <input type="search" id="q" name="q" class="form-control catalog-search-input" value="<?= e($filters['q'] ?? '') ?>" placeholder="Buscar centro regional, organización, refugio o provincia..." aria-label="Buscar centro u organización">
        </div>
        <button type="submit" class="btn btn-primary catalog-search-btn">Buscar</button>
    </div>

    <div class="ap-category-strip" aria-label="Tipo de destino">
        <a href="<?= e(url('donaciones-centros')) ?>" class="ap-chip <?= $activeTipo === '' ? 'ap-chip--active' : '' ?>">
            <span>Todos (<?= count($allCenters) + count($allOrganizations) ?>)</span>
        </a>
        <a href="<?= e(url('donaciones-centros?tipo=centro')) ?>" class="ap-chip <?= $activeTipo === 'centro' ? 'ap-chip--active' : '' ?>">
            <span class="material-symbols-rounded sm" aria-hidden="true">local_hospital</span>
            <span>Centros Regionales (<?= count($allCenters) ?>)</span>
        </a>
        <a href="<?= e(url('donaciones-centros?tipo=organizacion')) ?>" class="ap-chip <?= $activeTipo === 'organizacion' ? 'ap-chip--active' : '' ?>">
            <span class="material-symbols-rounded sm" aria-hidden="true">groups</span>
            <span>Organizaciones y Refugios (<?= count($allOrganizations) ?>)</span>
        </a>
    </div>

    <div class="ap-secondary-filters">
        <select id="region" name="region" class="form-control ap-secondary-control" data-auto-submit="1" aria-label="Región">
            <option value="">Todas las regiones de RD</option>
            <?php foreach ($regiones as $rKey => $rLabel): ?>
                <option value="<?= e($rKey) ?>" <?= $activeRegion === $rKey ? 'selected' : '' ?>>
                    <?= e($rLabel) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="provincia" name="provincia" class="form-control ap-secondary-control" data-auto-submit="1" aria-label="Provincia">
            <option value="">Todas las provincias</option>
            <?php foreach ($provincias as $prov): ?>
                <option value="<?= e((string)$prov['id']) ?>" <?= ((int)($filters['provincia_id'] ?? 0) === (int)$prov['id']) ? 'selected' : '' ?>>
                    <?= e($prov['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</form>

<div class="ap-donations-layout">
    <div>
        <?php if (empty($centers) && empty($organizations)): ?>
            <div class="ap-empty-state">
                <span class="material-symbols-rounded" aria-hidden="true">local_hospital</span>
                <h2>No hay centros ni organizaciones con ese filtro</h2>
                <a href="<?= e(url('donaciones-centros')) ?>" class="btn btn-primary btn-auto">Ver todos los destinos</a>
            </div>
        <?php else: ?>
            <?php if (!empty($centers)): ?>
                <h2 class="ap-section-heading">Red de Centros Veterinarios Regionales (<?= count($centers) ?>)</h2>
                <?php foreach ($centers as $c): ?>
                    <?php
                    $metaRd = max(1.0, (float)$c['meta_rd']);
                    $recRd = (float)$c['recaudado_rd'];
                    $pctRd = min(100, (int)round(($recRd / $metaRd) * 100));

                    $insMeta = max(1, (int)$c['insumos_meta']);
                    $insRec = (int)$c['insumos_recibidos'];
                    $pctIns = min(100, (int)round(($insRec / $insMeta) * 100));
                    ?>
                    <article class="ap-surface <?= !empty($c['es_piloto']) ? 'ap-surface--pilot' : '' ?>">
                        <div class="flex-between">
                            <div>
                                <span class="ap-org-type"><?= e($c['cobertura_regional'] ?: ($c['municipio_nombre'] . ', ' . $c['provincia_nombre'])) ?></span>
                                <?php if (!empty($c['es_piloto'])): ?>
                                    <span class="ap-pilot-badge">Modelo Piloto Inaugural</span>
                                <?php endif; ?>
                            </div>
                            <span class="ap-vial-status ap-vial-status--<?= e($c['estado'] === 'operativo' ? 'rescatado' : 'en_camino') ?>">
                                <?= e($estadoLabels[$c['estado']] ?? $c['estado']) ?>
                            </span>
                        </div>
                        <h3><?= e($c['nombre_centro']) ?></h3>
                        <p class="ap-donation-loc">Sede inicial: <?= e($c['municipio_nombre']) ?>, <?= e($c['provincia_nombre']) ?></p>

                        <div class="ap-progress-wrap">
                            <div class="ap-progress-label">
                                <span>Fondos recaudados: RD$ <?= e(number_format($recRd, 0, '.', ',')) ?></span>
                                <span>Meta: RD$ <?= e(number_format($metaRd, 0, '.', ',')) ?> (<?= $pctRd ?>%)</span>
                            </div>
                            <progress class="ap-progress" value="<?= (int)$recRd ?>" max="<?= (int)$metaRd ?>"></progress>
                        </div>

                        <div class="ap-progress-wrap">
                            <div class="ap-progress-label">
                                <span>Insumos médicos: <?= $insRec ?> unidades</span>
                                <span>Meta: <?= $insMeta ?> (<?= $pctIns ?>%)</span>
                            </div>
                            <progress class="ap-progress ap-progress--accent" value="<?= $insRec ?>" max="<?= $insMeta ?>"></progress>
                        </div>

                        <div class="ap-donation-card-foot">
                            <button type="button" class="btn btn-outline btn-auto btn-sm" data-select-destino="centro:<?= (int)$c['id'] ?>">
                                <span class="material-symbols-rounded sm" aria-hidden="true">volunteer_activism</span>
                                <span>Aportar a este centro</span>
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if (!empty($organizations)): ?>
                <h2 class="ap-section-heading">Organizaciones y Refugios Aliados (<?= count($organizations) ?>)</h2>
                <?php foreach ($organizations as $org): ?>
                    <article class="ap-surface">
                        <div class="flex-between">
                            <span class="ap-org-type"><?= e($orgTypeLabels[$org['tipo_org']] ?? $org['tipo_org']) ?> · <?= e($org['municipio_nombre']) ?>, <?= e($org['provincia_nombre']) ?></span>
                            <?php if (!empty($org['verificada'])): ?>
                                <span class="ap-clinical-pill ap-clinical-pill--ok">Verificada</span>
                            <?php endif; ?>
                        </div>
                        <h3><?= e($org['nombre_org']) ?></h3>
                        <p class="ap-donation-loc"><?= e(mb_strimwidth((string)$org['descripcion'], 0, 140, '...')) ?></p>

                        <div class="ap-org-stats-row">
                            <span>Fondos recibidos: <strong>RD$ <?= e(number_format((float)$org['recaudado_rd'], 0, '.', ',')) ?></strong></span>
                            <span>Insumos recibidos: <strong><?= (int)$org['insumos_recibidos'] ?> unidades</strong></span>
                        </div>

                        <div class="ap-donation-card-foot">
                            <button type="button" class="btn btn-primary btn-auto btn-sm" data-select-destino="org:<?= (int)$org['id'] ?>">
                                <span class="material-symbols-rounded sm" aria-hidden="true">volunteer_activism</span>
                                <span>Donar a esta organización</span>
                            </button>
                            <a href="<?= e(url('organizacion/' . urlencode((string)$org['slug']))) ?>" class="btn btn-outline btn-auto btn-sm">
                                Ver ficha
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>

        <section class="ap-surface">
            <h2>Aportes Estructurados Recientes</h2>
            <?php if (empty($recentDonations)): ?>
                <p>Sé la primera persona en registrar un aporte para los centros regionales u organizaciones aliadas.</p>
            <?php else: ?>
                <div class="ap-donations-table-wrap">
                    <table class="ap-donations-table">
                        <thead>
                            <tr>
                                <th>Donante</th>
                                <th>Destino</th>
                                <th>Aporte</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentDonations as $don): ?>
                                <tr>
                                    <td><?= e($don['nombre_donante_publico']) ?></td>
                                    <td><?= e($don['destino_nombre']) ?></td>
                                    <td>
                                        <?php if ($don['tipo_aporte'] === 'dinero'): ?>
                                            <strong><?= e($don['moneda']) ?> <?= e(number_format((float)$don['monto'], 2, '.', ',')) ?></strong>
                                        <?php else: ?>
                                            <strong><?= (int)$don['cantidad_insumo'] ?> × <?= e($insumosCatalogo[$don['insumo_estructurado']] ?? $don['insumo_estructurado']) ?></strong>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="ap-clinical-pill ap-clinical-pill--ok"><?= e(ucfirst((string)$don['estado'])) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <aside id="donationFormPanel" class="ap-surface">
        <h2>Registrar Aporte</h2>
        <p>Formulario estrictamente estructurado (fondos o insumos médicos) para centros regionales, organizaciones y refugios.</p>

        <form id="structuredDonationForm" action="<?= e(url('donaciones-centros/aportar')) ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="destino_valor" class="form-label">Destino del aporte *</label>
                <select id="destino_valor" name="destino_valor" class="form-control" required>
                    <optgroup label="Centros Veterinarios Regionales">
                        <?php foreach ($allCenters as $c): ?>
                            <?php $val = 'centro:' . (int)$c['id']; ?>
                            <option value="<?= e($val) ?>" <?= $selectedDestino === $val ? 'selected' : '' ?>>
                                <?= e($c['nombre_centro']) ?>
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                    <?php if (!empty($allOrganizations)): ?>
                        <optgroup label="Organizaciones y Refugios">
                            <?php foreach ($allOrganizations as $org): ?>
                                <?php $val = 'org:' . (int)$org['id']; ?>
                                <option value="<?= e($val) ?>" <?= $selectedDestino === $val ? 'selected' : '' ?>>
                                    <?= e($org['nombre_org']) ?> (<?= e($org['municipio_nombre']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="tipo_aporte" class="form-label">Tipo de aporte *</label>
                <select id="tipo_aporte" name="tipo_aporte" class="form-control" required>
                    <option value="dinero">Aporte monetario</option>
                    <option value="insumo">Donación de insumos médicos</option>
                </select>
            </div>

            <div id="donationMoneyFields">
                <div class="ap-filters__grid">
                    <div class="form-group">
                        <label for="moneda" class="form-label">Moneda *</label>
                        <select id="moneda" name="moneda" class="form-control">
                            <option value="RD$">RD$</option>
                            <option value="USD">USD</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="monto" class="form-label">Monto *</label>
                        <input type="number" id="monto" name="monto" class="form-control" min="50" step="50" value="500">
                    </div>
                </div>
            </div>

            <div id="donationSupplyFields" class="d-none">
                <div class="form-group">
                    <label for="insumo_estructurado" class="form-label">Insumo médico *</label>
                    <select id="insumo_estructurado" name="insumo_estructurado" class="form-control">
                        <?php foreach ($insumosCatalogo as $k => $lbl): ?>
                            <option value="<?= e($k) ?>"><?= e($lbl) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="cantidad_insumo" class="form-label">Cantidad *</label>
                    <input type="number" id="cantidad_insumo" name="cantidad_insumo" class="form-control" min="1" step="1" value="5">
                </div>
            </div>

            <div class="form-group">
                <label for="nombre_donante_publico" class="form-label">Nombre público (opcional)</label>
                <input type="text" id="nombre_donante_publico" name="nombre_donante_publico" class="form-control" maxlength="120" placeholder="Anónimo">
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <span class="material-symbols-rounded sm" aria-hidden="true">volunteer_activism</span>
                <span>Registrar aporte</span>
            </button>
        </form>
    </aside>
</div>
