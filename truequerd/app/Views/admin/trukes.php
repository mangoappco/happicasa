<?php require __DIR__ . '/_nav.php'; ?>

<!-- Métricas Globales de Coins (M5) -->
<div class="admin-metrics-grid mb-24">
    <div class="card card-padded metric-card-bordered">
        <div class="metric-card-header">
            <span class="metric-card-label">Circulante Disponible</span>
            <span class="material-symbols-rounded filled icon-primary">toll</span>
        </div>
        <div class="metric-card-number">
            <?= number_format((float)($stats['circulante_disponible'] ?? 0), 2) ?> Coins
        </div>
    </div>

    <div class="card card-padded metric-card-bordered metric-card-gold">
        <div class="metric-card-header">
            <span class="metric-card-label">En Garantía (Escrow)</span>
            <span class="material-symbols-rounded icon-gold">lock</span>
        </div>
        <div class="metric-card-number">
            <?= number_format((float)($stats['en_escrow'] ?? 0), 2) ?> Coins
        </div>
    </div>

    <div class="card card-padded metric-card-bordered">
        <div class="metric-card-header">
            <span class="metric-card-label">Volumen Triangular</span>
            <span class="material-symbols-rounded icon-primary">swap_horiz</span>
        </div>
        <div class="metric-card-number">
            <?= number_format((float)($stats['volumen_transado'] ?? 0), 2) ?> Coins
        </div>
    </div>

    <div class="card card-padded metric-card-bordered metric-card-accent">
        <div class="metric-card-header">
            <span class="metric-card-label">Comisiones (5%)</span>
            <span class="material-symbols-rounded icon-accent">account_balance</span>
        </div>
        <div class="metric-card-number accent">
            <?= number_format((float)($stats['total_comisiones'] ?? 0), 2) ?> Coins
        </div>
    </div>
</div>

<!-- Ajuste Administrativo de Coins -->
<div class="card card-padded mb-24">
    <h2 class="card-title mb-12">
        <span class="material-symbols-rounded icon-primary">tune</span>
        <span>Emisión / Ajuste Administrativo de Coins</span>
    </h2>

    <form action="<?= url('admin/trukes/ajustar') ?>"
          method="POST"
          data-confirm="¿Confirmas registrar este ajuste administrativo de Coins en el Libro Mayor?">
        <?= csrf_field() ?>

        <div class="form-grid-2">
            <div class="form-group">
                <label for="usuario_id" class="form-label">Miembro / Comercio</label>
                <select name="usuario_id" id="usuario_id" class="form-control" required>
                    <option value="">Selecciona un usuario...</option>
                    <?php foreach ($users as $u): ?>
                        <option value="<?= (int)$u['id'] ?>">
                            <?= e($u['nombre']) ?> (<?= e($u['telefono']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="monto" class="form-label">Monto en Coins (positivo abona, negativo deduce)</label>
                <input type="number" step="0.50" name="monto" id="monto" class="form-control" required placeholder="Ej: 100 o -25">
            </div>
        </div>

        <div class="form-group">
            <label for="motivo" class="form-label">Motivo / Referencia de Auditoría</label>
            <input type="text" name="motivo" id="motivo" class="form-control" required placeholder="Ej: Bono por campaña comunitaria RD">
        </div>

        <button type="submit" class="btn btn-primary btn-auto">
            <span class="material-symbols-rounded sm">check_circle</span>
            <span>Registrar Ajuste en Ledger</span>
        </button>
    </form>
</div>

<!-- Auditoría del Libro Mayor Global -->
<div class="card card-padded">
    <h2 class="card-title mb-14">
        <span class="material-symbols-rounded icon-primary">receipt_long</span>
        <span>Auditoría Global del Libro Mayor (Últimos <?= count($ledger) ?> asientos)</span>
    </h2>

    <?php if (empty($ledger)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">
                <span class="material-symbols-rounded lg">receipt_long</span>
            </div>
            <h3 class="empty-state-title">No hay transacciones registradas</h3>
            <p class="empty-state-desc">El historial inmutable de Coins aparecerá aquí.</p>
        </div>
    <?php else: ?>
        <div class="ledger-list">
            <?php foreach ($ledger as $tx): ?>
                <div class="ledger-row">
                    <div class="flex-1 min-w-0">
                        <div class="flex-center gap-sm justify-start flex-wrap">
                            <span class="badge badge-muted">
                                <?= e(str_replace('_', ' ', ucfirst($tx['tipo_movimiento']))) ?>
                            </span>
                            <strong class="product-title mb-0"><?= e($tx['descripcion']) ?></strong>
                        </div>
                        <div class="profile-location-text mt-4">
                            <span><?= e($tx['origen_nombre'] ?? 'Sistema') ?> &rarr; <?= e($tx['destino_nombre'] ?? 'Sistema') ?></span> &bull;
                            <span><?= date('d/m/Y h:i A', strtotime($tx['creado_en'])) ?></span> &bull;
                            <span class="ledger-hash"><?= e(substr($tx['transaccion_hash'], 0, 14)) ?>...</span>
                        </div>
                    </div>

                    <div class="text-right">
                        <div class="ledger-amount-in">
                            <?= number_format((float)$tx['monto'], 2) ?> Coins
                        </div>
                        <?php if ((float)$tx['comision_plataforma_5pct'] > 0): ?>
                            <div class="form-text mb-0">
                                Fee 5%: <?= number_format((float)$tx['comision_plataforma_5pct'], 2) ?> Coins
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
