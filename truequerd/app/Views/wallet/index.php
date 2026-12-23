<div class="wallet-wrap">
    <div class="mb-16">
        <a href="<?= url('perfil') ?>" class="detail-back-link">
            <span class="material-symbols-rounded sm">arrow_back</span>
            <span>Volver a mi perfil</span>
        </a>
    </div>

    <div class="flex-between flex-wrap gap-md mb-16">
        <div>
            <h1 class="page-heading mb-4">
                <span class="material-symbols-rounded filled icon-primary">toll</span>
                <span>Wallet Comunitaria "Coins"</span>
            </h1>
            <p class="profile-location-text mb-0">
                Monedas Trueque (Coins) para intercambios sin necesidad de coincidencia directa.
            </p>
        </div>
        <span class="badge badge-green">Comisión comunitaria: 5%</span>
    </div>

    <!-- Banda de Saldos (Data-to-Ink limpio, sin card-itis) -->
    <section class="wallet-balance-band">
        <div class="wallet-stat-box">
            <span class="wallet-stat-label">Disponible</span>
            <span class="wallet-stat-value"><?= number_format((float)($wallet['saldo_trukes'] ?? 0), 2) ?> Coins</span>
        </div>

        <div class="wallet-stat-box">
            <span class="wallet-stat-label">En Garantía (Escrow)</span>
            <span class="wallet-stat-value escrow"><?= number_format((float)($wallet['saldo_bloqueado'] ?? 0), 2) ?> Coins</span>
        </div>

        <div class="wallet-stat-box">
            <span class="wallet-stat-label">Total Ingresado</span>
            <span class="wallet-stat-value neutral"><?= number_format((float)($wallet['total_ingresado_historico'] ?? 0), 2) ?> Coins</span>
        </div>

        <div class="wallet-stat-box">
            <span class="wallet-stat-label">Total Usado</span>
            <span class="wallet-stat-value neutral"><?= number_format((float)($wallet['total_gastado_historico'] ?? 0), 2) ?> Coins</span>
        </div>
    </section>

    <!-- Transferencia Directa P2P (Trueque Triangular) -->
    <section class="card card-padded mb-24">
        <h2 class="card-title mb-8">
            <span class="material-symbols-rounded icon-primary">send</span>
            <span>Enviar Coins a otro miembro</span>
        </h2>
        <p class="form-text mb-16">
            Transfiere Coins ingresando el número de WhatsApp del miembro receptor en TruequeRD.
        </p>

        <form action="<?= url('wallet/transferir') ?>"
              method="POST"
              data-confirm="¿Confirmas enviar esta transferencia de Coins? Esta operación se registra en el Libro Mayor y no es reversible.">
            <?= csrf_field() ?>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="telefono" class="form-label">WhatsApp del Destinatario</label>
                    <input type="text"
                           id="telefono"
                           name="telefono"
                           class="form-control"
                           required
                           placeholder="Ej: +18295551020 o 8295551020">
                </div>

                <div class="form-group">
                    <label for="monto" class="form-label">Monto en Coins</label>
                    <input type="number"
                           id="monto"
                           name="monto"
                           step="0.50"
                           min="1"
                           max="<?= (float)($wallet['saldo_trukes'] ?? 0) ?>"
                           class="form-control"
                           required
                           placeholder="Ej: 25">
                </div>
            </div>

            <div class="form-group">
                <label for="concepto" class="form-label">Concepto / Referencia (Opcional)</label>
                <input type="text"
                       id="concepto"
                       name="concepto"
                       class="form-control"
                       maxlength="120"
                       placeholder="Ej: Diferencia por clases de diseño o repuesto">
            </div>

            <button type="submit" class="btn btn-primary btn-auto">
                <span class="material-symbols-rounded sm">send</span>
                <span>Transferir Coins</span>
            </button>
        </form>
    </section>

    <!-- Libro Mayor Inmutable (Ledger de Doble Partida) -->
    <section class="ledger-section">
        <div class="flex-between mb-12">
            <h2 class="section-heading mb-0">
                <span class="material-symbols-rounded sm icon-primary">receipt_long</span>
                <span>Libro Mayor de Movimientos</span>
            </h2>
            <span class="badge badge-muted">Últimos <?= count($ledger) ?> asientos</span>
        </div>

        <?php if (empty($ledger)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <span class="material-symbols-rounded lg">account_balance_wallet</span>
                </div>
                <h3 class="empty-state-title">Sin movimientos registrados aún</h3>
                <p class="empty-state-desc">Tus bonos, transferencias y cierres con Coins aparecerán aquí con su hash verificable.</p>
                <a href="<?= url('catalogo') ?>" class="btn btn-primary btn-auto">Explorar Catálogo</a>
            </div>
        <?php else: ?>
            <div class="ledger-list">
                <?php $myWalletId = (int)$wallet['id']; ?>
                <?php foreach ($ledger as $tx): ?>
                    <?php
                        $isCredit = ((int)($tx['wallet_destino_id'] ?? 0) === $myWalletId);
                        $netAmount = $isCredit
                            ? ((float)$tx['monto'] - (float)$tx['comision_plataforma_5pct'])
                            : (float)$tx['monto'];
                    ?>
                    <div class="ledger-row">
                        <div class="flex-1 min-w-0">
                            <div class="flex-center gap-sm justify-start flex-wrap">
                                <span class="badge <?= $isCredit ? 'badge-green' : 'badge-terracotta' ?>">
                                    <?= e(str_replace('_', ' ', ucfirst($tx['tipo_movimiento']))) ?>
                                </span>
                                <strong class="product-title mb-0"><?= e($tx['descripcion']) ?></strong>
                            </div>
                            <div class="profile-location-text mt-4">
                                <span><?= date('d/m/Y h:i A', strtotime($tx['creado_en'])) ?></span> &bull;
                                <span class="ledger-hash" title="<?= e($tx['transaccion_hash']) ?>">
                                    Hash: <?= e(substr($tx['transaccion_hash'], 0, 14)) ?>...
                                </span>
                            </div>
                        </div>

                        <div class="text-right">
                            <div class="<?= $isCredit ? 'ledger-amount-in' : 'ledger-amount-out' ?>">
                                <?= $isCredit ? '+' : '-' ?><?= number_format($netAmount, 2) ?> Coins
                            </div>
                            <?php if ((float)$tx['comision_plataforma_5pct'] > 0 && $isCredit): ?>
                                <div class="form-text mb-0">
                                    Comisión 5%: -<?= number_format((float)$tx['comision_plataforma_5pct'], 2) ?> Coins
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
