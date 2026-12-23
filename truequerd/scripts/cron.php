<?php
declare(strict_types=1);

/**
 * TruequeRD - Tarea Cron de Mantenimiento Automatizado
 * 
 * Diseñado para ejecutarse vía CLI (Linux Cron, cPanel, Windows Task Scheduler)
 * o mediante llamada Web protegida con token: ?token=APP_SECRET
 * 
 * Tareas realizadas:
 * 1. Desactivación de impulsores M2 "Disponible Hoy" vencidos.
 * 2. Purga de códigos de acceso WhatsApp OTP expirados o usados.
 * 3. Rotación y verificación de integridad de logs del sistema.
 */

// 1. Cargar configuración y autoloader
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../app/Core/Autoloader.php';
\App\Core\Autoloader::register();
require_once __DIR__ . '/../app/Core/helpers.php';

use App\Core\Database;
use App\Models\BoostModel;
use App\Models\OtpModel;

// 2. Control de Acceso: CLI o Web con Token Secreto
$isCli = (php_sapi_name() === 'cli');
if (!$isCli) {
    $token = $_GET['token'] ?? '';
    if (empty($token) || !hash_equals(APP_SECRET, $token)) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Acceso no autorizado al cron de mantenimiento.'], JSON_UNESCAPED_UNICODE);
        exit(1);
    }
}

$startTime = microtime(true);
$results = [
    'timestamp'       => date('Y-m-d H:i:s'),
    'boosts_expired'  => 0,
    'otps_purged'     => 0,
    'log_rotated'     => false,
    'elapsed_seconds' => 0.0
];

try {
    // 3. Tarea 1: Expirar destacados M2 vencidos
    $results['boosts_expired'] = BoostModel::expireOverdue();

    // 4. Tarea 2: Purgar OTPs con más de 24 horas de antigüedad
    $results['otps_purged'] = OtpModel::cleanExpired(24);

    // 5. Tarea 3: Rotación de logs si app.log > 10 MB
    $logFile = STORAGE_PATH . '/logs/app.log';
    if (file_exists($logFile) && filesize($logFile) > 10 * 1024 * 1024) {
        $archiveName = STORAGE_PATH . '/logs/app_' . date('Ymd_His') . '.log';
        @rename($logFile, $archiveName);
        $results['log_rotated'] = true;
    }

    $results['elapsed_seconds'] = round(microtime(true) - $startTime, 4);

    // Salida según entorno
    if ($isCli) {
        echo "[CRON TRUEQUERD - " . $results['timestamp'] . "]\n";
        echo "  - Impulsores M2 expirados: " . $results['boosts_expired'] . "\n";
        echo "  - Códigos OTP purgados:    " . $results['otps_purged'] . "\n";
        echo "  - Log rotado:              " . ($results['log_rotated'] ? 'SI' : 'NO') . "\n";
        echo "  - Tiempo de ejecución:     " . $results['elapsed_seconds'] . " s\n";
        echo "[OK] Mantenimiento concluido exitosamente.\n";
    } else {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'success', 'data' => $results], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
} catch (\Throwable $e) {
    $errorMsg = "[ERROR CRON " . date('Y-m-d H:i:s') . "] " . $e->getMessage() . "\n" . $e->getTraceAsString();
    error_log($errorMsg);

    if ($isCli) {
        fwrite(STDERR, "[CRON ERROR] " . $e->getMessage() . "\n");
        exit(1);
    } else {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        exit(1);
    }
}
