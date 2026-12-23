<?php
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../app/Core/Autoloader.php';
\App\Core\Autoloader::register();

$pdo = \App\Core\Database::getInstance();
$stmt = $pdo->query("SELECT * FROM usuarios LIMIT 10");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($users, JSON_PRETTY_PRINT);
