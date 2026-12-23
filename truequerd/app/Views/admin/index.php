<?php require __DIR__ . '/_nav.php'; ?>

<!-- Panel Resumen de Métricas -->
<div class="admin-metrics-grid">

    <!-- Tarjeta KYC Pendientes -->
    <div class="card card-padded metric-card-bordered metric-card-gold">
        <div class="metric-card-header">
            <span class="metric-card-label">KYC Pendientes</span>
            <span class="material-symbols-rounded filled icon-gold">pending_actions</span>
        </div>
        <div class="metric-card-number">
            <?= (int)($stats['kyc_pendientes'] ?? 0) ?>
        </div>
        <div class="metric-card-footer">
            <?php if (($stats['kyc_pendientes'] ?? 0) > 0): ?>
                <a href="<?= url('admin/kyc') ?>" class="badge badge-gold">
                    <span>Revisar Cédulas</span>
                    <span class="material-symbols-rounded sm">arrow_forward</span>
                </a>
            <?php else: ?>
                <span class="badge badge-muted">Al día</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tarjeta Comercios B2B (M1) -->
    <div class="card card-padded metric-card-bordered">
        <div class="metric-card-header">
            <span class="metric-card-label">Comercios B2B (M1)</span>
            <span class="material-symbols-rounded icon-primary">storefront</span>
        </div>
        <div class="metric-card-number">
            <?= (int)($stats['comercios_activos'] ?? 0) ?>
        </div>
        <div class="metric-card-footer">
            <?php if (($stats['comercios_pendientes'] ?? 0) > 0): ?>
                <a href="<?= url('admin/comercios') ?>" class="badge badge-gold">
                    <span><?= (int)$stats['comercios_pendientes'] ?> por aprobar</span>
                    <span class="material-symbols-rounded sm">arrow_forward</span>
                </a>
            <?php else: ?>
                <a href="<?= url('admin/comercios?estado=aprobado') ?>" class="badge badge-green">
                    <span>Ver Directorio</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tarjeta Impulsores M2 Pendientes -->
    <div class="card card-padded metric-card-bordered metric-card-accent">
        <div class="metric-card-header">
            <span class="metric-card-label">Boosts M2 Pendientes</span>
            <span class="material-symbols-rounded filled icon-accent">bolt</span>
        </div>
        <div class="metric-card-number accent">
            <?= (int)($stats['boosts_pendientes'] ?? 0) ?>
        </div>
        <div class="metric-card-footer">
            <?php if (($stats['boosts_pendientes'] ?? 0) > 0): ?>
                <a href="<?= url('admin/destacados') ?>" class="badge badge-terracotta">
                    <span>Validar Pagos</span>
                    <span class="material-symbols-rounded sm">arrow_forward</span>
                </a>
            <?php else: ?>
                <span class="badge badge-muted">Sin pendientes</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tarjeta Usuarios Totales & Verificados -->
    <div class="card card-padded metric-card-bordered metric-card-primary">
        <div class="metric-card-header">
            <span class="metric-card-label">Comunidad RD</span>
            <span class="material-symbols-rounded icon-primary">groups</span>
        </div>
        <div class="metric-card-number">
            <?= (int)($stats['total_usuarios'] ?? 0) ?>
        </div>
        <div class="profile-location-text mt-8">
            <span class="material-symbols-rounded filled sm icon-primary">verified</span>
            <span><strong><?= (int)($stats['kyc_verificados'] ?? 0) ?></strong> Nivel 2 Cédula</span>
        </div>
    </div>

    <!-- Tarjeta Publicaciones Activas -->
    <div class="card card-padded metric-card-bordered metric-card-primary">
        <div class="metric-card-header">
            <span class="metric-card-label">Catálogo Activo</span>
            <span class="material-symbols-rounded icon-primary">inventory_2</span>
        </div>
        <div class="metric-card-number">
            <?= (int)($stats['publicaciones_activas'] ?? 0) ?>
        </div>
        <div class="profile-location-text mt-8">
            <span><?= (int)($stats['total_bienes'] ?? 0) ?> Bienes &bull; <?= (int)($stats['total_talentos'] ?? 0) ?> Talentos</span>
        </div>
    </div>

    <!-- Tarjeta Trueques y Cierres -->
    <div class="card card-padded metric-card-bordered metric-card-green">
        <div class="metric-card-header">
            <span class="metric-card-label">Trueques Completados</span>
            <span class="material-symbols-rounded filled icon-success">handshake</span>
        </div>
        <div class="metric-card-number green">
            <?= (int)($stats['trueques_completados'] ?? 0) ?>
        </div>
        <div class="profile-location-text mt-8">
            <span><?= (int)($stats['trueques_en_curso'] ?? 0) ?> En curso / negociación</span>
        </div>
    </div>

    <!-- Tarjeta Coins en Circulación -->
    <div class="card card-padded metric-card-bordered metric-card-primary">
        <div class="metric-card-header">
            <span class="metric-card-label">Coins Circulantes</span>
            <span class="material-symbols-rounded filled icon-primary">toll</span>
        </div>
        <div class="metric-card-number primary">
            <?= number_format((float)($stats['total_trukes_circulacion'] ?? 0), 0) ?> Coins
        </div>
        <div class="profile-location-text mt-8">
            <span>Respaldados por Ledger Inmutable</span>
        </div>
    </div>
</div>

<!-- Acciones Operativas Rápidas -->
<div class="card card-padded">
    <h2 class="card-title">
        <span class="material-symbols-rounded icon-primary">terminal</span>
        <span>Flujo Operativo de Supervisión</span>
    </h2>

    <p class="empty-state-desc mb-20 text-left">
        El modelo de <strong>TruequeRD</strong> opera con confianza escalonada y monetización modular activa. Como administrador puedes revisar y validar de manera ágil los siguientes nodos:
    </p>

    <div class="grid-3">
        <div class="deal-summary-card">
            <div class="product-author-name mb-8">
                <span class="material-symbols-rounded filled icon-gold">verified_user</span>
                <strong class="font-bold">1. Verificación KYC Nivel 2</strong>
            </div>
            <p class="form-text mb-12">
                Comprueba las fotos frontal y dorsal de la Cédula Dominicana de Identidad para activar la insignia de verificado.
            </p>
            <a href="<?= url('admin/kyc') ?>" class="btn btn-secondary btn-sm">
                <span>Ir a Verificación KYC</span>
            </a>
        </div>

        <div class="deal-summary-card">
            <div class="product-author-name mb-8">
                <span class="material-symbols-rounded filled icon-accent">bolt</span>
                <strong class="font-bold">2. M2: Impulsor "Disponible Hoy"</strong>
            </div>
            <p class="form-text mb-12">
                Valida las transferencias bancarias locales (Banco Popular, BHD, Banreservas) y activa el impulso en catálogo.
            </p>
            <a href="<?= url('admin/destacados') ?>" class="btn btn-secondary btn-sm">
                <span>Gestionar Impulsores</span>
            </a>
        </div>

        <div class="deal-summary-card">
            <div class="product-author-name mb-8">
                <span class="material-symbols-rounded icon-primary">ad_units</span>
                <strong class="font-bold">3. M3: Publicidad Hipersegmentada</strong>
            </div>
            <p class="form-text mb-12">
                Publica banners de negocios y comercios B2B locales orientados a provincias o categorías específicas.
            </p>
            <a href="<?= url('admin/banners') ?>" class="btn btn-secondary btn-sm">
                <span>Gestionar Banners</span>
            </a>
        </div>
    </div>
</div>
