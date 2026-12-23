<?php
declare(strict_types=1);
/** @var array $passengerBookings */
/** @var array $driverBookings */
/** @var array $driverTrips */
?>
<section class="av-panel">
    <h1 class="av-panel__title">
        <span class="material-symbols-rounded sm" aria-hidden="true">confirmation_number</span>
        <span>Mis Reservas como Pasajero</span>
    </h1>
    <?php if (empty($passengerBookings)): ?>
        <p>Aún no has reservado asientos en ninguna ruta. <a href="<?= e(url('viajes')) ?>">Explorar rutas disponibles</a>.</p>
    <?php else: ?>
        <div class="av-table-wrap">
            <table class="av-table">
                <thead>
                    <tr>
                        <th>Ruta y Salida</th>
                        <th>Vehículo / Conductor</th>
                        <th>Desglose 4.5%</th>
                        <th>PIN / Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($passengerBookings as $b): ?>
                        <?php $isConfirmed = in_array($b['status'], ['confirmed', 'boarded', 'completed'], true); ?>
                        <tr>
                            <td>
                                <strong><?= e($b['origin_city'] . ' → ' . $b['destination_city']) ?></strong><br>
                                <small><?= e(date('d/m/Y h:i A', strtotime((string)$b['departure_datetime']))) ?></small>
                            </td>
                            <td>
                                <?= e($b['driver_name']) ?><br>
                                <?php if ($isConfirmed): ?>
                                    <small><?= e($b['vehicle_brand'] . ' ' . $b['vehicle_model'] . ' · Placa ' . $b['vehicle_plate']) ?></small>
                                <?php else: ?>
                                    <small>Placa oculta hasta confirmar</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                Base: RD$ <?= e(number_format((float)$b['base_subtotal'], 2)) ?><br>
                                +4.5% serv.: RD$ <?= e(number_format((float)$b['passenger_fee'], 2)) ?><br>
                                <strong>Total: RD$ <?= e(number_format((float)$b['passenger_total_paid'], 2)) ?></strong>
                            </td>
                            <td>
                                <span class="av-badge"><?= e(carpool_status_label((string)$b['status'])) ?></span><br>
                                <?php if ($isConfirmed): ?>
                                    <span class="av-pin-chip">PIN <?= e($b['boarding_pin']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="av-inline-actions">
                                    <?php if ($isConfirmed): ?>
                                        <a href="<?= e(url('viajes/chat/' . (int)$b['id'])) ?>" class="btn btn-primary btn-sm btn-auto">Chat</a>
                                    <?php endif; ?>
                                    <?php if (in_array($b['status'], ['pending_approval', 'confirmed'], true)): ?>
                                        <form method="post" action="<?= e(url('reservas/' . (int)$b['id'] . '/cancelar')) ?>">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm btn-auto">Cancelar</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($b['status'] === 'completed' && (int)$b['already_reviewed'] === 0): ?>
                                        <form method="post" action="<?= e(url('reservas/' . (int)$b['id'] . '/resena')) ?>" class="av-inline-actions">
                                            <?= csrf_field() ?>
                                            <select name="rating" class="form-control">
                                                <option value="5">5 estrellas</option>
                                                <option value="4">4 estrellas</option>
                                                <option value="3">3 estrellas</option>
                                                <option value="2">2 estrellas</option>
                                                <option value="1">1 estrella</option>
                                            </select>
                                            <input type="text" name="comment" class="form-control" placeholder="Comentario breve">
                                            <button type="submit" class="btn btn-secondary btn-sm btn-auto">Calificar</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="av-panel">
    <h2 class="av-panel__title">
        <span class="material-symbols-rounded sm" aria-hidden="true">pin</span>
        <span>Reservas en Mis Viajes (Conductor)</span>
    </h2>
    <?php if (empty($driverBookings)): ?>
        <p>No tienes pasajeros registrados en tus rutas publicadas aún.</p>
    <?php else: ?>
        <div class="av-table-wrap">
            <table class="av-table">
                <thead>
                    <tr>
                        <th>Pasajero</th>
                        <th>Ruta</th>
                        <th>Pago Neto (-4.5%)</th>
                        <th>Estado</th>
                        <th>Validar PIN / Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($driverBookings as $db): ?>
                        <tr>
                            <td>
                                <strong><?= e($db['passenger_name']) ?></strong><br>
                                <small><?= in_array($db['status'], ['confirmed', 'boarded', 'completed'], true) ? e($db['passenger_phone']) : 'Tel. oculto hasta confirmar' ?></small>
                            </td>
                            <td>
                                <?= e($db['origin_city'] . ' → ' . $db['destination_city']) ?><br>
                                <small><?= e((string)$db['seats_booked']) ?> asiento(s) · <?= e(carpool_status_label((string)$db['payment_method'])) ?></small>
                            </td>
                            <td><strong>RD$ <?= e(number_format((float)$db['driver_net_payout'], 2)) ?></strong></td>
                            <td>
                                <span class="av-badge"><?= e(carpool_status_label((string)$db['status'])) ?></span>
                                <?php if ($db['payment_method'] === 'online_card'): ?>
                                    <br><small><strong>Pre-pagada (automático)</strong></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="av-inline-actions">
                                    <?php if ($db['status'] === 'pending_approval'): ?>
                                        <form method="post" action="<?= e(url('reservas/' . (int)$db['id'] . '/responder')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="decision" value="accept">
                                            <button type="submit" class="btn btn-primary btn-sm btn-auto">Aprobar</button>
                                        </form>
                                        <form method="post" action="<?= e(url('reservas/' . (int)$db['id'] . '/responder')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="decision" value="reject">
                                            <button type="submit" class="btn btn-outline-danger btn-sm btn-auto">Rechazar</button>
                                        </form>
                                    <?php elseif ($db['status'] === 'confirmed'): ?>
                                        <form method="post" action="<?= e(url('reservas/' . (int)$db['id'] . '/verificar-pin')) ?>" class="av-inline-actions">
                                            <?= csrf_field() ?>
                                            <input type="text" name="boarding_pin" class="form-control av-pin-input" maxlength="4" placeholder="PIN 4d" required>
                                            <button type="submit" class="btn btn-primary btn-sm btn-auto">Validar PIN</button>
                                        </form>
                                        <a href="<?= e(url('viajes/chat/' . (int)$db['id'])) ?>" class="btn btn-secondary btn-sm btn-auto">Chat</a>
                                    <?php elseif ($db['status'] === 'completed' && (int)$db['already_reviewed'] === 0): ?>
                                        <form method="post" action="<?= e(url('reservas/' . (int)$db['id'] . '/resena')) ?>" class="av-inline-actions">
                                            <?= csrf_field() ?>
                                            <select name="rating" class="form-control">
                                                <option value="5">5 estrellas</option>
                                                <option value="4">4 estrellas</option>
                                                <option value="3">3 estrellas</option>
                                            </select>
                                            <input type="text" name="comment" class="form-control" placeholder="Calificar pasajero">
                                            <button type="submit" class="btn btn-secondary btn-sm btn-auto">Enviar</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="av-panel">
    <h2 class="av-panel__title">
        <span class="material-symbols-rounded sm" aria-hidden="true">directions_car</span>
        <span>Mis Rutas Publicadas</span>
    </h2>
    <?php if (empty($driverTrips)): ?>
        <p>No has publicado rutas todavía.</p>
    <?php else: ?>
        <div class="av-table-wrap">
            <table class="av-table">
                <thead>
                    <tr>
                        <th>Ruta</th>
                        <th>Salida</th>
                        <th>Cupos</th>
                        <th>Estado</th>
                        <th>Cierre</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($driverTrips as $dt): ?>
                        <tr>
                            <td><?= e($dt['origin_city'] . ' → ' . $dt['destination_city']) ?></td>
                            <td><?= e(date('d/m/Y h:i A', strtotime((string)$dt['departure_datetime']))) ?></td>
                            <td><?= e((string)$dt['available_seats']) ?> / <?= e((string)$dt['total_seats']) ?></td>
                            <td><span class="av-badge"><?= e(carpool_status_label((string)$dt['status'])) ?></span></td>
                            <td>
                                <?php if (in_array($dt['status'], ['open', 'full', 'in_progress'], true)): ?>
                                    <form method="post" action="<?= e(url('viaje/' . (int)$dt['id'] . '/completar')) ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-primary btn-sm btn-auto">Finalizar Viaje y Liberar Pago</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
