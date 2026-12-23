<?php
declare(strict_types=1);
/** @var string $content */
/** @var string|null $title */

$user = auth_user();
$isAuth = is_authenticated();
$isAdmin = $isAuth && (($user['rol'] ?? '') === 'admin');
$docTitle = !empty($title) ? $title : 'HappiCasaRD · CuidadoresRD';
$currentRoute = $_GET['url'] ?? '';
$isLegacyRoute = str_starts_with($currentRoute, 'homenajes-de-vida');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="<?= $isLegacyRoute ? '#5B21B6' : '#0F4C81' ?>">
    <meta name="description" content="HappiCasaRD · CuidadoresRD — Cuidado humano, enfermería a domicilio y acompañamiento familiar verificado en República Dominicana">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($docTitle) ?></title>

    <link rel="icon" type="image/png" href="<?= e(asset('icons/icon-192.png')) ?>">
    <link rel="manifest" href="<?= e(asset('manifest.json')) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset('icons/apple-touch-icon.png')) ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="CuidadoresRD">
    <meta name="application-name" content="CuidadoresRD">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Roboto:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,500,0..1,0">

    <?php
        $cssFiles = [
            'assets/css/tokens.css',
            'assets/css/reset.css',
            'assets/css/layout.css',
            'assets/css/components.css',
            'assets/css/pages/catalog.css',
            'assets/css/pages/care.css',
            'assets/css/pages/admin.css',
            'assets/css/pages/auth.css',
            'assets/css/compat-m3.css',
        ];
        foreach ($cssFiles as $cssRel):
            $cssFull = PUBLIC_PATH . '/' . $cssRel;
            $cssVer = file_exists($cssFull) ? filemtime($cssFull) : time();
    ?>
    <link rel="stylesheet" href="<?= e(asset($cssRel)) ?>?v=<?= $cssVer ?>">
    <?php endforeach; ?>
</head>
<body class="<?= $isLegacyRoute ? 'care-theme-legacy' : '' ?>" data-base-url="<?= e(rtrim(url(''), '/')) ?>" data-sw-url="<?= e(asset('service-worker.js')) ?>">

    <header class="app-header">
        <div class="header-container">
            <a href="<?= e(url('catalogo')) ?>" class="brand">
                <div class="brand-icon-box">
                    <img src="<?= e(asset('assets/img/logo-happicasard.png')) ?>" alt="CuidadoresRD · HappiCasaRD" class="brand-logo-img">
                </div>
                <div class="brand-text-wrap">
                    <span class="brand-title">Cuidadores</span>
                    <span class="brand-badge">RD</span>
                </div>
            </a>

            <nav class="desktop-nav" aria-label="Navegación principal">
                <a href="<?= e(url('catalogo')) ?>" class="desktop-nav-link <?= ($currentRoute === 'catalogo' || $currentRoute === '') ? 'active' : '' ?>">
                    <span class="material-symbols-rounded sm" aria-hidden="true">home_health</span>
                    <span>Niveles</span>
                </a>
                <a href="<?= e(url('proveedores')) ?>" class="desktop-nav-link <?= (str_starts_with($currentRoute, 'proveedor')) ? 'active' : '' ?>">
                    <span class="material-symbols-rounded sm" aria-hidden="true">groups</span>
                    <span>Cuidadores</span>
                </a>
                <a href="<?= e(url('solicitar')) ?>" class="desktop-nav-link <?= ($currentRoute === 'solicitar') ? 'active' : '' ?>">
                    <span class="material-symbols-rounded sm" aria-hidden="true">calendar_month</span>
                    <span>Solicitar</span>
                </a>
                <div class="ap-menu-wrap">
                    <button type="button"
                            class="desktop-nav-link desktop-nav-menu-btn <?= str_starts_with($currentRoute, 'homenajes-de-vida') ? 'active' : '' ?>"
                            data-menu-toggle="desktopLegacyMenu"
                            aria-expanded="false"
                            aria-controls="desktopLegacyMenu">
                        <span class="material-symbols-rounded sm" aria-hidden="true">candle</span>
                        <span>Homenajes</span>
                        <span class="material-symbols-rounded sm" aria-hidden="true">expand_more</span>
                    </button>

                    <div id="desktopLegacyMenu" class="ap-menu-dropdown d-none" role="menu">
                        <a href="<?= e(url('homenajes-de-vida')) ?>" class="ap-menu-item" role="menuitem">
                            <span class="material-symbols-rounded sm" aria-hidden="true">candle</span>
                            <span>Directorio de Especialistas</span>
                        </a>
                        <a href="<?= e(url('homenajes-de-vida/disenar')) ?>" class="ap-menu-item" role="menuitem">
                            <span class="material-symbols-rounded sm" aria-hidden="true">palette</span>
                            <span>Diseña la Despedida</span>
                        </a>
                        <a href="<?= e(url('homenajes-de-vida/conmemoraciones')) ?>" class="ap-menu-item" role="menuitem">
                            <span class="material-symbols-rounded sm" aria-hidden="true">event_repeat</span>
                            <span>Conmemoraciones</span>
                        </a>
                    </div>
                </div>
                <a href="<?= e(url('registro-profesional')) ?>" class="desktop-nav-link-cta">
                    <span class="material-symbols-rounded sm" aria-hidden="true">verified_user</span>
                    <span>Ser Cuidador</span>
                </a>
            </nav>

            <div class="header-actions">
                <?php if ($isAuth): ?>
                    <div class="ap-menu-wrap">
                        <button type="button"
                                class="header-user-link desktop-nav-link"
                                data-menu-toggle="desktopAccountMenu"
                                aria-expanded="false"
                                aria-controls="desktopAccountMenu">
                            <span class="avatar avatar-sm avatar-initials">
                                <?= e(strtoupper(substr((string)($user['nombre'] ?? 'U'), 0, 1))) ?>
                            </span>
                            <span class="desktop-only">
                                <?= e(explode(' ', (string)($user['nombre'] ?? 'Cuenta'))[0]) ?>
                            </span>
                            <span class="material-symbols-rounded sm" aria-hidden="true">expand_more</span>
                        </button>

                        <div id="desktopAccountMenu" class="ap-menu-dropdown ap-menu-dropdown--right d-none" role="menu">
                            <a href="<?= e(url('mi-perfil')) ?>" class="ap-menu-item" role="menuitem">
                                <span class="material-symbols-rounded sm" aria-hidden="true">person</span>
                                <span>Mi Perfil e Historial</span>
                            </a>
                            <a href="<?= e(url('panel-proveedor')) ?>" class="ap-menu-item" role="menuitem">
                                <span class="material-symbols-rounded sm" aria-hidden="true">assignment_ind</span>
                                <span>Panel Profesional</span>
                            </a>
                            <a href="<?= e(url('registro-profesional')) ?>" class="ap-menu-item" role="menuitem">
                                <span class="material-symbols-rounded sm" aria-hidden="true">badge</span>
                                <span>Registro Profesional</span>
                            </a>
                            <a href="<?= e(url('homenajes-de-vida')) ?>" class="ap-menu-item" role="menuitem">
                                <span class="material-symbols-rounded sm" aria-hidden="true">candle</span>
                                <span>Legado y Homenaje</span>
                            </a>
                            <?php if ($isAdmin): ?>
                                <div class="ap-menu-divider"></div>
                                <a href="<?= e(url('admin')) ?>" class="ap-menu-item" role="menuitem">
                                    <span class="material-symbols-rounded sm" aria-hidden="true">admin_panel_settings</span>
                                    <span>Panel Admin</span>
                                </a>
                            <?php endif; ?>
                            <div class="ap-menu-divider"></div>
                            <a href="<?= e(url('logout')) ?>" class="ap-menu-item" role="menuitem">
                                <span class="material-symbols-rounded sm" aria-hidden="true">logout</span>
                                <span>Cerrar sesión</span>
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= e(url('login')) ?>" class="btn btn-primary btn-auto btn-sm">
                        <span class="material-symbols-rounded sm" aria-hidden="true">login</span>
                        <span>Ingresar</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="app-container">
        <?php foreach (['success', 'error', 'info'] as $ft): ?>
            <?php if (has_flash($ft)): ?>
                <div class="alert alert-<?= e($ft) ?>" role="status">
                    <div><?= e(flash($ft)) ?></div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <?= $content ?>
    </main>

    <footer class="app-footer" aria-label="Pie de página">
        <div class="app-footer__inner">
            <span class="app-footer__brand">
                <img src="<?= e(asset('assets/img/logo-happicasard.png')) ?>" alt="HappiCasaRD" class="app-footer__logo">
                <span><strong>CuidadoresRD</strong> · Ecosistema HappiCasaRD</span>
            </span>
            <button type="button" id="btnInstallPwa" class="app-install-btn">
                <span class="material-symbols-rounded sm" aria-hidden="true">install_mobile</span>
                <span class="app-install-btn__label">Instalar App</span>
            </button>
        </div>
        <p id="pwaInstallHint" class="app-install-hint d-none" role="status"></p>
    </footer>

    <nav class="bottom-nav" aria-label="Navegación móvil">
        <a href="<?= e(url('catalogo')) ?>" class="nav-item <?= ($currentRoute === 'catalogo' || $currentRoute === '') ? 'active' : '' ?>">
            <div class="nav-indicator">
                <span class="material-symbols-rounded" aria-hidden="true">home_health</span>
            </div>
            <span class="nav-label">Niveles</span>
        </a>

        <a href="<?= e(url('proveedores')) ?>" class="nav-item <?= (str_starts_with($currentRoute, 'proveedor')) ? 'active' : '' ?>">
            <div class="nav-indicator">
                <span class="material-symbols-rounded" aria-hidden="true">groups</span>
            </div>
            <span class="nav-label">Cuidadores</span>
        </a>

        <a href="<?= e(url('solicitar')) ?>" class="nav-item nav-item-highlight <?= ($currentRoute === 'solicitar') ? 'active' : '' ?>">
            <div class="nav-indicator">
                <span class="material-symbols-rounded" aria-hidden="true">calendar_month</span>
            </div>
            <span class="nav-label">Solicitar</span>
        </a>

        <button type="button" class="nav-item" data-sheet-open="1" aria-label="Abrir menú completo">
            <div class="nav-indicator">
                <span class="material-symbols-rounded" aria-hidden="true">menu</span>
            </div>
            <span class="nav-label">Menú</span>
        </button>
    </nav>

    <div id="mobileNavSheet" class="ap-sheet-backdrop d-none" role="dialog" aria-modal="true" aria-labelledby="mobileSheetTitle">
        <div class="ap-bottom-sheet">
            <div class="ap-sheet-handle"></div>
            <div class="ap-sheet-header">
                <span id="mobileSheetTitle" class="ap-sheet-title">HappiCasaRD · CuidadoresRD</span>
                <button type="button" class="ap-sheet-close" data-sheet-close="1" aria-label="Cerrar menú">
                    <span class="material-symbols-rounded sm" aria-hidden="true">close</span>
                </button>
            </div>

            <div class="ap-sheet-group-label">Servicios y Acompañamiento</div>
            <a href="<?= e(url('registro-profesional')) ?>" class="ap-menu-item">
                <span class="material-symbols-rounded sm" aria-hidden="true">verified_user</span>
                <span>Únete al equipo (Proveedores)</span>
            </a>
            <a href="<?= e(url('homenajes-de-vida')) ?>" class="ap-menu-item">
                <span class="material-symbols-rounded sm" aria-hidden="true">candle</span>
                <span>Homenajes · Especialistas (Nivel 5)</span>
            </a>
            <a href="<?= e(url('homenajes-de-vida/disenar')) ?>" class="ap-menu-item">
                <span class="material-symbols-rounded sm" aria-hidden="true">palette</span>
                <span>Diseña la Despedida</span>
            </a>
            <a href="<?= e(url('homenajes-de-vida/conmemoraciones')) ?>" class="ap-menu-item">
                <span class="material-symbols-rounded sm" aria-hidden="true">event_repeat</span>
                <span>Conmemoraciones</span>
            </a>

            <div class="ap-sheet-group-label">Cuenta</div>
            <?php if ($isAuth): ?>
                <?php if ($isAdmin): ?>
                    <a href="<?= e(url('admin')) ?>" class="ap-menu-item">
                        <span class="material-symbols-rounded sm" aria-hidden="true">admin_panel_settings</span>
                        <span>Panel Admin</span>
                    </a>
                <?php endif; ?>
                <a href="<?= e(url('logout')) ?>" class="ap-menu-item">
                    <span class="material-symbols-rounded sm" aria-hidden="true">logout</span>
                    <span>Cerrar sesión</span>
                </a>
            <?php else: ?>
                <a href="<?= e(url('login')) ?>" class="ap-menu-item">
                    <span class="material-symbols-rounded sm" aria-hidden="true">login</span>
                    <span>Ingresar con WhatsApp</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php
        $appJsPath = PUBLIC_PATH . '/assets/js/app.js';
        $appJsVer = file_exists($appJsPath) ? filemtime($appJsPath) : time();
    ?>
    <script type="module" src="<?= e(asset('assets/js/app.js')) ?>?v=<?= $appJsVer ?>"></script>
</body>
</html>
