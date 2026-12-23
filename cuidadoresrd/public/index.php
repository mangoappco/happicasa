<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/database.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $file = APP_PATH . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

require_once APP_PATH . '/Core/helpers.php';

use App\Core\Router;
use App\Core\Session;
use App\Controllers\AuthController;
use App\Controllers\ClientController;
use App\Controllers\HomeController;
use App\Controllers\ProviderController;
use App\Controllers\LegacyController;
use App\Controllers\AdminController;
use App\Controllers\MediaController;

Session::start();

header('Content-Type: text/html; charset=utf-8');
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$router = new Router();

// --- Portada (Niveles 1-4) + Simulador + Solicitud Familiar ---
$router->get('', [HomeController::class, 'index']);
$router->get('catalogo', [HomeController::class, 'index']);
$router->get('solicitar', [HomeController::class, 'requestForm']);
$router->post('solicitar', [HomeController::class, 'storeRequest']);

// --- Proveedores (Directorio + Perfil + Registro Híbrido) ---
$router->get('proveedores', [ProviderController::class, 'index']);
$router->get('proveedor/{slug}', [ProviderController::class, 'detail']);
$router->get('registro-profesional', [ProviderController::class, 'registerForm']);
$router->post('registro-profesional', [ProviderController::class, 'storeApplication']);
$router->get('mi-perfil', [ClientController::class, 'profile']);
$router->get('panel-proveedor', [ClientController::class, 'providerPanel']);
$router->post('solicitud/{id}/decision', [ClientController::class, 'providerDecision']);
$router->post('solicitud/{id}/reporte', [ClientController::class, 'saveReport']);
$router->get('solicitud/{id}/chat', [ClientController::class, 'chat']);
$router->post('solicitud/{id}/chat', [ClientController::class, 'sendMessage']);

// --- Nivel 5 (Acceso Interno): Homenajes de Vida (Directorio, Despedida a Medida y Conmemoraciones) ---
$router->get('homenajes-de-vida', [LegacyController::class, 'index']);
$router->get('homenajes-de-vida/disenar', [LegacyController::class, 'designForm']);
$router->post('homenajes-de-vida/disenar', [LegacyController::class, 'storeDesign']);
$router->get('homenajes-de-vida/conmemoraciones', [LegacyController::class, 'anniversaryForm']);
$router->post('homenajes-de-vida/conmemoraciones', [LegacyController::class, 'storeAnniversary']);
$router->get('homenajes-de-vida/aniversarios', [LegacyController::class, 'anniversaryForm']);
$router->post('homenajes-de-vida/aniversarios', [LegacyController::class, 'storeAnniversary']);
$router->get('homenajes-de-vida/solicitar', [LegacyController::class, 'designForm']);
$router->post('homenajes-de-vida/muro', [LegacyController::class, 'storeMemorial']);
$router->post('homenajes-de-vida/evaluar', [LegacyController::class, 'storeEvaluation']);

// --- Autenticación WhatsApp OTP ---
$router->get('login', [AuthController::class, 'login']);
$router->post('auth/solicitar-otp', [AuthController::class, 'solicitarOtp']);
$router->get('verificar-otp', [AuthController::class, 'verificarOtpView']);
$router->post('auth/verificar-otp', [AuthController::class, 'procesarOtp']);
$router->post('auth/reenviar-otp', [AuthController::class, 'reenviarOtp']);
$router->get('logout', [AuthController::class, 'logout']);

// --- Administración ---
$router->get('admin', [AdminController::class, 'index']);
$router->post('admin/verificaciones/aprobar/{id}', [AdminController::class, 'approveVerification']);
$router->post('admin/verificaciones/rechazar/{id}', [AdminController::class, 'rejectVerification']);
$router->post('admin/solicitudes/{id}/estado', [AdminController::class, 'updateRequestStatus']);
$router->post('admin/solicitudes/{id}/confirmar-pago', [AdminController::class, 'confirmRequestPayment']);
$router->post('admin/certificados/{id}/aprobar', [AdminController::class, 'approveCertificates']);
$router->post('admin/certificados/{id}/rechazar', [AdminController::class, 'rejectCertificates']);
$router->post('admin/evaluaciones/{id}/estado', [AdminController::class, 'updateEvaluationStatus']);
$router->post('admin/homenajes/disenos/{id}/estado', [AdminController::class, 'updateDesignStatus']);
$router->post('admin/homenajes/aniversarios/{id}/estado', [AdminController::class, 'updateAnniversaryStatus']);
$router->post('admin/muro/{id}/estado', [AdminController::class, 'moderateMemorial']);

// --- APIs y Media ---
$router->get('api/municipios/{id}', [ProviderController::class, 'apiMunicipios']);
$router->get('uploads/{folder}/{file}', [MediaController::class, 'serve']);

$url = $_GET['url'] ?? '';
$router->dispatch($url);
