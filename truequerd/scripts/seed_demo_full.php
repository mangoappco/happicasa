<?php
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../app/Core/Autoloader.php';
\App\Core\Autoloader::register();

$pdo = \App\Core\Database::getInstance();

echo "Seeding comprehensive demo data for views...\n";

// 1. Agregar publicación para el admin (id 1)
$checkPub = $pdo->query("SELECT id FROM publicaciones WHERE id = 2")->fetch();
if (!$checkPub) {
    $stmt = $pdo->prepare("INSERT INTO publicaciones (
        id, usuario_id, categoria_id, tipo, titulo, slug, descripcion,
        valor_estimado_rd, permite_trueque_mixto, que_busco_a_cambio,
        estado_bien, provincia_id, municipio_id,
        disponible_hoy, visualizaciones, estado
    ) VALUES (
        2, 1, 3, 'bien', 'Taladro Percutor DeWalt 20V MAX', 'taladro-percutor-dewalt-20v-max',
        'Taladro inalámbrico DeWalt 20V MAX con batería de litio, cargador rápido y maletín original. Perfecto estado funcional, listo para intercambio.',
        4500.00, 1, 'Bicicleta montañera, herramientas de carpintería o tablet',
        'usado_como_nuevo', 1, 1,
        1, 48, 'activa'
    )");
    $stmt->execute();
    echo "Inserted publication #2 (Taladro Percutor)\n";
}

// 2. Agregar publicación talento
$checkPub3 = $pdo->query("SELECT id FROM publicaciones WHERE id = 3")->fetch();
if (!$checkPub3) {
    $stmt = $pdo->prepare("INSERT INTO publicaciones (
        id, usuario_id, categoria_id, tipo, titulo, slug, descripcion,
        valor_estimado_rd, que_busco_a_cambio,
        provincia_id, municipio_id, estado
    ) VALUES (
        3, 2, 7, 'talento', 'Clases Personalizadas de Inglés y Conversación', 'clases-personalizadas-de-ingles-y-conversacion',
        'Ofrezco 10 horas de clases de inglés técnico o conversación fluida nivel intermedio/avanzado. Modalidad virtual o presencial.',
        3500.00, 'Diseño gráfico, mantenimiento de aire acondicionado o libros de programación',
        15, 55, 'activa'
    )");
    $stmt->execute();
    echo "Inserted publication #3 (Clases de Inglés)\n";
}

// 3. Crear propuesta de trueque (ID 1)
$checkProp = $pdo->query("SELECT id FROM propuestas_trueque WHERE id = 1")->fetch();
if (!$checkProp) {
    $stmt = $pdo->prepare("INSERT INTO propuestas_trueque (
        id, codigo_propuesta, publicacion_objetivo_id, usuario_proponente_id,
        usuario_receptor_id, tipo_propuesta, monto_diferencia_rd, quien_paga_diferencia,
        mensaje_inicial, estado, zona_segura_id, pin_cierre, qr_token
    ) VALUES (
        1, 'TRK-2026-0042', 2, 2, 1, 'mixto', 500.00, 'proponente',
        '¡Saludos! Me interesa tu Taladro DeWalt. Te ofrezco mi Bicicleta Montañera más una diferencia de RD$ 500 en efectivo para cerrar el trato.',
        'en_negociacion', 1, '749201', 'trq_qr_894372984712039487120398'
    )");
    $stmt->execute();

    // Asociar item ofrecido
    $pdo->query("INSERT IGNORE INTO propuestas_items (propuesta_id, publicacion_ofrecida_id) VALUES (1, 1)");

    // Chat messages
    $pdo->query("INSERT INTO chat_mensajes (propuesta_id, remitente_id, mensaje, leido) VALUES
        (1, 2, '¡Saludos! Me interesa tu Taladro DeWalt. Te ofrezco mi Bicicleta Montañera más una diferencia de RD$ 500 en efectivo para cerrar el trato.', 1),
        (1, 1, '¡Hola! Me parece una excelente propuesta. La bicicleta se ve en buen estado.', 1),
        (1, 2, 'Perfecto, ¿te parece si nos encontramos en la Zona Segura de Ágora Mall este sábado a las 3:00 PM?', 1),
        (1, 1, 'De acuerdo, confirmado en Ágora Mall. Ya tengo el código PIN listo para la entrega.', 0)
    ");
    echo "Inserted Barter Proposal #1 with Chat Messages\n";
}

// 4. Asegurar una solicitud de KYC pendiente para revisión admin
$checkKyc = $pdo->query("SELECT id FROM usuarios WHERE kyc_estado = 'en_revision'")->fetch();
if (!$checkKyc) {
    $pdo->query("UPDATE usuarios SET 
        kyc_estado = 'en_revision',
        cedula_numero = '001-1849204-3',
        kyc_motivo_rechazo = NULL
    WHERE id = 2");
    echo "Updated User 2 with pending KYC for admin review\n";
}

// 5. Agregar un banner publicitario
$checkBanner = $pdo->query("SELECT id FROM banners_publicidad WHERE id = 1")->fetch();
if (!$checkBanner) {
    $pdo->query("INSERT INTO banners_publicidad (
        id, anunciante_nombre, titulo, enlace_url, posicion, activo, fecha_inicio, fecha_fin, impresiones, clicks
    ) VALUES (
        1, 'Ferretería Bellón RD', 'Descuentos Exclusivos en Herramientas y Construcción', 'https://bellon.com.do', 'top_catalogo', 1, '2026-11-01', '2026-12-31', 1420, 89
    )");
    echo "Inserted Banner #1\n";
}

// 6. Agregar solicitud de destacado
$checkBoost = $pdo->query("SELECT id FROM solicitudes_destacados WHERE id = 1")->fetch();
if (!$checkBoost) {
    $pdo->query("INSERT INTO solicitudes_destacados (
        id, publicacion_id, usuario_id, dias_duracion, monto_rd, metodo_pago, referencia_pago, estado
    ) VALUES (
        1, 1, 2, 7, 350.00, 'transferencia_bancaria', 'BPD-REF-894210', 'pendiente'
    )");
    echo "Inserted Solicitud Destacado #1\n";
}

echo "All demo seeds applied successfully!\n";
