<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#14532D">
    <meta name="description" content="TruequeRD - Ecosistema de Economía Circular, Trueque Comunitario y Talento Local en República Dominicana">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <title><?= e($title ?? 'TruequeRD - Economía Circular & Trueque Comunitario') ?></title>
    
    <!-- PWA Web App Manifest & Configuración Móvil -->
    <link rel="icon" type="image/png" href="<?= asset('icons/icon-192.png') ?>">
    <link rel="manifest" href="<?= asset('manifest.json') ?>">
    <link rel="apple-touch-icon" href="<?= asset('icons/apple-touch-icon.png') ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="TruequeRD">
    <meta name="application-name" content="TruequeRD">

    <!-- Tipografías Google: Plus Jakarta Sans (Editorial/Brand) + DM Sans (Cuerpo) + Roboto (M3) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Roboto:wght@400;500;700&display=swap">
    
    <!-- Material Symbols Rounded (Google Fonts Icon System) -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,500,0..1,0">

    <!-- Arquitectura CSS Modular TruequeRD (Constitución AGENT.md) -->
    <?php 
        $appCssPath = PUBLIC_PATH . '/assets/css/app.css';
        $appCssVer = file_exists($appCssPath) ? filemtime($appCssPath) : time();
    ?>
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>?v=<?= $appCssVer ?>">
</head>
<body data-base-url="<?= rtrim(url(''), '/') ?>" data-sw-url="<?= asset('service-worker.js') ?>">

    <!-- Header Principal -->
    <header class="app-header">
        <div class="header-container">
            <a href="<?= url('catalogo') ?>" class="brand">
                <div class="brand-icon-box">
                    <img src="<?= asset('assets/img/logo-happicasard.png') ?>" alt="TruequeRD · HappiCasaRD" class="brand-logo-img">
                </div>
                <div class="brand-text-wrap">
                    <span class="brand-title">Trueque</span>
                    <span class="brand-badge">RD</span>
                </div>
            </a>

            <!-- Navegación de Escritorio -->
            <nav class="desktop-nav">
                <?php $currentRoute = $_GET['url'] ?? ''; ?>
                <a href="<?= url('catalogo') ?>" class="desktop-nav-link <?= ($currentRoute === 'catalogo' || $currentRoute === '') ? 'active' : '' ?>">
                    <span class="material-symbols-rounded sm">explore</span>
                    <span>Catálogo</span>
                </a>
                <a href="<?= url('comercios') ?>" class="desktop-nav-link <?= (str_starts_with($currentRoute, 'comercio')) ? 'active' : '' ?>">
                    <span class="material-symbols-rounded sm">storefront</span>
                    <span>Comercios</span>
                </a>
                <a href="<?= url('mis-trueques') ?>" class="desktop-nav-link <?= (str_starts_with($currentRoute, 'trueque') || $currentRoute === 'mis-trueques') ? 'active' : '' ?>">
                    <span class="material-symbols-rounded sm">swap_horiz</span>
                    <span>Mis Trueques</span>
                </a>
                <a href="<?= url('necesidades') ?>" class="desktop-nav-link <?= ($currentRoute === 'necesidades') ? 'active' : '' ?>">
                    <span class="material-symbols-rounded sm">help</span>
                    <span>Necesidades</span>
                </a>
                <a href="<?= url('publicar') ?>" class="desktop-nav-link-cta">
                    <span class="material-symbols-rounded sm">add_circle</span>
                    <span>Ofrecer</span>
                </a>
                <a href="<?= url('publicar?intencion=necesito') ?>" class="desktop-nav-link-cta desktop-nav-link-cta--need">
                    <span class="material-symbols-rounded sm">campaign</span>
                    <span>Necesito</span>
                </a>
            </nav>

            <div class="header-actions">
                <?php if (is_authenticated()): ?>
                    <?php $u = auth_user(); ?>
                    <div class="trd-menu-wrap">
                        <button type="button"
                                class="header-user-link desktop-nav-link"
                                data-menu-toggle="desktopAccountMenu"
                                aria-expanded="false"
                                aria-controls="desktopAccountMenu">
                            <?php if (!empty($u['avatar'])): ?>
                                <img src="<?= avatar_url($u['avatar']) ?>" alt="Avatar" class="avatar avatar-sm" data-fallback="avatar">
                            <?php else: ?>
                                <span class="avatar avatar-sm avatar-initials">
                                    <?= strtoupper(substr($u['nombre'] ?? 'U', 0, 1)) ?>
                                </span>
                            <?php endif; ?>
                            <span class="desktop-only">
                                <?= e(explode(' ', $u['nombre'] ?? 'Miembro')[0]) ?>
                            </span>
                            <span class="material-symbols-rounded sm">expand_more</span>
                        </button>

                        <div id="desktopAccountMenu" class="trd-menu-dropdown trd-hidden" role="menu">
                            <a href="<?= url('perfil') ?>" class="trd-menu-item" role="menuitem">
                                <span class="material-symbols-rounded sm">person</span>
                                <span>Mi Perfil</span>
                            </a>
                            <?php if (($u['rol'] ?? '') === 'admin'): ?>
                                <div class="trd-menu-divider"></div>
                                <a href="<?= url('admin') ?>" class="trd-menu-item" role="menuitem">
                                    <span class="material-symbols-rounded filled sm">admin_panel_settings</span>
                                    <span>Panel Admin</span>
                                </a>
                            <?php endif; ?>
                            <div class="trd-menu-divider"></div>
                            <a href="<?= url('logout') ?>" class="trd-menu-item" role="menuitem">
                                <span class="material-symbols-rounded sm">logout</span>
                                <span>Cerrar sesión</span>
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= url('login') ?>" class="btn btn-primary btn-auto btn-sm">
                        <span class="material-symbols-rounded sm">login</span>
                        <span>Ingresar</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Contenido y Alertas Flash -->
    <main class="app-container">
        <?php if (has_flash('success')): ?>
            <div class="alert alert-success">
                <span class="material-symbols-rounded filled icon-success">check_circle</span>
                <div><?= e(flash('success')) ?></div>
            </div>
        <?php endif; ?>

        <?php if (has_flash('error')): ?>
            <div class="alert alert-error">
                <span class="material-symbols-rounded filled icon-error">warning</span>
                <div><?= e(flash('error')) ?></div>
            </div>
        <?php endif; ?>

        <?php if (has_flash('info')): ?>
            <div class="alert alert-info">
                <span class="material-symbols-rounded filled icon-info">info</span>
                <div><?= e(flash('info')) ?></div>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="app-footer" aria-label="Pie de página">
        <div class="app-footer__inner">
            <span class="app-footer__brand">
                <img src="<?= e(asset('assets/img/logo-happicasard.png')) ?>" alt="HappiCasaRD" class="app-footer__logo">
                <span><strong>TruequeRD</strong> · Ecosistema HappiCasaRD</span>
            </span>
            <button type="button" id="btnInstallPwa" class="app-install-btn">
                <span class="material-symbols-rounded sm" aria-hidden="true">install_mobile</span>
                <span class="app-install-btn__label">Instalar App</span>
            </button>
        </div>
        <p id="pwaInstallHint" class="app-install-hint d-none" role="status"></p>
    </footer>

    <!-- Barra de Navegación Inferior Fija (M3 Navigation Bar - PWA Nativa) -->
    <?php $currentRoute = $_GET['url'] ?? ''; ?>
    <nav class="bottom-nav">
        <a href="<?= url('catalogo') ?>" class="nav-item <?= ($currentRoute === 'catalogo' || $currentRoute === '') ? 'active' : '' ?>">
            <div class="nav-indicator">
                <span class="material-symbols-rounded">explore</span>
            </div>
            <span class="nav-label">Explorar</span>
        </a>

        <!-- Botón Central Destacado M3 FAB (Acción Principal de la Comunidad) -->
        <a href="<?= url('publicar') ?>" class="nav-item nav-item-highlight <?= (str_starts_with($currentRoute, 'publicar')) ? 'active' : '' ?>">
            <div class="nav-indicator">
                <span class="material-symbols-rounded">add_circle</span>
            </div>
            <span class="nav-label">Ofrecer</span>
        </a>

        <a href="<?= url('mis-trueques') ?>" class="nav-item <?= (str_starts_with($currentRoute, 'trueque') || $currentRoute === 'mis-trueques') ? 'active' : '' ?>">
            <div class="nav-indicator">
                <span class="material-symbols-rounded">swap_horiz</span>
            </div>
            <span class="nav-label">Trueques</span>
        </a>

        <button type="button" class="nav-item" data-sheet-open="1" aria-label="Abrir menú completo">
            <div class="nav-indicator">
                <span class="material-symbols-rounded">menu</span>
            </div>
            <span class="nav-label">Menú</span>
        </button>
    </nav>

    <!-- M3 Modal Bottom Sheet (Menú completo móvil) -->
    <div id="mobileNavSheet" class="trd-sheet-backdrop trd-hidden" role="dialog" aria-modal="true" aria-labelledby="mobileSheetTitle">
        <div class="trd-bottom-sheet">
            <div class="trd-sheet-handle"></div>
            <div class="trd-sheet-header">
                <span id="mobileSheetTitle" class="trd-sheet-title">TruequeRD</span>
                <button type="button" class="trd-sheet-close" data-sheet-close="1" aria-label="Cerrar menú">
                    <span class="material-symbols-rounded sm">close</span>
                </button>
            </div>

            <div class="trd-sheet-group-label">Trueques y Necesidades</div>
            <a href="<?= url('necesidades') ?>" class="trd-menu-item">
                <span class="material-symbols-rounded sm">help</span>
                <span>Catálogo de Necesidades</span>
            </a>
            <a href="<?= url('publicar?intencion=necesito') ?>" class="trd-menu-item">
                <span class="material-symbols-rounded sm">campaign</span>
                <span>Publicar: Necesito</span>
            </a>
            <a href="<?= url('publicar') ?>" class="trd-menu-item">
                <span class="material-symbols-rounded sm">add_circle</span>
                <span>Publicar: Ofrecer</span>
            </a>

            <div class="trd-sheet-group-label">Ecosistema</div>
            <a href="<?= url('comercios') ?>" class="trd-menu-item">
                <span class="material-symbols-rounded sm">storefront</span>
                <span>Comercios B2B</span>
            </a>
            <div class="trd-sheet-group-label">Mi Cuenta</div>
            <?php if (is_authenticated()): ?>
                <a href="<?= url('perfil') ?>" class="trd-menu-item">
                    <span class="material-symbols-rounded sm">person</span>
                    <span>Mi Perfil</span>
                </a>
                <?php if ((auth_user()['rol'] ?? '') === 'admin'): ?>
                    <a href="<?= url('admin') ?>" class="trd-menu-item">
                        <span class="material-symbols-rounded sm">admin_panel_settings</span>
                        <span>Panel Admin</span>
                    </a>
                <?php endif; ?>
                <a href="<?= url('logout') ?>" class="trd-menu-item">
                    <span class="material-symbols-rounded sm">logout</span>
                    <span>Cerrar sesión</span>
                </a>
            <?php else: ?>
                <a href="<?= url('login') ?>" class="trd-menu-item">
                    <span class="material-symbols-rounded sm">login</span>
                    <span>Ingresar con WhatsApp</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Entry Point JavaScript Modular (Cero Inline Scripts según AGENT.md) -->
    <?php 
        $appJsPath = PUBLIC_PATH . '/assets/js/app.js';
        $appJsVer = file_exists($appJsPath) ? filemtime($appJsPath) : time();
    ?>
    <script type="module" src="<?= asset('assets/js/app.js') ?>?v=<?= $appJsVer ?>"></script>

</body>
</html>
