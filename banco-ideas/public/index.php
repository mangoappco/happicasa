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
use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\IdeaController;
use App\Controllers\MediaController;
use App\Controllers\ProfileController;

Session::start();

header('Content-Type: text/html; charset=utf-8');
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$router = new Router();

// --- Catálogo y Exploración ---
$router->get('', [IdeaController::class, 'index']);
$router->get('ideas', [IdeaController::class, 'index']);
$router->get('publicar-idea', [IdeaController::class, 'createForm']);
$router->post('publicar-idea', [IdeaController::class, 'store']);

// --- Ficha de Idea, Privacidad, Votos, Colaboración, Bitácora y Denuncias ---
$router->get('idea/{slug}', [IdeaController::class, 'detail']);
$router->post('idea/{slug}/votar', [IdeaController::class, 'vote']);
$router->post('idea/{slug}/colaborar', [IdeaController::class, 'collaborate']);
$router->post('idea/{slug}/colaborar/{id}/{decision}', [IdeaController::class, 'updateCollaboration']);
$router->post('idea/{slug}/bitacora', [IdeaController::class, 'addBitacora']);
$router->post('idea/{slug}/etapa', [IdeaController::class, 'updateStage']);
$router->post('idea/{slug}/imagen', [IdeaController::class, 'updateImage']);
$router->post('idea/{slug}/denunciar', [IdeaController::class, 'report']);

// --- Perfiles Enriquecidos ---
$router->get('perfil', [ProfileController::class, 'myProfile']);
$router->post('perfil', [ProfileController::class, 'updateProfile']);
$router->get('miembro/{id}', [ProfileController::class, 'member']);

// --- Autenticación WhatsApp OTP ---
$router->get('login', [AuthController::class, 'login']);
$router->post('auth/solicitar-otp', [AuthController::class, 'solicitarOtp']);
$router->get('verificar-otp', [AuthController::class, 'verificarOtpView']);
$router->post('auth/verificar-otp', [AuthController::class, 'procesarOtp']);
$router->post('auth/reenviar-otp', [AuthController::class, 'reenviarOtp']);
$router->get('logout', [AuthController::class, 'logout']);

// --- Panel Administrativo ---
$router->get('admin', [AdminController::class, 'index']);
$router->post('admin/ideas/{id}/destacar', [AdminController::class, 'toggleFeatured']);
$router->post('admin/ideas/{id}/estado/{status}', [AdminController::class, 'moderateIdea']);
$router->post('admin/ideas/{id}/categoria', [AdminController::class, 'updateCategory']);
$router->post('admin/usuarios/{id}/estado/{status}', [AdminController::class, 'updateUserStatus']);
$router->post('admin/denuncias/{id}/estado/{status}', [AdminController::class, 'updateReport']);

// --- APIs y Media ---
$router->get('api/municipios/{id}', [IdeaController::class, 'apiMunicipios']);
$router->get('api/subcategorias/{id}', [IdeaController::class, 'apiSubcategorias']);
$router->get('uploads/{folder}/{file}', [MediaController::class, 'serve']);

$url = $_GET['url'] ?? '';
$router->dispatch($url);
