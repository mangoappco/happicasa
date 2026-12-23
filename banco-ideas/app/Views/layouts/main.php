<?php
declare(strict_types=1);
/** @var string $content */
/** @var string|null $title */

$user = auth_user();
$isAuth = is_authenticated();
$isAdmin = $isAuth && (($user['rol'] ?? '') === 'admin');
$docTitle = !empty($title) ? $title : 'Banco de Ideas RD · HappiCasaRD';
$currentRoute = $_GET['url'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#881337">
    <meta name="description" content="Banco de Ideas RD — Publica, protege con sello técnico y colabora para materializar proyectos en República Dominicana.">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($docTitle) ?></title>

    <link rel="icon" type="image/png" href="<?= e(asset('icons/icon-192.png')) ?>">
    <link rel="manifest" href="<?= e(asset('manifest.json')) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset('icons/apple-touch-icon.png')) ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="BancoIdeasRD">
    <meta name="application-name" content="BancoIdeasRD">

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
            'assets/css/pages/ideas.css',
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

    <header class="app-header">
        <div class="header-container">
            <a href="<?= e(url('ideas')) ?>" class="brand">
                <div class="brand-icon-box">
                    <img src="<?= e(asset('assets/img/logo-happicasard.png')) ?>" alt="Banco de Ideas RD · HappiCasaRD" class="brand-logo-img">
                </div>
                <div class="brand-text-wrap">
                    <span class="brand-title">Banco de Ideas</span>
                    <span class="brand-badge">RD</span>
                </div>
            </a>

            <nav class="desktop-nav" aria-label="Navegación principal">
                <a href="<?= e(url('ideas')) ?>" class="desktop-nav-link <?= ($currentRoute === '' || $currentRoute === 'ideas') ? 'active' : '' ?>">
                    <span class="material-symbols-rounded sm" aria-hidden="true">explore</span>
                    <span>Explorar Ideas</span>
                </a>
                <a href="<?= e(url('ideas?orden=destacadas')) ?>" class="desktop-nav-link">
                    <span class="material-symbols-rounded sm" aria-hidden="true">star</span>
                    <span>Destacadas</span>
                </a>
                <a href="<?= e(url('../truequerd/catalogo')) ?>" class="desktop-nav-link" target="_blank" rel="noopener noreferrer">
                    <span class="material-symbols-rounded sm" aria-hidden="true">swap_horiz</span>
                    <span>TruequeRD</span>
                </a>
                <a href="<?= e(url('publicar-idea')) ?>" class="desktop-nav-link-cta">
                    <span class="material-symbols-rounded sm" aria-hidden="true">add_circle</span>
                    <span>Publicar Idea</span>
                </a>
            </nav>

            <div class="header-actions">
                <?php if ($isAuth): ?>
                    <div class="ap-menu-wrap">
                        <button type="button" class="header-user-link desktop-nav-link" data-menu-toggle="desktopAccountMenu" aria-expanded="false" aria-controls="desktopAccountMenu">
                            <span class="avatar avatar-sm avatar-initials"><?= e(strtoupper(substr((string)($user['nombre'] ?? 'M'), 0, 1))) ?></span>
                            <span class="desktop-only"><?= e(explode(' ', (string)($user['nombre'] ?? 'Miembro'))[0]) ?></span>
                            <span class="material-symbols-rounded sm" aria-hidden="true">expand_more</span>
                        </button>
                        <div id="desktopAccountMenu" class="ap-menu-dropdown ap-menu-dropdown--right d-none" role="menu">
                            <a href="<?= e(url('perfil')) ?>" class="ap-menu-item" role="menuitem">
                                <span class="material-symbols-rounded sm" aria-hidden="true">person</span>
                                <span>Mi Perfil e Ideas</span>
                            </a>
                            <a href="<?= e(url('publicar-idea')) ?>" class="ap-menu-item" role="menuitem">
                                <span class="material-symbols-rounded sm" aria-hidden="true">add_circle</span>
                                <span>Publicar Idea</span>
                            </a>
                            <?php if ($isAdmin): ?>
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
        <?php if ($success = flash('success')): ?>
            <div class="alert alert-success" role="status">
                <span class="material-symbols-rounded sm" aria-hidden="true">check_circle</span>
                <span><?= e($success) ?></span>
            </div>
        <?php endif; ?>
        <?php if ($error = flash('error')): ?>
            <div class="alert alert-error" role="alert">
                <span class="material-symbols-rounded sm" aria-hidden="true">error</span>
                <span><?= e($error) ?></span>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="app-footer" aria-label="Pie de página">
        <div class="app-footer__inner">
            <span class="app-footer__brand">
                <img src="<?= e(asset('assets/img/logo-happicasard.png')) ?>" alt="HappiCasaRD" class="app-footer__logo">
                <span><strong>Banco de Ideas RD</strong> · Ecosistema HappiCasaRD</span>
            </span>
            <button type="button" id="btnInstallPwa" class="app-install-btn">
                <span class="material-symbols-rounded sm" aria-hidden="true">install_mobile</span>
                <span class="app-install-btn__label">Instalar App</span>
            </button>
        </div>
        <p id="pwaInstallHint" class="app-install-hint d-none" role="status"></p>
    </footer>

    <nav class="bottom-nav" aria-label="Navegación móvil">
        <a href="<?= e(url('ideas')) ?>" class="nav-item <?= ($currentRoute === '' || $currentRoute === 'ideas') ? 'active' : '' ?>">
            <div class="nav-indicator">
                <span class="material-symbols-rounded" aria-hidden="true">explore</span>
            </div>
            <span class="nav-label">Ideas</span>
        </a>
        <a href="<?= e(url('publicar-idea')) ?>" class="nav-item <?= ($currentRoute === 'publicar-idea') ? 'active' : '' ?>">
            <div class="nav-indicator">
                <span class="material-symbols-rounded" aria-hidden="true">add_circle</span>
            </div>
            <span class="nav-label">Publicar</span>
        </a>
        <a href="<?= e(url($isAuth ? 'perfil' : 'login')) ?>" class="nav-item <?= ($currentRoute === 'perfil') ? 'active' : '' ?>">
            <div class="nav-indicator">
                <span class="material-symbols-rounded" aria-hidden="true">person</span>
            </div>
            <span class="nav-label">Perfil</span>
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
                <span id="mobileSheetTitle" class="ap-sheet-title">Banco de Ideas RD</span>
                <button type="button" class="ap-sheet-close" data-sheet-close="1" aria-label="Cerrar menú">
                    <span class="material-symbols-rounded sm" aria-hidden="true">close</span>
                </button>
            </div>

            <a href="<?= e(url('ideas')) ?>" class="ap-menu-item">
                <span class="material-symbols-rounded sm" aria-hidden="true">explore</span>
                <span>Explorar Ideas</span>
            </a>
            <a href="<?= e(url('publicar-idea')) ?>" class="ap-menu-item">
                <span class="material-symbols-rounded sm" aria-hidden="true">add_circle</span>
                <span>Publicar Idea</span>
            </a>
            <a href="<?= e(url('../truequerd/catalogo')) ?>" class="ap-menu-item" target="_blank" rel="noopener noreferrer">
                <span class="material-symbols-rounded sm" aria-hidden="true">swap_horiz</span>
                <span>Materializar en TruequeRD</span>
            </a>
            <?php if ($isAuth): ?>
                <a href="<?= e(url('perfil')) ?>" class="ap-menu-item">
                    <span class="material-symbols-rounded sm" aria-hidden="true">person</span>
                    <span>Mi Perfil e Ideas</span>
                </a>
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
