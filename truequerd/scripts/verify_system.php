<?php
declare(strict_types=1);

/**
 * TruequeRD - Script de Verificación Integral de Arquitectura y Salud del Sistema
 * 
 * Ejecuta una auditoría completa de:
 * 1. Extensiones PHP requeridas y versión.
 * 2. Conectividad PDO y tablas del esquema de base de datos.
 * 3. Integridad de semillas territoriales de la República Dominicana.
 * 4. Protección de almacenamiento y subidas (.htaccess anti-ejecución).
 * 5. Motor de compresión gráfica WebP.
 * 6. Limpieza de interfaz (0 emojis, 100% Google Material Symbols).
 * 7. Tarea Cron de mantenimiento.
 */

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../app/Core/Autoloader.php';
\App\Core\Autoloader::register();
require_once __DIR__ . '/../app/Core/helpers.php';

use App\Core\Database;
use App\Services\ImageUploader;
use App\Models\BoostModel;
use App\Models\OtpModel;

$passed = 0;
$failed = 0;

function report(string $name, bool $success, string $details = ''): void {
    global $passed, $failed;
    if ($success) {
        $passed++;
        echo "  [PASS] " . $name . ($details ? " (" . $details . ")" : "") . "\n";
    } else {
        $failed++;
        echo "  [FAIL] " . $name . " -> " . $details . "\n";
    }
}

echo "====================================================================\n";
echo "   AUDITORÍA INTEGRAL DE SISTEMA - TRUEQUERD (REPUBLICA DOMINICANA)   \n";
echo "====================================================================\n\n";

// 1. Extensiones PHP
echo "1. VERIFICACIÓN DE ENTORNO PHP:\n";
report("PHP Version >= 8.2", version_compare(PHP_VERSION, '8.2.0', '>='), "Actual: " . PHP_VERSION);
$exts = ['pdo', 'pdo_mysql', 'gd', 'fileinfo', 'mbstring', 'curl', 'openssl'];
foreach ($exts as $ext) {
    report("Extensión PHP '" . $ext . "'", extension_loaded($ext));
}

// 2. Base de Datos y Tablas
echo "\n2. ESQUEMA DE BASE DE DATOS Y CONECTIVIDAD:\n";
try {
    $pdo = Database::getInstance();
    report("Conexión PDO a MySQL/MariaDB", true, "DB: " . DB_NAME . "@" . DB_HOST);

    $tablesExpected = [
        'provincias', 'municipios', 'zonas_seguras', 'categorias', 'usuarios',
        'usuarios_otp', 'talentos_usuario', 'publicaciones', 'propuestas_trueque',
        'propuestas_items', 'chat_mensajes', 'calificaciones_reputacion',
        'solicitudes_destacados', 'banners_publicidad', 'envios_interprovinciales',
        'wallets', 'ledger_trukes', 'notificaciones'
    ];

    $tablesActual = Database::fetchAll("SHOW TABLES");
    $flatTables = [];
    foreach ($tablesActual as $row) {
        $flatTables[] = array_values($row)[0];
    }

    foreach ($tablesExpected as $table) {
        report("Tabla '" . $table . "'", in_array($table, $flatTables, true));
    }
} catch (\Throwable $e) {
    report("Conexión a Base de Datos", false, $e->getMessage());
}

// 3. Semillas de la República Dominicana
echo "\n3. SEMILLAS TERRITORIALES E IDENTIDAD RD:\n";
try {
    $provinciasCount = (int)Database::fetchColumn("SELECT COUNT(*) FROM provincias");
    report("32 Provincias de la República Dominicana", $provinciasCount === 32, "Total: " . $provinciasCount);

    $municipiosCount = (int)Database::fetchColumn("SELECT COUNT(*) FROM municipios");
    report("Municipios dominicanos principales", $municipiosCount >= 85, "Total: " . $municipiosCount);

    $zonasCount = (int)Database::fetchColumn("SELECT COUNT(*) FROM zonas_seguras");
    report("Puntos de Encuentro Seguro para Trueque", $zonasCount >= 30, "Total: " . $zonasCount);

    $catCount = (int)Database::fetchColumn("SELECT COUNT(*) FROM categorias");
    report("Categorías de Economía Circular", $catCount >= 16, "Total: " . $catCount);

    $adminUser = Database::fetch("SELECT * FROM usuarios WHERE telefono = '+18095550000'");
    report("Cuenta Génesis Administrador (+18095550000)", $adminUser && $adminUser['rol'] === 'admin');
} catch (\Throwable $e) {
    report("Consultas de Semillas", false, $e->getMessage());
}

// 4. Seguridad en Directorios y .htaccess
echo "\n4. PROTECCIÓN DE CARPETAS Y SEGURIDAD STORAGE:\n";
report("Directorio storage/logs protegido con .htaccess", file_exists(STORAGE_PATH . '/logs/.htaccess'));
report("Directorio storage/uploads protegido contra ejecución", file_exists(STORAGE_PATH . '/uploads/.htaccess'));
report("Directorio raíz .htaccess activo", file_exists(ROOT_PATH . '/.htaccess'));

// 5. Motor Gráfico WebP GD
echo "\n5. MOTOR DE OPTIMIZACIÓN Y SUBIDA WEBP (GD):\n";
try {
    $testImg = imagecreatetruecolor(100, 100);
    $bgCol = imagecolorallocate($testImg, 20, 83, 45); // Verde Ceiba
    imagefilledrectangle($testImg, 0, 0, 100, 100, $bgCol);
    $tmpTestPath = sys_get_temp_dir() . '/test_truequerd_' . uniqid() . '.png';
    imagepng($testImg, $tmpTestPath);
    imagedestroy($testImg);

    $fakeFile = [
        'name'     => 'test.png',
        'type'     => 'image/png',
        'tmp_name' => $tmpTestPath,
        'error'    => UPLOAD_ERR_OK,
        'size'     => filesize($tmpTestPath)
    ];

    $uploadResult = ImageUploader::uploadAndConvertToWebP($fakeFile, 'articulos', 100, 80);
    @unlink($tmpTestPath);

    if ($uploadResult['success'] && file_exists(UPLOADS_PATH . '/' . $uploadResult['path'])) {
        report("Conversión de imagen a WebP y almacenamiento", true, $uploadResult['path']);
        // Limpiar archivo de prueba
        @unlink(UPLOADS_PATH . '/' . $uploadResult['path']);
    } else {
        report("Conversión de imagen a WebP y almacenamiento", false, $uploadResult['error'] ?? 'Fallo desconocido');
    }
} catch (\Throwable $e) {
    report("Prueba de ImageUploader WebP", false, $e->getMessage());
}

// 6. Auditoría Anti-AI Slop (0 Raw Emojis en Vistas)
echo "\n6. AUDITORÍA VISUAL Y DISEÑO (0 EMOJIS RAW EN VISTAS):\n";
$viewFiles = glob(APP_PATH . '/Views/**/*.php');
$rawEmojiCount = 0;
// Expresión regular para emojis Unicode estándar
$emojiRegex = '/[\x{1F300}-\x{1F5FF}\x{1F600}-\x{1F64F}\x{1F680}-\x{1F6FF}\x{1F700}-\x{1F77F}\x{1F780}-\x{1F7FF}\x{1F800}-\x{1F8FF}\x{1F900}-\x{1F9FF}\x{1FA00}-\x{1FA6F}\x{1FA70}-\x{1FAFF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}]/u';

foreach ($viewFiles as $vf) {
    $content = file_get_contents($vf);
    if (preg_match_all($emojiRegex, $content, $matches)) {
        $rawEmojiCount += count($matches[0]);
    }
}
report("Erradicación de emojis en vistas (100% Material Symbols)", $rawEmojiCount === 0, "Emojis encontrados: " . $rawEmojiCount);

// 7. Prueba del Script Cron
echo "\n7. TAREA CRON DE MANTENIMIENTO:\n";
try {
    $cronExpired = BoostModel::expireOverdue();
    $cronPurged = OtpModel::cleanExpired(24);
    report("Ejecución interna de tareas de mantenimiento Cron", true, "Destacados expirados: {$cronExpired}, OTPs purgados: {$cronPurged}");
} catch (\Throwable $e) {
    report("Ejecución interna de tareas de mantenimiento Cron", false, $e->getMessage());
}

echo "\n====================================================================\n";
echo "   RESUMEN FINAL: " . $passed . " PRUEBAS PASADAS, " . $failed . " FALLIDAS\n";
echo "====================================================================\n";

exit($failed > 0 ? 1 : 0);
