<?php
declare(strict_types=1);

/**
 * TruequeRD - Configuración de Entorno y Constantes del Sistema
 * 
 * Diseñado para portabilidad transparente entre XAMPP local y servidores cPanel / VPS Linux.
 */

// Detectar protocolo (HTTP o HTTPS)
$isHttps = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
    (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
    (!empty($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
);
$protocol = $isHttps ? 'https://' : 'http://';
$httpHost = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Detección automática del path base en caso de correr en subcarpeta (ej. /proyectos/truequerd)
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
// Si el script se ejecuta en /public o termina en /public, la raíz base web es el directorio padre
$baseFolder = preg_replace('#/public$#', '', $scriptDir);
if ($baseFolder === '.' || $baseFolder === '/' || $baseFolder === 'public') {
    $baseFolder = '';
}
if (!empty($baseFolder) && !str_starts_with($baseFolder, '/')) {
    $baseFolder = '/' . $baseFolder;
}
$detectedBaseUrl = rtrim($protocol . $httpHost . $baseFolder, '/');

// Cargar archivo .env local si existe (para override en producción/VPS)
$envFile = __DIR__ . '/.env';
$customEnv = [];
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (strpos($line, '=') !== false) {
            [$key, $val] = explode('=', $line, 2);
            $customEnv[trim($key)] = trim(trim($val), "\"'");
        }
    }
}

// Función helper para obtener variables con fallback
$getEnv = function (string $key, mixed $default = null) use ($customEnv) {
    if (isset($customEnv[$key])) {
        return $customEnv[$key];
    }
    $val = getenv($key);
    return ($val !== false) ? $val : $default;
};

// Determinar entorno
$appEnv = $getEnv('APP_ENV', 'local'); // 'local' o 'production'
$appDebug = filter_var($getEnv('APP_DEBUG', $appEnv === 'local'), FILTER_VALIDATE_BOOLEAN);

// Configuración general
defined('APP_NAME') or define('APP_NAME', 'TruequeRD');
defined('APP_ENV') or define('APP_ENV', $appEnv);
defined('APP_DEBUG') or define('APP_DEBUG', $appDebug);
defined('APP_SECRET') or define('APP_SECRET', $getEnv('APP_SECRET', 'truequerd_secret_salt_rd_2026_super_secure_key'));

// URL Base
defined('BASE_URL') or define('BASE_URL', $getEnv('APP_URL', $detectedBaseUrl));

// Rutas de Sistema de Archivos
defined('ROOT_PATH') or define('ROOT_PATH', realpath(__DIR__ . '/..'));
defined('APP_PATH') or define('APP_PATH', ROOT_PATH . '/app');
defined('PUBLIC_PATH') or define('PUBLIC_PATH', ROOT_PATH . '/public');
defined('STORAGE_PATH') or define('STORAGE_PATH', ROOT_PATH . '/storage');
defined('UPLOADS_PATH') or define('UPLOADS_PATH', STORAGE_PATH . '/uploads');

// URL para assets y uploads
defined('ASSETS_URL') or define('ASSETS_URL', BASE_URL . '/public');
defined('UPLOADS_URL') or define('UPLOADS_URL', BASE_URL . '/storage/uploads');

// Configuración de Base de Datos (MySQL / MariaDB XAMPP compatible)
defined('DB_HOST') or define('DB_HOST', $getEnv('DB_HOST', '127.0.0.1'));
defined('DB_PORT') or define('DB_PORT', (int)$getEnv('DB_PORT', 3306));
defined('DB_NAME') or define('DB_NAME', $getEnv('DB_NAME', 'truequerd_db'));
defined('DB_USER') or define('DB_USER', $getEnv('DB_USER', 'root'));
defined('DB_PASS') or define('DB_PASS', $getEnv('DB_PASS', ''));
defined('DB_CHARSET') or define('DB_CHARSET', 'utf8mb4');

// Configuración WhatsApp OTP
// Modos: 'sandbox' (muestra OTP en pantalla/log local en XAMPP), 'evolution_api', 'cloud_api'
defined('WHATSAPP_DRIVER') or define('WHATSAPP_DRIVER', $getEnv('WHATSAPP_DRIVER', 'sandbox'));
defined('WHATSAPP_API_URL') or define('WHATSAPP_API_URL', $getEnv('WHATSAPP_API_URL', ''));
defined('WHATSAPP_API_TOKEN') or define('WHATSAPP_API_TOKEN', $getEnv('WHATSAPP_API_TOKEN', ''));
defined('WHATSAPP_INSTANCE_ID') or define('WHATSAPP_INSTANCE_ID', $getEnv('WHATSAPP_INSTANCE_ID', ''));

// Configuración de Seguridad y Sesión
defined('SESSION_LIFETIME') or define('SESSION_LIFETIME', (int)$getEnv('SESSION_LIFETIME', 86400 * 7)); // 7 días
defined('CSRF_TOKEN_KEY') or define('CSRF_TOKEN_KEY', '_csrf_token');

// Configuración de Zona Horaria (República Dominicana: America/Santo_Domingo UTC-4)
date_default_timezone_set('America/Santo_Domingo');

// Manejo de errores y logging según el entorno
ini_set('log_errors', '1');
$logDir = STORAGE_PATH . '/logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
ini_set('error_log', $logDir . '/app.log');

if (APP_DEBUG) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
}
