<?php
/**
 * Sub-navegación unificada del Panel de Administración de TruequeRD
 */
$currentUri = $_GET['url'] ?? 'admin';
?>
<div class="card card-padded admin-nav-card">
    <div class="admin-header-row">
        <div class="admin-header-title-box">
            <span class="material-symbols-rounded filled admin-header-icon">admin_panel_settings</span>
            <div>
                <h1 class="admin-header-title">Administración TruequeRD</h1>
                <span class="admin-header-subtitle">Gestión comunitaria, identidad KYC, ingresos y moderación</span>
            </div>
        </div>
        <a href="<?= url('catalogo') ?>" class="btn btn-secondary btn-auto btn-sm">
            <span class="material-symbols-rounded sm">arrow_back</span>
            <span>Volver a la App</span>
        </a>
    </div>

    <!-- Pestañas de Navegación -->
    <div class="admin-tabs-strip">
        <a href="<?= url('admin') ?>" 
           class="badge admin-tab-link <?= ($currentUri === 'admin') ? 'badge-green' : 'badge-muted' ?>">
            <span class="material-symbols-rounded sm">monitoring</span>
            <span>Dashboard</span>
        </a>

        <a href="<?= url('admin/kyc') ?>" 
           class="badge admin-tab-link <?= (strpos($currentUri, 'admin/kyc') === 0) ? 'badge-green' : 'badge-muted' ?>">
            <span class="material-symbols-rounded filled sm">verified</span>
            <span>Verificación KYC</span>
        </a>

        <a href="<?= url('admin/comercios') ?>" 
           class="badge admin-tab-link <?= (strpos($currentUri, 'admin/comercios') === 0) ? 'badge-green' : 'badge-muted' ?>">
            <span class="material-symbols-rounded sm">storefront</span>
            <span>Comercios M1</span>
        </a>

        <a href="<?= url('admin/destacados') ?>" 
           class="badge admin-tab-link <?= (strpos($currentUri, 'admin/destacados') === 0) ? 'badge-green' : 'badge-muted' ?>">
            <span class="material-symbols-rounded filled sm">bolt</span>
            <span>Impulsores M2</span>
        </a>

        <a href="<?= url('admin/banners') ?>" 
           class="badge admin-tab-link <?= (strpos($currentUri, 'admin/banners') === 0) ? 'badge-green' : 'badge-muted' ?>">
            <span class="material-symbols-rounded sm">ad_units</span>
            <span>Banners M3</span>
        </a>

        <a href="<?= url('admin/moderacion') ?>" 
           class="badge admin-tab-link <?= (strpos($currentUri, 'admin/moderacion') === 0) ? 'badge-green' : 'badge-muted' ?>">
            <span class="material-symbols-rounded sm">shield</span>
            <span>Moderación</span>
        </a>

        <a href="<?= url('admin/coins') ?>" 
           class="badge admin-tab-link <?= (strpos($currentUri, 'admin/trukes') === 0 || strpos($currentUri, 'admin/coins') === 0) ? 'badge-green' : 'badge-muted' ?>">
            <span class="material-symbols-rounded filled sm">toll</span>
            <span>Coins M5</span>
        </a>
    </div>
</div>
