<?php
declare(strict_types=1);
/** @var array $sol */
/** @var array $messages */
/** @var int $userId */
?>
<div class="ap-form-container">
    <section class="care-surface">
        <h1>Chat Seguro de Reserva #<?= (int)$sol['id'] ?></h1>
        <p>
            Servicio: <strong><?= e($sol['package_nombre']) ?></strong> ·
            Cliente: <strong><?= e($sol['nombre_solicitante']) ?></strong> ·
            Profesional: <strong><?= e($sol['proveedor_nombre'] ?? 'Por asignar') ?></strong> ·
            Estado de pago: <strong><?= e(ucfirst((string)$sol['estado_pago'])) ?></strong>
        </p>

        <div class="care-chat-thread">
            <?php if (empty($messages)): ?>
                <p>No hay mensajes todavía. Escribe para coordinar la atención.</p>
            <?php else: ?>
                <?php foreach ($messages as $m): ?>
                    <?php $mine = (int)$m['sender_id'] === $userId; ?>
                    <div class="care-chat-msg <?= $mine ? 'care-chat-msg--mine' : '' ?>">
                        <div class="care-chat-msg__meta"><?= e($m['sender_name']) ?> · <?= e(date('d/m h:i A', strtotime((string)$m['creado_en']))) ?></div>
                        <div><?= e($m['mensaje']) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <form action="<?= e(url('solicitud/' . (int)$sol['id'] . '/chat')) ?>" method="POST" class="care-form-grid">
            <?= csrf_field() ?>
            <input type="text" name="mensaje" class="form-control" placeholder="Escribe tu mensaje..." required>
            <button type="submit" class="btn btn-primary btn-auto">
                <span class="material-symbols-rounded sm" aria-hidden="true">send</span>
                <span>Enviar mensaje</span>
            </button>
        </form>
    </section>
</div>
