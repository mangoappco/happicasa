<?php
declare(strict_types=1);
/** @var array $trips */
/** @var array $filters */
/** @var array $provincias */
?>
<section class="av-hero">
    <div class="av-hero__eyebrow">
        <span class="material-symbols-rounded sm" aria-hidden="true">commute</span>
        <span>Carpooling Interurbano Verificado · RD</span>
    </div>
    <h1 class="av-hero__title">Comparte tu ruta programada y divide combustible y peajes</h1>
    <p class="av-hero__subtitle">
        No somos taxi bajo demanda: conectamos conductores verificados con cédula, licencia y matrícula que ya realizan un trayecto interurbano con pasajeros que van en la misma dirección. Tarifa justa 4.5% pasajero + 4.5% conductor.
    </p>
    <div class="av-hero__actions">
        <a href="<?= e(url('publicar-viaje')) ?>" class="btn btn-secondary btn-auto">
            <span class="material-symbols-rounded sm" aria-hidden="true">add_road</span>
            <span>Publicar Ruta</span>
        </a>
        <a href="<?= e(url('mi-vehiculo')) ?>" class="btn btn-outline-light btn-auto">
            <span class="material-symbols-rounded sm" aria-hidden="true">verified_user</span>
            <span>Verificar Vehículo</span>
        </a>
    </div>
</section>

<section class="av-search-card" aria-label="Buscar viajes compartidos">
    <form method="get" action="<?= e(url('viajes')) ?>">
        <div class="av-search-grid">
            <div class="form-group">
                <label class="form-label" for="filter_origin">Origen</label>
                <input type="text" id="filter_origin" name="origin" class="form-control" list="rdCities" placeholder="Ej. Santo Domingo" value="<?= e($filters['origin'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="filter_destination">Destino</label>
                <input type="text" id="filter_destination" name="destination" class="form-control" list="rdCities" placeholder="Ej. Santiago" value="<?= e($filters['destination'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="filter_date">Fecha de salida</label>
                <input type="date" id="filter_date" name="date" class="form-control" value="<?= e($filters['date'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="filter_seats">Asientos</label>
                <select id="filter_seats" name="seats" class="form-control">
                    <option value="">Cualquiera</option>
                    <?php for ($s = 1; $s <= 4; $s++): ?>
                        <option value="<?= $s ?>" <?= ((string)($filters['seats'] ?? '') === (string)$s) ? 'selected' : '' ?>><?= $s ?> asiento<?= $s > 1 ? 's' : '' ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="filter_max_price">Aporte máx. (RD$)</label>
                <input type="number" id="filter_max_price" name="max_price" class="form-control" min="100" step="50" placeholder="Ej. 1200" value="<?= e($filters['max_price'] ?? '') ?>">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-auto">
                    <span class="material-symbols-rounded sm" aria-hidden="true">search</span>
                    <span>Buscar Rutas</span>
                </button>
            </div>
        </div>

        <div class="av-filter-chips">
            <label class="av-check-pill">
                <input type="checkbox" name="women_only" value="1" <?= !empty($filters['women_only']) ? 'checked' : '' ?>>
                <span class="material-symbols-rounded sm" aria-hidden="true">woman</span>
                <span>Solo Mujeres</span>
            </label>
            <label class="av-check-pill">
                <input type="checkbox" name="has_ac" value="1" <?= !empty($filters['has_ac']) ? 'checked' : '' ?>>
                <span class="material-symbols-rounded sm" aria-hidden="true">ac_unit</span>
                <span>Aire Acondicionado</span>
            </label>
            <label class="av-check-pill">
                <input type="checkbox" name="instant_only" value="1" <?= !empty($filters['instant_only']) ? 'checked' : '' ?>>
                <span class="material-symbols-rounded sm" aria-hidden="true">bolt</span>
                <span>Reserva Instantánea</span>
            </label>
            <label class="av-check-pill">
                <input type="checkbox" name="accepts_children" value="1" <?= !empty($filters['accepts_children']) ? 'checked' : '' ?>>
                <span class="material-symbols-rounded sm" aria-hidden="true">child_care</span>
                <span>Acepta niños</span>
            </label>
            <label class="av-check-pill">
                <input type="checkbox" name="accepts_seniors" value="1" <?= !empty($filters['accepts_seniors']) ? 'checked' : '' ?>>
                <span class="material-symbols-rounded sm" aria-hidden="true">elderly</span>
                <span>Acepta adultos mayores</span>
            </label>
        </div>

        <datalist id="rdCities">
            <?php foreach ($provincias as $p): ?>
                <option value="<?= e($p['nombre']) ?>">
            <?php endforeach; ?>
        </datalist>
    </form>
</section>

<?php if (empty($trips)): ?>
    <div class="av-panel">
        <h2 class="av-panel__title">
            <span class="material-symbols-rounded sm" aria-hidden="true">info</span>
            <span>No hay rutas disponibles con esos filtros</span>
        </h2>
        <p>Prueba quitando algún filtro o publica tu propio viaje programado para compartir gastos.</p>
    </div>
<?php else: ?>
    <div class="av-trips-grid">
        <?php foreach ($trips as $trip): ?>
            <?php
                $prefs = json_decode((string) ($trip['preferences'] ?? '{}'), true) ?: [];
                $photoRel = (string) ($trip['vehicle_photo_url'] ?? '');
                $imgSrc = ($photoRel !== '' && !str_starts_with($photoRel, 'assets/'))
                    ? url('media/vehiculos/' . basename($photoRel))
                    : asset($photoRel !== '' ? $photoRel : 'assets/img/defaults/default_general.svg');
            ?>
            <article class="av-trip-card">
                <div class="av-trip-card__media">
                    <img src="<?= e($imgSrc) ?>" alt="<?= e($trip['vehicle_brand'] . ' ' . $trip['vehicle_model']) ?>">
                    <span class="av-trip-card__price-pill">RD$ <?= e(number_format((float)$trip['base_price_per_seat'], 0)) ?> / asiento</span>
                </div>
                <div class="av-trip-card__body">
                    <div class="av-route-line">
                        <span><?= e($trip['origin_city']) ?></span>
                        <span class="material-symbols-rounded sm" aria-hidden="true">arrow_forward</span>
                        <span><?= e($trip['destination_city']) ?></span>
                    </div>

                    <div class="av-route-meta">
                        <span>
                            <span class="material-symbols-rounded sm" aria-hidden="true">schedule</span>
                            <?= e(date('d/m/Y h:i A', strtotime((string)$trip['departure_datetime']))) ?>
                        </span>
                        <span>
                            <span class="material-symbols-rounded sm" aria-hidden="true">event_seat</span>
                            <?= e((string)$trip['available_seats']) ?> / <?= e((string)$trip['total_seats']) ?> cupos
                        </span>
                    </div>

                    <div class="av-route-meta">
                        <?php if ((int)$trip['driver_kyc'] === 1): ?>
                            <span class="av-badge av-badge--ok">
                                <span class="material-symbols-rounded sm" aria-hidden="true">verified</span>
                                Conductor Verificado
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($trip['instant_booking'])): ?>
                            <span class="av-badge">
                                <span class="material-symbols-rounded sm" aria-hidden="true">bolt</span>
                                Instantánea
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($prefs['women_only'])): ?>
                            <span class="av-badge av-badge--gold">Solo Mujeres</span>
                        <?php endif; ?>
                        <?php if ((int)$trip['vehicle_has_ac'] === 1): ?>
                            <span class="av-badge">A/C</span>
                        <?php endif; ?>
                        <span class="av-badge"><?= !empty($prefs['children']) ? 'Acepta niños' : 'Sin niños' ?></span>
                        <span class="av-badge"><?= !empty($prefs['seniors']) ? 'Acepta adultos mayores' : 'Sin adultos mayores' ?></span>
                    </div>

                    <div class="av-driver-row">
                        <span>
                            <strong><?= e($trip['driver_name']) ?></strong> · <?= e(number_format((float)$trip['driver_rating'], 1)) ?>
                            <span class="material-symbols-rounded sm" aria-hidden="true">star</span>
                        </span>
                        <a href="<?= e(url('viaje/' . (int)$trip['id'])) ?>" class="btn btn-primary btn-sm btn-auto">
                            Ver ruta
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
