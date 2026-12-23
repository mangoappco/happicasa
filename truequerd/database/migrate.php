<?php
declare(strict_types=1);

/**
 * TruequeRD - Migrador y Sembrador de Base de Datos
 * Ejecutable vía CLI: php database/migrate.php
 */

require_once __DIR__ . '/../config/env.php';

echo "\n=======================================================\n";
echo "   TruequeRD - Instalador / Migrador de Base de Datos  \n";
echo "=======================================================\n";
echo "Host: " . DB_HOST . ":" . DB_PORT . "\n";
echo "Base de Datos: " . DB_NAME . "\n";
echo "Usuario: " . DB_USER . "\n\n";

try {
    // Conexión al servidor sin especificar base de datos inicial para poder crearla
    $dsn = sprintf('mysql:host=%s;port=%d;charset=%s', DB_HOST, DB_PORT, DB_CHARSET);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    echo "[OK] Conexión establecida con MySQL/MariaDB en " . DB_HOST . ".\n";
} catch (PDOException $e) {
    echo "[ERROR] No se pudo conectar a la base de datos: " . $e->getMessage() . "\n";
    echo "Asegúrate de que Apache y MySQL estén activos en el Panel de Control de XAMPP.\n\n";
    exit(1);
}

// 1. Ejecutar schema.sql
$schemaFile = __DIR__ . '/schema.sql';
if (!file_exists($schemaFile)) {
    echo "[ERROR] No se encontró el archivo $schemaFile\n";
    exit(1);
}

echo "\n[1/2] Aplicando estructura de tablas (schema.sql)...\n";
$schemaSql = file_get_contents($schemaFile);
try {
    $pdo->exec($schemaSql);
    echo "[OK] Estructura de base de datos creada exitosamente.\n";
} catch (PDOException $e) {
    echo "[ERROR] Fallo al ejecutar schema.sql: " . $e->getMessage() . "\n";
    exit(1);
}

// 2. Ejecutar seeds_rd.sql
$seedsFile = __DIR__ . '/seeds_rd.sql';
if (!file_exists($seedsFile)) {
    echo "[ERROR] No se encontró el archivo $seedsFile\n";
    exit(1);
}

echo "\n[2/2] Sembrando datos geográficos de RD y categorías (seeds_rd.sql)...\n";
$seedsSql = file_get_contents($seedsFile);
try {
    $pdo->exec($seedsSql);
    echo "[OK] Datos maestros sembrados exitosamente.\n";
} catch (PDOException $e) {
    echo "[ERROR] Fallo al ejecutar seeds_rd.sql: " . $e->getMessage() . "\n";
    exit(1);
}

// Resumen de verificación
$pdo->exec('USE `' . DB_NAME . '`');
$stmt = $pdo->query('SHOW TABLES');
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo "\n-------------------------------------------------------\n";
echo "   RESUMEN DE INSTALACIÓN EXITOSA\n";
echo "-------------------------------------------------------\n";
echo "Total de tablas creadas: " . count($tables) . "\n";
foreach ($tables as $t) {
    $count = $pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
    echo " - " . str_pad($t, 28) . ": " . str_pad((string)$count, 4, ' ', STR_PAD_LEFT) . " registros\n";
}

echo "\nInstalación completada. Puedes acceder a http://localhost/proyectos/truequerd\n\n";
