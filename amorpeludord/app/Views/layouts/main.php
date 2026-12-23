<?php
declare(strict_types=1);
/** @var string $content */
/** @var string|null $title */
/** @var string|null $pageTitle */

$user = auth_user();
$isAuth = is_authenticated();
$isAdmin = $isAuth && (($user['rol'] ?? '') === 'admin');
$docTitle = !empty($title) ? $title : (!empty($pageTitle) ? $pageTitle . ' · AmorPeludo' : 'AmorPeludo · Cuidado animal en República Dominicana');
$currentRoute = $_GET['url'] ?? '';
$isComunidadActive = str_starts_with($currentRoute, 'organizacion') || $currentRoute === 'brigada-vial' || $currentRoute === 'alertas' || str_starts_with($currentRoute, 'cuidado');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#1B4332">
    <meta name="description" content="AmorPeludo - Plataforma de cuidado animal y servicios veterinarios verificados en República Dominicana">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($docTitle) ?></title>

    <!-- PWA Web App Manifest & Configuración Móvil -->
    <link rel="icon" type="image/png" href="<?= e(asset('icons/icon-192.png')) ?>">
    <link rel="manifest" href="<?= e(asset('manifest.json')) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset('icons/apple-touch-icon.png')) ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="AmorPeludo">
    <meta name="application-name" content="AmorPeludo">

    <!-- Tipografías Google: Plus Jakarta Sans + DM Sans + Roboto (M3) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Roboto:wght@400;500;700&display=swap">

    <!-- Material Symbols Rounded -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,500,0..1,0">

    <!-- Arquitectura CSS Modular AmorPeludo (100% Autónoma con Cache-Busting por archivo) -->
    <?php
        $cssFiles = [
            'assets/css/tokens.css',
            'assets/css/reset.css',
            'assets/css/layout.css',
            'assets/css/components.css',
            'assets/css/design-system.css',
            'assets/css/pages/catalog.css',
            'assets/css/pages/providers.css',
            'assets/css/pages/adoptions.css',
            'assets/css/pages/community.css',
            'assets/css/pages/donations.css',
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
<body data-base-url="<?= e(rtrim(url(''), '/')) ?>" data-sw-url="<?= e(asset('service-worker.js')) ?>">

    <!-- Top App Bar M3 -->
    <header class="app-header">
        <div class="header-container">
            <a href="<?= e(url('catalogo')) ?>" class="brand">
                <div class="brand-icon-box">
                    <img src="<?= e(asset('assets/img/logo-happicasard.png')) ?>" alt="AmorPeludoRD · HappiCasaRD" class="brand-logo-img">
                </div>
                <div class="brand-text-wrap">
                    <span class="brand-title">AmorPeludo</span>
                    <span class="brand-badge">RD</span>
                </div>
            </a>

            <!-- Navegación de Escritorio M3 (3 destinos + Menú Comunidad + CTA) -->
            <nav class="desktop-nav" aria-label="Navegación principal">
                <a href="<?= e(url('catalogo')) ?>" class="desktop-nav-link <?= ($currentRoute === 'catalogo' || $currentRoute === '' || $currentRoute === 'proveedores') ? 'active' : '' ?>">
                    <span class="material-symbols-rounded sm" aria-hidden="true">storefront</span>
                    <span>Servicios</span>
                </a>
                <a href="<?= e(url('adopciones')) ?>" class="desktop-nav-link <?= (str_starts_with($currentRoute, 'adopcion')) ? 'active' : '' ?>">
                    <span class="material-symbols-rounded sm" aria-hidden="true">favorite</span>
                    <span>Adopciones</span>
                </a>
                <a href="<?= e(url('donaciones-centros')) ?>" class="desktop-nav-link <?= ($currentRoute === 'donaciones-centros') ? 'active' : '' ?>">
                    <span class="material-symbols-rounded sm" aria-hidden="true">volunteer_activism</span>
                    <span>Centros Vet</span>
                </a>

                <div class="ap-menu-wrap">
                    <button type="button"
                            class="desktop-nav-link <?= $isComunidadActive ? 'active' : '' ?>"
                            data-menu-toggle="desktopComunidadMenu"
                            aria-expanded="false"
                            aria-controls="desktopComunidadMenu">
                        <span class="material-symbols-rounded sm" aria-hidden="true">groups</span>
                        <span>Comunidad</span>
                        <span class="material-symbols-rounded sm" aria-hidden="true">expand_more</span>
                    </button>
                    <div id="desktopComunidadMenu" class="ap-menu-dropdown d-none" role="menu">
                        <a href="<?= e(url('organizaciones')) ?>" class="ap-menu-item <?= (str_starts_with($currentRoute, 'organizacion')) ? 'active' : '' ?>" role="menuitem">
                            <span class="material-symbols-rounded sm" aria-hidden="true">groups</span>
                            <span>Organizaciones y Refugios</span>
                        </a>
                        <a href="<?= e(url('brigada-vial')) ?>" class="ap-menu-item <?= ($currentRoute === 'brigada-vial') ? 'active' : '' ?>" role="menuitem">
                            <span class="material-symbols-rounded sm" aria-hidden="true">local_hospital</span>
                            <span>Brigada Vial</span>
                        </a>
                        <a href="<?= e(url('alertas')) ?>" class="ap-menu-item <?= ($currentRoute === 'alertas') ? 'active' : '' ?>" role="menuitem">
                            <span class="material-symbols-rounded sm" aria-hidden="true">campaign</span>
                            <span>Alertas de Rescate</span>
                        </a>
                        <a href="<?= e(url('cuidados')) ?>" class="ap-menu-item <?= (str_starts_with($currentRoute, 'cuidado')) ? 'active' : '' ?>" role="menuitem">
                            <span class="material-symbols-rounded sm" aria-hidden="true">menu_book</span>
                            <span>Guías de Cuidados</span>
                        </a>
                    </div>
                </div>

                <a href="<?= e(url('soy-proveedor')) ?>" class="desktop-nav-link-cta">
                    <span class="material-symbols-rounded sm" aria-hidden="true">verified_user</span>
                    <span>Ser Proveedor</span>
                </a>
            </nav>

            <!-- Bloque de Cuenta M3 -->
            <div class="header-actions">
                <?php if ($isAuth): ?>
                    <div class="ap-menu-wrap">
                        <button type="button"
                                class="header-user-link desktop-nav-link"
                                data-menu-toggle="desktopAccountMenu"
                                aria-expanded="false"
                                aria-controls="desktopAccountMenu">
                            <?php if (!empty($user['avatar'])): ?>
                                <img src="<?= e(avatar_url($user['avatar'])) ?>" alt="Avatar" class="avatar avatar-sm" data-fallback="avatar">
                            <?php else: ?>
                                <span class="avatar avatar-sm avatar-initials">
                                    <?= e(strtoupper(substr((string)($user['nombre'] ?? 'U'), 0, 1))) ?>
                                </span>
                            <?php endif; ?>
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
                            <a href="<?= e(url('soy-proveedor')) ?>" class="ap-menu-item" role="menuitem">
                                <span class="material-symbols-rounded sm" aria-hidden="true">verified_user</span>
                                <span>Registro de Proveedor</span>
                            </a>
                            <a href="<?= e(url('adopciones/mis-solicitudes')) ?>" class="ap-menu-item" role="menuitem">
                                <span class="material-symbols-rounded sm" aria-hidden="true">assignment</span>
                                <span>Mis Solicitudes de Adopción</span>
                            </a>
                            <?php if ($isAdmin): ?>
                                <div class="ap-menu-divider"></div>
                                <a href="<?= e(url('admin/verificaciones')) ?>" class="ap-menu-item" role="menuitem">
                                    <span class="material-symbols-rounded sm" aria-hidden="true">admin_panel_settings</span>
                                    <span>Panel Admin (Verificaciones)</span>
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

    <!-- Contenido y Alertas Flash -->
    <main class="app-container">
        <?php if (has_flash('success')): ?>
            <div class="alert alert-success" role="status">
                <span class="material-symbols-rounded filled icon-success" aria-hidden="true">check_circle</span>
                <div><?= e(flash('success')) ?></div>
            </div>
        <?php endif; ?>

        <?php if (has_flash('error')): ?>
            <div class="alert alert-error" role="alert">
                <span class="material-symbols-rounded filled icon-error" aria-hidden="true">warning</span>
                <div><?= e(flash('error')) ?></div>
            </div>
        <?php endif; ?>

        <?php if (has_flash('info')): ?>
            <div class="alert alert-info" role="status">
                <span class="material-symbols-rounded filled icon-info" aria-hidden="true">info</span>
                <div><?= e(flash('info')) ?></div>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="app-footer" aria-label="Pie de página">
        <div class="app-footer__inner">
            <span class="app-footer__brand">
                <img src="<?= e(asset('assets/img/logo-happicasard.png')) ?>" alt="HappiCasaRD" class="app-footer__logo">
                <span><strong>AmorPeludoRD</strong> · Ecosistema HappiCasaRD</span>
            </span>
            <button type="button" id="btnInstallPwa" class="app-install-btn">
                <span class="material-symbols-rounded sm" aria-hidden="true">install_mobile</span>
                <span class="app-install-btn__label">Instalar App</span>
            </button>
        </div>
        <p id="pwaInstallHint" class="app-install-hint d-none" role="status"></p>
    </footer>

    <!-- Barra de Navegación Inferior Fija M3 (4 destinos clave) -->
    <nav class="bottom-nav" aria-label="Navegación móvil">
        <a href="<?= e(url('catalogo')) ?>" class="nav-item <?= ($currentRoute === 'catalogo' || $currentRoute === '' || $currentRoute === 'proveedores') ? 'active' : '' ?>">
            <div class="nav-indicator">
                <span class="material-symbols-rounded" aria-hidden="true">storefront</span>
            </div>
            <span class="nav-label">Servicios</span>
        </a>

        <a href="<?= e(url('adopciones')) ?>" class="nav-item <?= (str_starts_with($currentRoute, 'adopcion')) ? 'active' : '' ?>">
            <div class="nav-indicator">
                <span class="material-symbols-rounded" aria-hidden="true">favorite</span>
            </div>
            <span class="nav-label">Adopciones</span>
        </a>

        <a href="<?= e(url('brigada-vial')) ?>" class="nav-item nav-item-highlight <?= ($currentRoute === 'brigada-vial') ? 'active' : '' ?>">
            <div class="nav-indicator">
                <span class="material-symbols-rounded" aria-hidden="true">local_hospital</span>
            </div>
            <span class="nav-label">Brigada</span>
        </a>

        <button type="button" class="nav-item" data-sheet-open="1" aria-label="Abrir menú completo">
            <div class="nav-indicator">
                <span class="material-symbols-rounded" aria-hidden="true">menu</span>
            </div>
            <span class="nav-label">Menú</span>
        </button>
    </nav>

    <!-- M3 Modal Bottom Sheet (Menú completo móvil) -->
    <div id="mobileNavSheet" class="ap-sheet-backdrop d-none" role="dialog" aria-modal="true" aria-labelledby="mobileSheetTitle">
        <div class="ap-bottom-sheet">
            <div class="ap-sheet-handle"></div>
            <div class="ap-sheet-header">
                <span id="mobileSheetTitle" class="ap-sheet-title">AmorPeludo RD</span>
                <button type="button" class="ap-sheet-close" data-sheet-close="1" aria-label="Cerrar menú">
                    <span class="material-symbols-rounded sm" aria-hidden="true">close</span>
                </button>
            </div>

            <div class="ap-sheet-group-label">Comunidad y Rescate</div>
            <a href="<?= e(url('organizaciones')) ?>" class="ap-menu-item">
                <span class="material-symbols-rounded sm" aria-hidden="true">groups</span>
                <span>Organizaciones y Refugios</span>
            </a>
            <a href="<?= e(url('brigada-vial')) ?>" class="ap-menu-item">
                <span class="material-symbols-rounded sm" aria-hidden="true">local_hospital</span>
                <span>Brigada de Levantamiento Vial</span>
            </a>
            <a href="<?= e(url('alertas')) ?>" class="ap-menu-item">
                <span class="material-symbols-rounded sm" aria-hidden="true">campaign</span>
                <span>Alertas de Rescate</span>
            </a>
            <a href="<?= e(url('cuidados')) ?>" class="ap-menu-item">
                <span class="material-symbols-rounded sm" aria-hidden="true">menu_book</span>
                <span>Guías de Cuidados</span>
            </a>
            <a href="<?= e(url('donaciones-centros')) ?>" class="ap-menu-item">
                <span class="material-symbols-rounded sm" aria-hidden="true">volunteer_activism</span>
                <span>Centros Veterinarios (Donar)</span>
            </a>

            <div class="ap-sheet-group-label">Cuenta y Servicios</div>
            <a href="<?= e(url('soy-proveedor')) ?>" class="ap-menu-item">
                <span class="material-symbols-rounded sm" aria-hidden="true">verified_user</span>
                <span>Ser Proveedor / Mi Perfil</span>
            </a>
            <?php if ($isAuth): ?>
                <a href="<?= e(url('adopciones/mis-solicitudes')) ?>" class="ap-menu-item">
                    <span class="material-symbols-rounded sm" aria-hidden="true">assignment</span>
                    <span>Mis Solicitudes de Adopción</span>
                </a>
                <?php if ($isAdmin): ?>
                    <a href="<?= e(url('admin/verificaciones')) ?>" class="ap-menu-item">
                        <span class="material-symbols-rounded sm" aria-hidden="true">admin_panel_settings</span>
                        <span>Panel Admin (Verificaciones)</span>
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

    <!-- Entry Point JavaScript Modular (Cero Inline Scripts) -->
    <?php
        $appJsPath = PUBLIC_PATH . '/assets/js/app.js';
        $appJsVer = file_exists($appJsPath) ? filemtime($appJsPath) : time();
    ?>
    <script type="module" src="<?= e(asset('assets/js/app.js')) ?>?v=<?= $appJsVer ?>"></script>

</body>
</html>
