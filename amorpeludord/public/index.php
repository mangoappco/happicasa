<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/database.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = APP_PATH . '/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

require_once APP_PATH . '/Core/helpers.php';

use App\Core\Router;
use App\Core\Session;
use App\Controllers\AuthController;
use App\Controllers\ProviderController;
use App\Controllers\AdoptionController;
use App\Controllers\CommunityController;
use App\Controllers\DonationController;
use App\Controllers\AdminController;
use App\Controllers\MediaController;

Session::start();

header('Content-Type: text/html; charset=utf-8');
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$router = new Router();

// --- FASE 1: Proveedores de Servicios Animales (Catálogo + Registro + Detalle) ---
$router->get('', [ProviderController::class, 'index']);
$router->get('catalogo', [ProviderController::class, 'index']);
$router->get('proveedores', [ProviderController::class, 'index']);
$router->get('proveedor/{slug}', [ProviderController::class, 'detail']);
$router->get('soy-proveedor', [ProviderController::class, 'registerForm']);
$router->post('soy-proveedor', [ProviderController::class, 'storeApplication']);
$router->get('solicitar-servicio/{slug}', [\App\Controllers\ServiceRequestController::class, 'createForm']);
$router->post('solicitar-servicio/{slug}', [\App\Controllers\ServiceRequestController::class, 'store']);
$router->get('mi-perfil', [\App\Controllers\ServiceRequestController::class, 'clientProfile']);
$router->get('panel-proveedor', [\App\Controllers\ServiceRequestController::class, 'providerPanel']);
$router->post('servicio/{id}/decision', [\App\Controllers\ServiceRequestController::class, 'providerDecision']);
$router->post('servicio/{id}/reporte', [\App\Controllers\ServiceRequestController::class, 'saveReport']);

// --- FASE 2: Catálogo de Adopción y Solicitudes Estructuradas ---
$router->get('adopciones', [AdoptionController::class, 'index']);
$router->get('adopciones/publicar', [AdoptionController::class, 'createForm']);
$router->post('adopciones/publicar', [AdoptionController::class, 'store']);
$router->get('adopciones/mis-solicitudes', [AdoptionController::class, 'myRequests']);
$router->post('adopciones/solicitudes/{id}/estado', [AdoptionController::class, 'updateRequestStatus']);
$router->get('adopcion/{slug}', [AdoptionController::class, 'detail']);
$router->post('adopcion/{slug}/solicitar', [AdoptionController::class, 'apply']);

// --- FASE 3: Organizaciones, Brigada Vial, Alertas y Guías ---
$router->get('organizaciones', [CommunityController::class, 'organizations']);
$router->get('organizaciones/registrar', [CommunityController::class, 'organizationCreateForm']);
$router->post('organizaciones/registrar', [CommunityController::class, 'organizationStore']);
$router->get('organizacion/{slug}', [CommunityController::class, 'organizationDetail']);
$router->get('brigada-vial', [CommunityController::class, 'brigadaVial']);
$router->post('brigada-vial', [CommunityController::class, 'brigadaStore']);
$router->post('brigada-vial/{id}/estado', [CommunityController::class, 'brigadaUpdateStatus']);
$router->get('alertas', [CommunityController::class, 'alerts']);
$router->post('alertas', [CommunityController::class, 'alertStore']);
$router->post('alertas/{id}/estado', [CommunityController::class, 'alertUpdateStatus']);
$router->get('cuidados', [CommunityController::class, 'guides']);
$router->get('cuidado/{slug}', [CommunityController::class, 'guideDetail']);

// --- FASE 4: Donaciones Estructuradas para Centros Veterinarios Gratuitos ---
$router->get('donaciones-centros', [DonationController::class, 'index']);
$router->post('donaciones-centros/aportar', [DonationController::class, 'store']);

// --- Autenticación WhatsApp OTP ---
$router->get('login', [AuthController::class, 'login']);
$router->post('auth/solicitar-otp', [AuthController::class, 'solicitarOtp']);
$router->get('verificar-otp', [AuthController::class, 'verificarOtpView']);
$router->post('auth/verificar-otp', [AuthController::class, 'procesarOtp']);
$router->post('auth/reenviar-otp', [AuthController::class, 'reenviarOtp']);
$router->get('logout', [AuthController::class, 'logout']);

// --- Panel Administrativo de Verificaciones (Fase 1) ---
$router->get('admin', [AdminController::class, 'verifications']);
$router->get('admin/verificaciones', [AdminController::class, 'verifications']);
$router->post('admin/verificaciones/aprobar/{id}', [AdminController::class, 'approveVerification']);
$router->post('admin/verificaciones/rechazar/{id}', [AdminController::class, 'rejectVerification']);
$router->post('admin/certificados/{id}/aprobar', [AdminController::class, 'approveCertificates']);

// --- APIs y Media ---
$router->get('api/municipios/{id}', [ProviderController::class, 'apiMunicipios']);
$router->get('uploads/{folder}/{file}', [MediaController::class, 'serve']);

$url = $_GET['url'] ?? '';
$router->dispatch($url);
