<?php
declare(strict_types=1);
/** @var array $booking */
/** @var array $messages */
$me = (int) (auth_user()['id'] ?? 0);
?>
<section class="av-panel">
    <h1 class="av-panel__title">
        <span class="material-symbols-rounded sm" aria-hidden="true">chat</span>
        <span>Chat Privado · <?= e($booking['origin_city'] . ' → ' . $booking['destination_city']) ?></span>
    </h1>
    <p>
        Reserva #<?= (int)$booking['id'] ?> · Conductor: <strong><?= e($booking['driver_name']) ?></strong> · Pasajero: <strong><?= e($booking['passenger_name']) ?></strong> ·
        Placa: <strong><?= e($booking['vehicle_plate']) ?></strong> · PIN: <span class="av-pin-chip"><?= e($booking['boarding_pin']) ?></span>
    </p>

    <div class="av-chat-thread">
        <?php if (empty($messages)): ?>
            <p>Aún no hay mensajes. Coordina el punto exacto de encuentro aquí.</p>
        <?php else: ?>
            <?php foreach ($messages as $m): ?>
                <?php $mine = (int)$m['sender_id'] === $me; ?>
                <div class="av-chat-msg <?= $mine ? 'av-chat-msg--mine' : '' ?>">
                    <div class="av-chat-msg__meta"><?= e($m['sender_name']) ?> · <?= e(date('d/m h:i A', strtotime((string)$m['created_at']))) ?></div>
                    <div><?= e($m['message']) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <form method="post" action="<?= e(url('viajes/chat/' . (int)$booking['id'])) ?>" class="av-inline-actions">
        <?= csrf_field() ?>
        <input type="text" name="message" class="form-control" placeholder="Escribe un mensaje privado..." required>
        <button type="submit" class="btn btn-primary btn-auto">
            <span class="material-symbols-rounded sm" aria-hidden="true">send</span>
            <span>Enviar</span>
        </button>
    </form>
</section>
