<?php
declare(strict_types=1);
/** @var array $approvedVehicles */
/** @var array $provincias */
$user = auth_user();
$isKycOk = !empty($user['verificado_kyc']);
?>
<section class="av-panel">
    <h1 class="av-panel__title">
        <span class="material-symbols-rounded sm" aria-hidden="true">add_road</span>
        <span>Publicar Ruta Programada</span>
    </h1>

    <?php if (!$isKycOk || empty($approvedVehicles)): ?>
        <div class="alert alert-error">
            <span class="material-symbols-rounded sm" aria-hidden="true">verified_user</span>
            <span>
                Para publicar viajes debes tener tu cédula y al menos un vehículo con licencia y matrícula aprobados.
                <a href="<?= e(url('mi-vehiculo')) ?>">Ir a Verificar Vehículo</a>
            </span>
        </div>
    <?php else: ?>
        <form method="post" action="<?= e(url('publicar-viaje')) ?>">
            <?= csrf_field() ?>

            <div class="av-search-grid">
                <div class="form-group">
                    <label class="form-label" for="vehicle_id">Vehículo verificado *</label>
                    <select id="vehicle_id" name="vehicle_id" class="form-control" required>
                        <?php foreach ($approvedVehicles as $v): ?>
                            <option value="<?= (int)$v['id'] ?>">
                                <?= e($v['brand'] . ' ' . $v['model'] . ' (' . $v['plate_number'] . ') · máx ' . $v['seats_capacity'] . ' cupos') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="departure_datetime">Fecha y hora de salida *</label>
                    <input type="datetime-local" id="departure_datetime" name="departure_datetime" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="origin_city">Ciudad de origen *</label>
                    <input type="text" id="origin_city" name="origin_city" class="form-control" list="rdCitiesPub" placeholder="Ej. Santo Domingo" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="origin_landmark">Punto de encuentro origen *</label>
                    <input type="text" id="origin_landmark" name="origin_landmark" class="form-control" placeholder="Ej. Estación Metro Centro de los Héroes" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="destination_city">Ciudad de destino *</label>
                    <input type="text" id="destination_city" name="destination_city" class="form-control" list="rdCitiesPub" placeholder="Ej. Santiago" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="destination_landmark">Punto de llegada *</label>
                    <input type="text" id="destination_landmark" name="destination_landmark" class="form-control" placeholder="Ej. Monumento / Av. Las Carreras" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="total_seats">Asientos a compartir (1 a 4) *</label>
                    <select id="total_seats" name="total_seats" class="form-control" required>
                        <option value="1">1 asiento</option>
                        <option value="2">2 asientos</option>
                        <option value="3" selected>3 asientos</option>
                        <option value="4">4 asientos</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="base_price_per_seat">Aporte base por asiento (RD$) *</label>
                    <input type="number" id="base_price_per_seat" name="base_price_per_seat" class="form-control" min="100" step="50" value="600" required>
                    <small>Recibes neto (-4.5%): <strong id="driverNetPreview">RD$ 573.00</strong></small>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="waypoints">Paradas intermedias opcionales (separadas por coma)</label>
                <input type="text" id="waypoints" name="waypoints" class="form-control" placeholder="Ej. Villa Altagracia, Bonao, La Vega">
            </div>

            <div class="av-filter-chips">
                <label class="av-check-pill">
                    <input type="checkbox" name="instant_booking" value="1">
                    <span>Reserva instantánea</span>
                </label>
                <label class="av-check-pill">
                    <input type="checkbox" name="pref_women_only" value="1">
                    <span>Solo Mujeres</span>
                </label>
                <label class="av-check-pill">
                    <input type="checkbox" name="pref_pets" value="1">
                    <span>Acepta mascotas</span>
                </label>
                <label class="av-check-pill">
                    <input type="checkbox" name="pref_children" value="1">
                    <span>Acepta niños</span>
                </label>
                <label class="av-check-pill">
                    <input type="checkbox" name="pref_seniors" value="1">
                    <span>Acepta adultos mayores</span>
                </label>
                <label class="av-check-pill">
                    <input type="checkbox" id="is_recurring" name="is_recurring" value="1">
                    <span>Viaje recurrente semanal</span>
                </label>
            </div>

            <div id="recurringDaysWrap" class="av-filter-chips d-none">
                <?php foreach (['MON' => 'Lun', 'TUE' => 'Mar', 'WED' => 'Mié', 'THU' => 'Jue', 'FRI' => 'Vie', 'SAT' => 'Sáb', 'SUN' => 'Dom'] as $code => $label): ?>
                    <label class="av-check-pill">
                        <input type="checkbox" name="recurring_days[]" value="<?= $code ?>">
                        <span><?= $label ?></span>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="notes">Notas adicionales y reglas del trayecto</label>
                <textarea id="notes" name="notes" class="form-control" rows="3" placeholder="Ej. Salida puntual, espacio para una maleta mediana por pasajero."></textarea>
            </div>

            <datalist id="rdCitiesPub">
                <?php foreach ($provincias as $p): ?>
                    <option value="<?= e($p['nombre']) ?>">
                <?php endforeach; ?>
            </datalist>

            <button type="submit" class="btn btn-primary btn-auto">
                <span class="material-symbols-rounded sm" aria-hidden="true">publish</span>
                <span>Publicar Viaje (Máx. 2 rutas/día)</span>
            </button>
        </form>
    <?php endif; ?>
</section>
