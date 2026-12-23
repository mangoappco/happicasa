<?php
declare(strict_types=1);
/** @var array $wallet */
/** @var array $transactions */
?>
<section class="av-panel">
    <h1 class="av-panel__title">
        <span class="material-symbols-rounded sm" aria-hidden="true">account_balance_wallet</span>
        <span>Monedero del Conductor (Liquidación 95.5% y Saldo Efectivo)</span>
    </h1>

    <div class="av-kpi-grid">
        <div class="av-kpi-card">
            <div class="av-kpi-card__label">Saldo Disponible (Liberado)</div>
            <div class="av-kpi-card__value">RD$ <?= e(number_format((float)$wallet['available_balance_rd'], 2)) ?></div>
        </div>
        <div class="av-kpi-card">
            <div class="av-kpi-card__label">Pendiente por Liberar (+24h / Cierre)</div>
            <div class="av-kpi-card__value">RD$ <?= e(number_format((float)$wallet['pending_release_rd'], 2)) ?></div>
        </div>
        <div class="av-kpi-card">
            <div class="av-kpi-card__label">Crédito Prepagado (Comisión 9% Efectivo)</div>
            <div class="av-kpi-card__value">RD$ <?= e(number_format((float)$wallet['prepaid_commission_rd'], 2)) ?></div>
        </div>
    </div>

    <form method="post" action="<?= e(url('monedero/recargar')) ?>" class="av-inline-actions">
        <?= csrf_field() ?>
        <label class="form-label" for="amount_rd">Recargar saldo prepagado para aceptar efectivo (RD$):</label>
        <input type="number" id="amount_rd" name="amount_rd" class="form-control" min="50" max="25000" step="50" value="500" required>
        <button type="submit" class="btn btn-primary btn-auto">Recargar Crédito</button>
    </form>
</section>

<section class="av-panel">
    <h2 class="av-panel__title">
        <span class="material-symbols-rounded sm" aria-hidden="true">receipt_long</span>
        <span>Historial de Movimientos</span>
    </h2>
    <?php if (empty($transactions)): ?>
        <p>No hay movimientos registrados aún.</p>
    <?php else: ?>
        <div class="av-table-wrap">
            <table class="av-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th>Monto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $tx): ?>
                        <tr>
                            <td><?= e(date('d/m/Y h:i A', strtotime((string)$tx['created_at']))) ?></td>
                            <td><span class="av-badge"><?= e(carpool_status_label((string)$tx['tx_type'])) ?></span></td>
                            <td><?= e($tx['description']) ?></td>
                            <td><strong>RD$ <?= e(number_format((float)$tx['amount_rd'], 2)) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
