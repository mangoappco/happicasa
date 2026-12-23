<?php
declare(strict_types=1);

/**
 * TruequeRD - Front Controller
 */

// 1. Cargar configuración de entorno y constantes
require_once __DIR__ . '/../config/env.php';

// 2. Iniciar Autoloader PSR-4
require_once __DIR__ . '/../app/Core/Autoloader.php';
\App\Core\Autoloader::register();

// 3. Cargar funciones auxiliares globales
require_once __DIR__ . '/../app/Core/helpers.php';

// 4. Iniciar sesión segura
\App\Core\Session::start();

// 4.1 Encabezados de Seguridad HTTP (Hardening OWASP)
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(self)');

    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
               (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
               (!empty($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
    if ($isHttps) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

// 5. Configurar Enrutador
$router = new \App\Core\Router();

// Ruta Raíz: Mostrar catálogo activo de TruequeRD
$router->get('', [\App\Controllers\CatalogController::class, 'index']);

// Catálogo y Exploración de Publicaciones
$router->get('catalogo', [\App\Controllers\CatalogController::class, 'index']);
$router->get('necesidades', [\App\Controllers\CatalogController::class, 'necesidades']);
$router->get('donaciones', [\App\Controllers\CatalogController::class, 'donaciones']);
$router->get('voluntariado', [\App\Controllers\CatalogController::class, 'voluntariado']);
$router->get('publicacion/{slug}', [\App\Controllers\CatalogController::class, 'detail']);

// Fase 2 - M1: Comercios Locales Verificados (B2B)
$router->get('comercios', [\App\Controllers\B2BController::class, 'directory']);
$router->get('comercio/{slug}', [\App\Controllers\B2BController::class, 'store']);

// Publicación de Bienes y Talentos
$router->get('publicar', [\App\Controllers\PublicationController::class, 'create']);
$router->post('publicar', [\App\Controllers\PublicationController::class, 'store']);
$router->get('mis-publicaciones', [\App\Controllers\PublicationController::class, 'myPublications']);
$router->get('publicacion/destacar/{id}', [\App\Controllers\PublicationController::class, 'boostForm']);
$router->post('publicacion/destacar/{id}', [\App\Controllers\PublicationController::class, 'boostStore']);

// Redirección y Clicks en Banners Publicitarios M3
$router->get('banner/click/{id}', [\App\Controllers\AdminController::class, 'bannerClick']);

// Panel de Administración y Moderación TruequeRD
$router->get('admin', [\App\Controllers\AdminController::class, 'index']);
$router->get('admin/kyc', [\App\Controllers\AdminController::class, 'kyc']);
$router->post('admin/kyc/aprobar/{id}', [\App\Controllers\AdminController::class, 'kycApprove']);
$router->post('admin/kyc/rechazar/{id}', [\App\Controllers\AdminController::class, 'kycReject']);
$router->post('admin/credencial/aprobar/{id}', [\App\Controllers\AdminController::class, 'credentialApprove']);
$router->post('admin/credencial/rechazar/{id}', [\App\Controllers\AdminController::class, 'credentialReject']);
$router->get('admin/comercios', [\App\Controllers\AdminController::class, 'comercios']);
$router->post('admin/comercios/aprobar/{id}', [\App\Controllers\AdminController::class, 'comerciosApprove']);
$router->post('admin/comercios/rechazar/{id}', [\App\Controllers\AdminController::class, 'comerciosReject']);
$router->get('admin/destacados', [\App\Controllers\AdminController::class, 'destacados']);
$router->post('admin/destacados/aprobar/{id}', [\App\Controllers\AdminController::class, 'destacadoApprove']);
$router->post('admin/destacados/rechazar/{id}', [\App\Controllers\AdminController::class, 'destacadoReject']);
$router->get('admin/banners', [\App\Controllers\AdminController::class, 'banners']);
$router->post('admin/banners/guardar', [\App\Controllers\AdminController::class, 'bannerStore']);
$router->post('admin/banners/toggle/{id}', [\App\Controllers\AdminController::class, 'bannerToggle']);
$router->post('admin/banners/eliminar/{id}', [\App\Controllers\AdminController::class, 'bannerDelete']);
$router->get('admin/moderacion', [\App\Controllers\AdminController::class, 'moderacion']);
$router->post('admin/moderacion/publicacion/{id}', [\App\Controllers\AdminController::class, 'moderarPublicacion']);
$router->post('admin/moderacion/usuario/{id}', [\App\Controllers\AdminController::class, 'moderarUsuario']);
$router->get('admin/trukes', [\App\Controllers\AdminController::class, 'trukes']);
$router->get('admin/coins', [\App\Controllers\AdminController::class, 'trukes']);
$router->post('admin/trukes/ajustar', [\App\Controllers\AdminController::class, 'trukesAdjust']);
$router->post('admin/coins/ajustar', [\App\Controllers\AdminController::class, 'trukesAdjust']);

// Motor de Propuestas de Trueque, Chat y Cierre PIN/QR
$router->get('trueque/proponer/{id}', [\App\Controllers\BarterController::class, 'create']);
$router->post('trueque/proponer/{id}', [\App\Controllers\BarterController::class, 'store']);
$router->get('mis-trueques', [\App\Controllers\BarterController::class, 'myBarters']);
$router->get('trueque/chat/{id}', [\App\Controllers\BarterController::class, 'chat']);
$router->post('trueque/aceptar/{id}', [\App\Controllers\BarterController::class, 'accept']);
$router->post('trueque/rechazar/{id}', [\App\Controllers\BarterController::class, 'reject']);
$router->post('trueque/zona/{id}', [\App\Controllers\BarterController::class, 'setZone']);
$router->post('trueque/envio/{id}', [\App\Controllers\BarterController::class, 'registerShipment']);
$router->post('trueque/envio-estado/{id}', [\App\Controllers\BarterController::class, 'updateShipmentStatus']);
$router->post('trueque/validar-pin/{id}', [\App\Controllers\BarterController::class, 'validatePin']);
$router->post('trueque/calificar/{id}', [\App\Controllers\BarterController::class, 'review']);

// API de Chat en Tiempo Real
$router->get('api/chat/{id}/mensajes', [\App\Controllers\BarterController::class, 'apiGetMessages']);
$router->post('api/chat/{id}/enviar', [\App\Controllers\BarterController::class, 'apiSendMessage']);

// Rutas de Autenticación OTP WhatsApp
$router->get('login', [\App\Controllers\AuthController::class, 'login']);
$router->post('auth/solicitar-otp', [\App\Controllers\AuthController::class, 'solicitarOtp']);
$router->get('verificar-otp', [\App\Controllers\AuthController::class, 'verificarOtpView']);
$router->post('auth/verificar-otp', [\App\Controllers\AuthController::class, 'procesarOtp']);
$router->get('auth/reenviar-otp', [\App\Controllers\AuthController::class, 'reenviarOtp']);
$router->get('logout', [\App\Controllers\AuthController::class, 'logout']);

// Rutas de Perfil y Verificación KYC
$router->get('perfil', [\App\Controllers\ProfileController::class, 'index']);
$router->get('perfil/editar', [\App\Controllers\ProfileController::class, 'edit']);
$router->post('perfil/actualizar', [\App\Controllers\ProfileController::class, 'update']);
$router->get('perfil/kyc', [\App\Controllers\ProfileController::class, 'kyc']);
$router->post('perfil/kyc', [\App\Controllers\ProfileController::class, 'submitKyc']);
$router->get('miembro/{id}', [\App\Controllers\ProfileController::class, 'publicProfile']);
$router->post('servicio/contratar/{id}', [\App\Controllers\ProfileController::class, 'hireService']);
$router->post('servicio/completar/{id}', [\App\Controllers\ProfileController::class, 'completeService']);
$router->get('perfil/comercio', [\App\Controllers\B2BController::class, 'applyForm']);
$router->post('perfil/comercio', [\App\Controllers\B2BController::class, 'submitApplication']);

// Fase 3 - M5: Wallet Comunitaria "Coins"
$router->get('wallet', [\App\Controllers\WalletController::class, 'index']);
$router->get('coins', [\App\Controllers\WalletController::class, 'index']);
$router->post('wallet/transferir', [\App\Controllers\WalletController::class, 'transfer']);

// Entrega de Medios y Fotos WebP Almacenadas
$router->get('uploads/{folder}/{file}', [\App\Controllers\MediaController::class, 'serve']);

// API Endpoints JSON
$router->get('api/municipios/{id}', [\App\Controllers\ProfileController::class, 'apiMunicipios']);

// 6. Despachar petición
$url = $_GET['url'] ?? '';
$router->dispatch($url);
