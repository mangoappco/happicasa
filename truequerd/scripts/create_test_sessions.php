<?php
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../app/Core/Autoloader.php';
\App\Core\Autoloader::register();

$pdo = \App\Core\Database::getInstance();

function createSession(string $sessionId, array $data): void {
    $savePath = session_save_path() ?: 'C:\\xampp\\tmp';
    $filePath = rtrim($savePath, '/\\') . DIRECTORY_SEPARATOR . 'sess_' . $sessionId;
    
    // PHP serialize format for $_SESSION
    $serialized = '';
    foreach ($data as $key => $value) {
        $serialized .= $key . '|' . serialize($value);
    }
    
    file_put_contents($filePath, $serialized);
    echo "Created session file: $filePath\n";
}

// 1. Admin
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE rol = 'admin' LIMIT 1");
$stmt->execute();
$admin = $stmt->fetch(PDO::FETCH_ASSOC);
createSession('admin1234567890123456789012345678', [
    'user' => [
        'id'             => (int)$admin['id'],
        'nombre'         => $admin['nombre'],
        'telefono'       => $admin['telefono'],
        'email'          => $admin['email'] ?? null,
        'rol'            => $admin['rol'],
        'kyc_nivel'      => $admin['kyc_nivel'],
        'kyc_estado'     => $admin['kyc_estado'],
        'provincia_id'   => $admin['provincia_id'] ?? null,
        'municipio_id'   => $admin['municipio_id'] ?? null,
        'avatar'         => $admin['avatar'] ?? null
    ]
]);

// 2. User
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE rol = 'usuario' LIMIT 1");
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
createSession('user12345678901234567890123456788', [
    'user' => [
        'id'             => (int)$user['id'],
        'nombre'         => $user['nombre'],
        'telefono'       => $user['telefono'],
        'email'          => $user['email'] ?? null,
        'rol'            => $user['rol'],
        'kyc_nivel'      => $user['kyc_nivel'],
        'kyc_estado'     => $user['kyc_estado'],
        'provincia_id'   => $user['provincia_id'] ?? null,
        'municipio_id'   => $user['municipio_id'] ?? null,
        'avatar'         => $user['avatar'] ?? null
    ]
]);

// 3. OTP pending
createSession('otp123456789012345678901234567890', [
    'auth_pending_phone' => '+18095550101',
    '_sandbox_otp'       => '849201'
]);

echo "All sessions configured successfully!\n";
