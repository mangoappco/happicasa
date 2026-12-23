<?php
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../app/Core/Autoloader.php';
\App\Core\Autoloader::register();

$pdo = \App\Core\Database::getInstance();
$hasMsgs = $pdo->query("SELECT COUNT(*) FROM chat_mensajes WHERE propuesta_id = 1")->fetchColumn();
if (!$hasMsgs) {
    $pdo->query("INSERT INTO chat_mensajes (propuesta_id, emisor_id, receptor_id, mensaje, tipo_mensaje, leido) VALUES
        (1, 2, 1, '¡Saludos! Me interesa tu Taladro DeWalt. Te ofrezco mi Bicicleta Montañera más una diferencia de RD$ 500 en efectivo para cerrar el trato.', 'texto', 1),
        (1, 1, 2, '¡Hola! Me parece una excelente propuesta. La bicicleta se ve en buen estado.', 'texto', 1),
        (1, 2, 1, 'Perfecto, ¿te parece si nos encontramos en la Zona Segura de Ágora Mall este sábado a las 3:00 PM?', 'texto', 1),
        (1, 1, 2, 'De acuerdo, confirmado en Ágora Mall. Ya tengo el código PIN listo para la entrega.', 'texto', 0)
    ");
}
echo "Messages count: " . $pdo->query("SELECT COUNT(*) FROM chat_mensajes")->fetchColumn() . "\n";
