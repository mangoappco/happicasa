<?php
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'app');
define('PUBLIC_PATH', __DIR__);
define('STORAGE_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'storage');

require_once ROOT_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'env.php';
require_once APP_PATH . DIRECTORY_SEPARATOR . 'Core' . DIRECTORY_SEPARATOR . 'Autoloader.php';
require_once APP_PATH . DIRECTORY_SEPARATOR . 'Core' . DIRECTORY_SEPARATOR . 'helpers.php';

use App\Controllers\AdminController;
use App\Controllers\ApiCarpoolController;
use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Controllers\MediaController;
use App\Controllers\TripController;
use App\Controllers\VehicleController;
use App\Core\Autoloader;
use App\Core\Router;
use App\Core\Session;

Autoloader::register();
Session::start();

$router = new Router();

// Vistas públicas y exploración
$router->get('/', [TripController::class, 'index']);
$router->get('/viajes', [TripController::class, 'index']);
$router->get('/viaje/{id}', [TripController::class, 'show']);

// Autenticación WhatsApp OTP
$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'solicitarOtp']);
$router->post('/auth/solicitar-otp', [AuthController::class, 'solicitarOtp']);
$router->get('/verificar-otp', [AuthController::class, 'verificarOtpView']);
$router->post('/verificar-otp', [AuthController::class, 'procesarOtp']);
$router->post('/auth/verificar-otp', [AuthController::class, 'procesarOtp']);
$router->post('/reenviar-otp', [AuthController::class, 'reenviarOtp']);
$router->post('/auth/reenviar-otp', [AuthController::class, 'reenviarOtp']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->post('/logout', [AuthController::class, 'logout']);

// Conductor: Vehículo / KYC y Publicación de Viajes
$router->get('/mi-vehiculo', [VehicleController::class, 'manage']);
$router->post('/mi-vehiculo', [VehicleController::class, 'store']);
$router->get('/publicar-viaje', [TripController::class, 'create']);
$router->post('/publicar-viaje', [TripController::class, 'store']);
$router->post('/viaje/{id}/completar', [TripController::class, 'complete']);

// Reservas, PIN, Chat privado, Reseñas y Monedero
$router->get('/mis-viajes', [BookingController::class, 'index']);
$router->post('/viaje/{id}/reservar', [BookingController::class, 'book']);
$router->post('/reservas/{id}/responder', [BookingController::class, 'respond']);
$router->post('/reservas/{id}/verificar-pin', [BookingController::class, 'verifyPin']);
$router->post('/reservas/{id}/cancelar', [BookingController::class, 'cancel']);
$router->post('/reservas/{id}/resena', [BookingController::class, 'review']);
$router->get('/viajes/chat/{id}', [BookingController::class, 'chat']);
$router->post('/viajes/chat/{id}', [BookingController::class, 'sendChat']);
$router->get('/monedero', [BookingController::class, 'wallet']);
$router->post('/monedero/recargar', [BookingController::class, 'topupWallet']);

// Backoffice Administración
$router->get('/admin', [AdminController::class, 'index']);
$router->post('/admin/vehiculos/{id}/revisar', [AdminController::class, 'reviewVehicle']);

// Media segura
$router->get('/media/{folder}/{filename}', [MediaController::class, 'show']);

// 10 Endpoints REST oficiales (/api/carpool/...)
$router->post('/api/carpool/vehicles', [ApiCarpoolController::class, 'registerVehicle']);
$router->get('/api/carpool/vehicles/me', [ApiCarpoolController::class, 'myVehicles']);
$router->post('/api/carpool/trips', [ApiCarpoolController::class, 'createTrip']);
$router->get('/api/carpool/trips', [ApiCarpoolController::class, 'listTrips']);
$router->get('/api/carpool/trips/{id}', [ApiCarpoolController::class, 'showTrip']);
$router->post('/api/carpool/trips/{id}/book', [ApiCarpoolController::class, 'bookTrip']);
$router->patch('/api/carpool/bookings/{id}/respond', [ApiCarpoolController::class, 'respondBooking']);
$router->post('/api/carpool/bookings/{id}/verify-pin', [ApiCarpoolController::class, 'verifyPin']);
$router->patch('/api/carpool/trips/{id}/complete', [ApiCarpoolController::class, 'completeTrip']);
$router->post('/api/carpool/bookings/{id}/review', [ApiCarpoolController::class, 'reviewBooking']);

$uri = (string) ($_GET['url'] ?? ($_GET['route'] ?? ''));
if ($uri === '') {
    $reqPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $base = parse_url(BASE_URL, PHP_URL_PATH) ?: '';
    if ($base !== '' && str_starts_with($reqPath, $base)) {
        $reqPath = substr($reqPath, strlen($base));
    }
    $reqPath = trim($reqPath, '/');
    if ($reqPath === 'public') {
        $reqPath = '';
    } elseif (str_starts_with($reqPath, 'public/')) {
        $reqPath = substr($reqPath, 7);
    }
    $uri = $reqPath;
}

$router->dispatch($uri);
