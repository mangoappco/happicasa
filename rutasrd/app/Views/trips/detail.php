<?php
declare(strict_types=1);
/** @var array $trip */
/** @var bool $canSeePrivateInfo */
/** @var array|null $confirmedBooking */
/** @var bool $isDriver */
/** @var array $driverReviews */
/** @var array $breakdownSample */

$prefs = json_decode((string) ($trip['preferences'] ?? '{}'), true) ?: [];
$waypoints = json_decode((string) ($trip['waypoints'] ?? '[]'), true) ?: [];
$recurringDays = json_decode((string) ($trip['recurring_days'] ?? '[]'), true) ?: [];
$photoRel = (string) ($trip['vehicle_photo_url'] ?? '');
$imgSrc = ($photoRel !== '' && !str_starts_with($photoRel, 'assets/'))
    ? url('media/vehiculos/' . basename($photoRel))
    : asset($photoRel !== '' ? $photoRel : 'assets/img/defaults/default_general.svg');
$formattedWaypoints = array_values(array_filter(array_map(static function ($wp): string {
    if (is_string($wp)) {
        return trim($wp);
    }
    if (is_array($wp)) {
        $city = trim((string) ($wp['city'] ?? ($wp['nombre'] ?? '')));
        $landmark = trim((string) ($wp['landmark'] ?? ($wp['punto'] ?? '')));
        return $landmark !== '' ? "{$city} ({$landmark})" : $city;
    }
    return '';
}, $waypoints)));

$waShareText = sprintf(
    'Viaje confirmado en RutasRD: %s -> %s (%s). Conductor: %s. Vehículo: %s %s (%s). Placa: %s.',
    $trip['origin_city'],
    $trip['destination_city'],
    date('d/m/Y h:i A', strtotime((string)$trip['departure_datetime'])),
    $trip['driver_name'],
    $trip['vehicle_brand'],
    $trip['vehicle_model'],
    $trip['vehicle_color'],
    $trip['vehicle_plate'] ?? 'Protegida hasta confirmar'
);
?>

<div class="av-detail-grid">
    <div>
        <section class="av-panel">
            <img src="<?= e($imgSrc) ?>" alt="<?= e($trip['vehicle_brand'] . ' ' . $trip['vehicle_model']) ?>" class="av-trip-banner-img">
            <div class="av-route-line">
                <span><?= e($trip['origin_city']) ?></span>
                <span class="material-symbols-rounded sm" aria-hidden="true">arrow_forward</span>
                <span><?= e($trip['destination_city']) ?></span>
            </div>

            <div class="av-route-meta">
                <span>Salida: <strong><?= e(date('d/m/Y h:i A', strtotime((string)$trip['departure_datetime']))) ?></strong></span>
                <span>Cupos disponibles: <strong><?= e((string)$trip['available_seats']) ?> de <?= e((string)$trip['total_seats']) ?></strong></span>
            </div>

            <p><strong>Punto de encuentro:</strong> <?= e($trip['origin_landmark']) ?></p>
            <p><strong>Punto de llegada:</strong> <?= e($trip['destination_landmark']) ?></p>

            <?php if (!empty($formattedWaypoints)): ?>
                <p><strong>Paradas intermedias:</strong> <?= e(implode(' · ', $formattedWaypoints)) ?></p>
            <?php endif; ?>

            <?php if (!empty($trip['is_recurring']) && !empty($recurringDays)): ?>
                <p><strong>Ruta recurrente:</strong> <?= e(implode(', ', array_map('strval', $recurringDays))) ?></p>
            <?php endif; ?>

            <div class="av-filter-chips">
                <span class="av-badge"><?= e($trip['vehicle_brand'] . ' ' . $trip['vehicle_model'] . ' ' . $trip['vehicle_year'] . ' (' . $trip['vehicle_color'] . ')') ?></span>
                <?php if ((int)$trip['vehicle_has_ac'] === 1): ?><span class="av-badge">Aire Acondicionado</span><?php endif; ?>
                <?php if (!empty($prefs['women_only'])): ?><span class="av-badge av-badge--gold">Solo Mujeres</span><?php endif; ?>
                <?php if (!empty($prefs['luggage'])): ?><span class="av-badge">Equipaje: <?= e((string)$prefs['luggage']) ?></span><?php endif; ?>
                <span class="av-badge"><?= !empty($prefs['pets']) ? 'Acepta mascotas' : 'Sin mascotas' ?></span>
                <span class="av-badge"><?= !empty($prefs['children']) ? 'Acepta niños' : 'Sin niños' ?></span>
                <span class="av-badge"><?= !empty($prefs['seniors']) ? 'Acepta adultos mayores' : 'Sin adultos mayores' ?></span>
            </div>

            <?php if (!empty($trip['notes'])): ?>
                <p><strong>Notas del conductor:</strong> <?= e($trip['notes']) ?></p>
            <?php endif; ?>

            <?php if ($canSeePrivateInfo): ?>
                <div class="av-privacy-box">
                    <span class="material-symbols-rounded sm" aria-hidden="true">lock_open</span>
                    <div>
                        <strong>Datos verificados desbloqueados:</strong><br>
                        Placa del vehículo: <strong><?= e((string)$trip['vehicle_plate']) ?></strong> · Teléfono conductor: <strong><?= e((string)$trip['driver_phone']) ?></strong>
                        <?php if ($confirmedBooking): ?>
                            <div class="av-inline-actions">
                                <span class="av-pin-chip">PIN: <?= e((string)$confirmedBooking['boarding_pin']) ?></span>
                                <a href="<?= e(url('viajes/chat/' . (int)$confirmedBooking['id'])) ?>" class="btn btn-primary btn-sm btn-auto">Abrir Chat Privado</a>
                                <a href="https://wa.me/?text=<?= e(rawurlencode($waShareText)) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm btn-auto">Compartir viaje por WhatsApp</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="av-privacy-box">
                    <span class="material-symbols-rounded sm" aria-hidden="true">shield_lock</span>
                    <div>
                        <strong>Privacidad activa:</strong> La placa exacta del vehículo, el teléfono del conductor, el chat privado y tu PIN de 4 dígitos se desbloquean automáticamente cuando tu reserva sea confirmada.
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <section class="av-panel">
            <h2 class="av-panel__title">
                <span class="material-symbols-rounded sm" aria-hidden="true">reviews</span>
                <span>Conductor: <?= e($trip['driver_name']) ?> (<?= e(number_format((float)$trip['driver_rating'], 1)) ?> / 5.0)</span>
            </h2>
            <?php if (empty($driverReviews)): ?>
                <p>Aún no tiene reseñas registradas en rutas anteriores.</p>
            <?php else: ?>
                <?php foreach ($driverReviews as $rev): ?>
                    <p><strong><?= e($rev['reviewer_name']) ?></strong> (<?= e((string)$rev['rating']) ?>/5): <?= e((string)$rev['comment']) ?></p>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </div>

    <aside class="av-panel">
        <h2 class="av-panel__title">
            <span class="material-symbols-rounded sm" aria-hidden="true">confirmation_number</span>
            <span>Reservar Asiento</span>
        </h2>

        <?php if ($isDriver): ?>
            <p>Eres el conductor de esta ruta. Puedes gestionar reservas pendientes o validar el PIN de abordaje en <strong>Mis Viajes</strong>.</p>
            <a href="<?= e(url('mis-viajes')) ?>" class="btn btn-primary">Ir a Mis Viajes</a>
        <?php elseif ((int)$trip['available_seats'] < 1 || $trip['status'] !== 'open'): ?>
            <p>Esta ruta ya no tiene asientos disponibles.</p>
        <?php elseif (!is_authenticated()): ?>
            <div class="av-breakdown">
                <div class="av-breakdown__row">
                    <span>Aporte base (1 asiento):</span>
                    <strong>RD$ <?= e(number_format((float)$breakdownSample['base_subtotal'], 2)) ?></strong>
                </div>
                <div class="av-breakdown__row">
                    <span>Tarifa servicio pasajero (4.5%):</span>
                    <strong>RD$ <?= e(number_format((float)$breakdownSample['passenger_fee'], 2)) ?></strong>
                </div>
                <div class="av-breakdown__row av-breakdown__total">
                    <span>Total a pagar:</span>
                    <span>RD$ <?= e(number_format((float)$breakdownSample['passenger_total_paid'], 2)) ?></span>
                </div>
            </div>
            <p>Para contactar al chofer, inicia sesión con WhatsApp y realiza primero el pago automático de tu asiento (evita acuerdos fuera de la plataforma).</p>
            <a href="<?= e(url('login')) ?>" class="btn btn-primary">Ingresar para Pagar y Contactar</a>
        <?php else: ?>
            <form method="post" action="<?= e(url('viaje/' . (int)$trip['id'] . '/reservar')) ?>" data-booking-form="1" data-base-price="<?= e((string)$trip['base_price_per_seat']) ?>">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label" for="seats_booked">Cantidad de asientos</label>
                    <select id="seats_booked" name="seats_booked" class="form-control">
                        <?php for ($i = 1; $i <= min(4, (int)$trip['available_seats']); $i++): ?>
                            <option value="<?= $i ?>"><?= $i ?> asiento<?= $i > 1 ? 's' : '' ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="payment_method">Método de pago automático (requerido para contactar)</label>
                    <select id="payment_method" name="payment_method" class="form-control">
                        <option value="online_card" selected>Pago automático en línea (Tarjeta / Pre-pago seguro)</option>
                    </select>
                </div>

                <div class="av-breakdown" aria-live="polite">
                    <div class="av-breakdown__row">
                        <span>Aporte base del asiento:</span>
                        <strong data-calc="base">RD$ <?= e(number_format((float)$breakdownSample['base_subtotal'], 2)) ?></strong>
                    </div>
                    <div class="av-breakdown__row">
                        <span>Tarifa de servicio pasajero (4.5%):</span>
                        <strong data-calc="fee">RD$ <?= e(number_format((float)$breakdownSample['passenger_fee'], 2)) ?></strong>
                    </div>
                    <div class="av-breakdown__row av-breakdown__total">
                        <span>Total a pre-pagar:</span>
                        <span data-calc="total">RD$ <?= e(number_format((float)$breakdownSample['passenger_total_paid'], 2)) ?></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <span class="material-symbols-rounded sm" aria-hidden="true">lock_open</span>
                    <span><?= (int)$trip['instant_booking'] === 1 ? 'Pagar y Confirmar Reserva Instantánea' : 'Pagar y Enviar Solicitud al Chofer' ?></span>
                </button>
            </form>
        <?php endif; ?>
    </aside>
</div>
