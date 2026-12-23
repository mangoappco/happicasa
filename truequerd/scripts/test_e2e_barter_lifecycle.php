<?php
declare(strict_types=1);

/**
 * TruequeRD - Suite de Pruebas End-to-End (E2E) de Ciclo de Vida del Trueque
 * Prueba los 7 flujos críticos de la plataforma de economía circular.
 */

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../app/Core/Autoloader.php';
\App\Core\Autoloader::register();
require_once __DIR__ . '/../app/Core/helpers.php';

use App\Core\Database;
use App\Models\UserModel;
use App\Models\OtpModel;
use App\Models\PublicationModel;
use App\Models\BarterModel;
use App\Models\ChatModel;
use App\Models\BoostModel;
use App\Models\WalletModel;
use App\Models\AdminModel;

$e2ePassed = 0;
$e2eFailed = 0;

function assertTest(string $flow, string $assertion, bool $condition, string $detail = ''): void {
    global $e2ePassed, $e2eFailed;
    if ($condition) {
        $e2ePassed++;
        echo "  [OK] " . $flow . " :: " . $assertion . ($detail ? " (" . $detail . ")" : "") . "\n";
    } else {
        $e2eFailed++;
        echo "  [FAIL] " . $flow . " :: " . $assertion . " -> " . $detail . "\n";
    }
}

echo "====================================================================\n";
echo "   SUITE DE PRUEBAS END-TO-END (E2E) - CICLO DE VIDA TRUEQUERD      \n";
echo "====================================================================\n\n";

// Limpiar datos de prueba previos si existen
$pdo = Database::getInstance();
$phoneUserA = '8095551111';
$phoneUserB = '8095552222';

$userAOld = UserModel::findByPhone($phoneUserA);
if ($userAOld) {
    $uidA = $userAOld['id'];
    Database::execute("DELETE FROM chat_mensajes WHERE emisor_id = :uid1 OR receptor_id = :uid2", ['uid1' => $uidA, 'uid2' => $uidA]);
    Database::execute("DELETE FROM calificaciones_reputacion WHERE calificador_id = :uid1 OR calificado_id = :uid2", ['uid1' => $uidA, 'uid2' => $uidA]);
    Database::execute("DELETE FROM propuestas_items WHERE propuesta_id IN (SELECT id FROM propuestas_trueque WHERE usuario_proponente_id = :uid1 OR usuario_receptor_id = :uid2)", ['uid1' => $uidA, 'uid2' => $uidA]);
    Database::execute("DELETE FROM propuestas_trueque WHERE usuario_proponente_id = :uid1 OR usuario_receptor_id = :uid2", ['uid1' => $uidA, 'uid2' => $uidA]);
    Database::execute("DELETE FROM solicitudes_destacados WHERE usuario_id = :uid", ['uid' => $uidA]);
    Database::execute("DELETE FROM publicaciones WHERE usuario_id = :uid", ['uid' => $uidA]);
    Database::execute("DELETE FROM wallets WHERE usuario_id = :uid", ['uid' => $uidA]);
    Database::execute("DELETE FROM usuarios_otp WHERE telefono = :tel", ['tel' => $phoneUserA]);
    Database::execute("DELETE FROM usuarios WHERE id = :uid", ['uid' => $uidA]);
}

$userBOld = UserModel::findByPhone($phoneUserB);
if ($userBOld) {
    $uidB = $userBOld['id'];
    Database::execute("DELETE FROM chat_mensajes WHERE emisor_id = :uid1 OR receptor_id = :uid2", ['uid1' => $uidB, 'uid2' => $uidB]);
    Database::execute("DELETE FROM calificaciones_reputacion WHERE calificador_id = :uid1 OR calificado_id = :uid2", ['uid1' => $uidB, 'uid2' => $uidB]);
    Database::execute("DELETE FROM propuestas_items WHERE propuesta_id IN (SELECT id FROM propuestas_trueque WHERE usuario_proponente_id = :uid1 OR usuario_receptor_id = :uid2)", ['uid1' => $uidB, 'uid2' => $uidB]);
    Database::execute("DELETE FROM propuestas_trueque WHERE usuario_proponente_id = :uid1 OR usuario_receptor_id = :uid2", ['uid1' => $uidB, 'uid2' => $uidB]);
    Database::execute("DELETE FROM solicitudes_destacados WHERE usuario_id = :uid", ['uid' => $uidB]);
    Database::execute("DELETE FROM publicaciones WHERE usuario_id = :uid", ['uid' => $uidB]);
    Database::execute("DELETE FROM wallets WHERE usuario_id = :uid", ['uid' => $uidB]);
    Database::execute("DELETE FROM usuarios_otp WHERE telefono = :tel", ['tel' => $phoneUserB]);
    Database::execute("DELETE FROM usuarios WHERE id = :uid", ['uid' => $uidB]);
}

// -------------------------------------------------------------------------
// FLUJO 1: Autenticación WhatsApp OTP & Monedero Comunitario
// -------------------------------------------------------------------------
echo "FLUJO 1: AUTENTICACIÓN OTP WHATSAPP Y REGISTRO AUTOMÁTICO\n";

// 1.1 Solicitar OTP para Usuario A
$otpA = OtpModel::createOtp($phoneUserA);
assertTest("F1.1", "Generación de código OTP de 6 dígitos", strlen($otpA) === 6 && ctype_digit($otpA), "Código: " . $otpA);

// 1.2 Validar OTP
$validA = OtpModel::verifyOtp($phoneUserA, $otpA);
assertTest("F1.2", "Validación exitosa del código OTP", $validA);

// 1.3 Obtener o crear Usuario A
$userIdA = UserModel::createWithPhone($phoneUserA, 'Carlos Dominicano');
$userA = UserModel::findById($userIdA);
assertTest("F1.3", "Creación de usuario con número dominicano", !empty($userA['id']), "ID: " . $userA['id']);

// 1.4 Verificar creación automática de Monedero con 50 Trukes (M5)
$walletA = UserModel::getWallet($userA['id']);
assertTest("F1.4", "Asignación de bono comunitario de bienvenida (50 T$)", (float)$walletA['saldo_trukes'] === 50.00, "Saldo: " . $walletA['saldo_trukes']);

// 1.5 Crear Usuario B para el trueque
$otpB = OtpModel::createOtp($phoneUserB);
OtpModel::verifyOtp($phoneUserB, $otpB);
$userIdB = UserModel::createWithPhone($phoneUserB, 'Ana Santiago');
$userB = UserModel::findById($userIdB);
assertTest("F1.5", "Creación de contraparte de intercambio (Usuario B)", !empty($userB['id']), "ID: " . $userB['id']);


// -------------------------------------------------------------------------
// FLUJO 2: Perfil y Verificación KYC Nivel 2 (Cédula RD)
// -------------------------------------------------------------------------
echo "\nFLUJO 2: GESTIÓN DE PERFIL Y KYC NIVEL 2 CON CÉDULA RD\n";

// 2.1 Actualizar perfil con Provincia y Municipio
$provincia = Database::fetch("SELECT id, nombre FROM provincias LIMIT 1");
$municipio = Database::fetch("SELECT id, nombre FROM municipios WHERE provincia_id = :pid LIMIT 1", ['pid' => $provincia['id']]);

$updatedProfile = UserModel::updateProfile($userA['id'], [
    'nombre' => 'Carlos Truequero RD',
    'provincia_id' => $provincia['id'],
    'municipio_id' => $municipio['id'],
    'direccion_referencia' => 'Ensanche La Fe, cerca del estadio',
    'bio' => 'Apasionado del reciclaje, carpintería y herramientas en RD.'
]);
assertTest("F2.1", "Actualización de perfil y geolocalización RD", $updatedProfile, $provincia['nombre'] . " / " . $municipio['nombre']);

// 2.2 Enviar Cédula para KYC Nivel 2
$kycSubmitted = UserModel::submitKyc($userA['id'], '001-1234567-8', 'kyc/test_frontal.webp', 'kyc/test_reverso.webp');
assertTest("F2.2", "Envío de solicitud KYC con Cédula", $kycSubmitted);

// 2.3 Como Admin, aprobar la Cédula
$adminUser = UserModel::findByPhone('+18095550000');
assertTest("F2.3", "Identificación de cuenta Administrador Génesis", !empty($adminUser['id']));

$kycApproved = AdminModel::approveKyc($userA['id'], $adminUser['id']);
$userARefreshed = UserModel::findById($userA['id']);
assertTest("F2.4", "Aprobación de KYC a Nivel 2 (Cédula Verificada)", 
    $kycApproved && $userARefreshed['kyc_nivel'] === 'nivel_2_identidad' && $userARefreshed['kyc_estado'] === 'aprobado',
    "Nivel: " . $userARefreshed['kyc_nivel'] . " | Confianza: " . $userARefreshed['reputacion_puntos'] . " pts"
);


// -------------------------------------------------------------------------
// FLUJO 3: Publicación de Bienes y Talentos (Fase 1)
// -------------------------------------------------------------------------
echo "\nFLUJO 3: PUBLICACIÓN DE BIEN FÍSICO Y TALENTO LOCAL\n";

// 3.1 Usuario A publica un Bien
$catBien = Database::fetch("SELECT id, nombre FROM categorias WHERE tipo_permitido IN ('bien', 'ambos') LIMIT 1");
$pubIdA = PublicationModel::create([
    'usuario_id' => $userA['id'],
    'categoria_id' => $catBien['id'],
    'tipo' => 'bien',
    'titulo' => 'Taladro Percutor DeWalt 20V Profesional',
    'descripcion' => 'Taladro en excelente estado, incluye cargador rápido y 2 baterías.',
    'imagen_principal' => 'articulos/test_dewalt.webp',
    'galeria_imagenes' => json_encode([]),
    'estado_bien' => 'buen_estado',
    'que_busco_a_cambio' => 'Bicicleta montañera o herramientas de mano',
    'valor_estimado_rd' => 3500.00,
    'valor_estimado_trukes' => 70.00,
    'peso_estimado_kg' => 2.5,
    'permite_trueque_mixto' => 1,
    'provincia_id' => $provincia['id'],
    'municipio_id' => $municipio['id'],
    'disponible_hoy' => 0
]);
assertTest("F3.1", "Publicación de Bien físico por Usuario A", $pubIdA > 0, "ID Pub: " . $pubIdA);

// 3.2 Usuario B publica un Talento
$catTalento = Database::fetch("SELECT id, nombre FROM categorias WHERE tipo_permitido IN ('talento', 'ambos') LIMIT 1");
$pubIdB = PublicationModel::create([
    'usuario_id' => $userB['id'],
    'categoria_id' => $catTalento['id'],
    'tipo' => 'talento',
    'titulo' => 'Clases de Guitarra Clásica y Acústica',
    'descripcion' => 'Paquete de 4 clases presenciales o por videollamada para principiantes.',
    'imagen_principal' => 'articulos/test_guitarra.webp',
    'galeria_imagenes' => json_encode([]),
    'estado_bien' => 'nuevo',
    'que_busco_a_cambio' => 'Herramientas de bricolaje o taladro',
    'valor_estimado_rd' => 3000.00,
    'valor_estimado_trukes' => 60.00,
    'peso_estimado_kg' => 0.0,
    'permite_trueque_mixto' => 1,
    'provincia_id' => $provincia['id'],
    'municipio_id' => $municipio['id'],
    'disponible_hoy' => 0
]);
assertTest("F3.2", "Publicación de Talento/Servicio por Usuario B", $pubIdB > 0, "ID Pub: " . $pubIdB);


// -------------------------------------------------------------------------
// FLUJO 4: Búsqueda y Filtrado en Catálogo Comunitario
// -------------------------------------------------------------------------
echo "\nFLUJO 4: BÚSQUEDA Y FILTRADO EN CATÁLOGO\n";

$catalogoTodos = PublicationModel::search([]);
assertTest("F4.1", "Listado general de catálogo", count($catalogoTodos) >= 2);

$catalogoSearch = PublicationModel::search(['q' => 'DeWalt']);
assertTest("F4.2", "Búsqueda por palabra clave ('DeWalt')", count($catalogoSearch) >= 1 && str_contains($catalogoSearch[0]['titulo'], 'DeWalt'));

$catalogoProvincia = PublicationModel::search(['provincia_id' => $provincia['id']]);
assertTest("F4.3", "Filtrado por provincia RD", count($catalogoProvincia) >= 2);

$catalogoTalentos = PublicationModel::search(['tipo' => 'talento']);
assertTest("F4.4", "Filtrado exclusivo por Talentos", count($catalogoTalentos) >= 1 && $catalogoTalentos[0]['tipo'] === 'talento');


// -------------------------------------------------------------------------
// FLUJO 5: Negociación, Propuesta Mixta y Chat en Tiempo Real
// -------------------------------------------------------------------------
echo "\nFLUJO 5: PROPUESTA DE TRUEQUE MIXTO (+RD$) Y CHAT EN VIVO\n";

// 5.1 Usuario B propone a Usuario A su Talento + RD$ 500 por el Taladro
$proposalId = BarterModel::createProposal([
    'usuario_proponente_id' => $userB['id'],
    'usuario_receptor_id'   => $userA['id'],
    'publicacion_objetivo_id' => $pubIdA,
    'tipo_propuesta' => 'mixto',
    'monto_diferencia_rd' => 500.00,
    'quien_paga_diferencia' => 'proponente',
    'mensaje_inicial' => 'Hola Carlos, me interesa tu taladro. Te ofrezco mis clases de guitarra y te compenso con RD$ 500.'
], [$pubIdB]);
assertTest("F5.1", "Creación de propuesta de trueque mixto", $proposalId > 0, "Propuesta ID: " . $proposalId);

$proposal = BarterModel::getProposalById($proposalId);
assertTest("F5.2", "Generación de código único de propuesta", str_starts_with($proposal['codigo_propuesta'], 'TRQ-'), "Código: " . $proposal['codigo_propuesta']);

// 5.3 Enviar mensajes de chat en la negociación
$msg1 = ChatModel::sendMessage($proposalId, $userA['id'], $userB['id'], '¡Hola Ana! Me parece excelente la propuesta. ¿En qué zona nos vemos?');
$msg2 = ChatModel::sendMessage($proposalId, $userB['id'], $userA['id'], '¿Te queda bien la estación del metro o en Sambil?');
assertTest("F5.3", "Envío de mensajes bidireccionales en el chat", $msg1 > 0 && $msg2 > 0);

$chatMessages = ChatModel::getMessages($proposalId, 0);
assertTest("F5.4", "Recuperación de hilo de mensajes para polling", count($chatMessages) >= 3);


// -------------------------------------------------------------------------
// FLUJO 6: Aceptación, Zona Segura RD y Cierre con PIN de Entrega
// -------------------------------------------------------------------------
echo "\nFLUJO 6: ZONA SEGURA RD Y CIERRE PRESENCIAL CON PIN\n";

// 6.1 Usuario A acepta la propuesta
$accepted = BarterModel::acceptProposal($proposalId, $userA['id']);
assertTest("F6.1", "Aceptación formal de la propuesta de trueque", $accepted);

// 6.2 Asignar punto de encuentro seguro
$zona = Database::fetch("SELECT id, nombre, direccion FROM zonas_seguras LIMIT 1");
$zonaSet = BarterModel::setSafeZone($proposalId, (int)$zona['id'], $userA['id']);
assertTest("F6.2", "Asignación de Zona Segura de intercambio en RD", $zonaSet, $zona['nombre']);

// 6.3 Generación del PIN de entrega de 6 dígitos
$proposalWithPin = BarterModel::getProposalById($proposalId);
$pin = $proposalWithPin['pin_cierre'];
assertTest("F6.3", "Generación de PIN seguro de entrega", strlen($pin) === 6 && ctype_digit($pin), "PIN: " . $pin);

// 6.4 Validar PIN para completar el trueque presencial
$pinResult = BarterModel::validatePin($proposalId, $pin, $userB['id']);
assertTest("F6.4", "Validación presencial del PIN y cierre del trueque", !empty($pinResult['success']) && $pinResult['success']);

$proposalFinal = BarterModel::getProposalById($proposalId);
assertTest("F6.5", "Verificación de estado 'completada'", $proposalFinal['estado'] === 'completada');

// 6.5 Calificación de confianza post-trueque (+25 reputación)
$reviewed = BarterModel::submitReview([
    'propuesta_id' => $proposalId,
    'calificador_id' => $userA['id'],
    'calificado_id' => $userB['id'],
    'puntuacion' => 5,
    'puntualidad' => 5,
    'veracidad_producto' => 5,
    'comentario' => 'Excelente trato, muy puntual en la entrega.'
]);
assertTest("F6.6", "Registro de calificación y reputación comunitaria", $reviewed);


// -------------------------------------------------------------------------
// FLUJO 7: Monetización M2 - Impulsor "Disponible Hoy"
// -------------------------------------------------------------------------
echo "\nFLUJO 7: MONETIZACIÓN M2 (IMPULSOR 'DISPONIBLE HOY')\n";

// 7.1 Usuario A solicita destacar su publicación por 7 días
$boostId = BoostModel::createRequest([
    'publicacion_id' => $pubIdA,
    'usuario_id' => $userA['id'],
    'dias_duracion' => 7,
    'monto_rd' => 300.00,
    'metodo_pago' => 'transferencia_bancaria',
    'referencia_pago' => 'BPD-REF-894721',
    'comprobante_imagen' => 'comprobantes/test_comprobante.webp'
]);
assertTest("F7.1", "Solicitud de paquete M2 'Disponible Hoy' (7 Días)", $boostId > 0, "Boost ID: " . $boostId);

// 7.2 Como Admin, aprobar el impulso tras validar la transferencia
$approvedBoost = BoostModel::approve($boostId, $adminUser['id'], 'Transferencia Banco Popular confirmada.');
$pubAfterBoost = PublicationModel::findById($pubIdA);
assertTest("F7.2", "Aprobación por Admin y activación de 'Disponible Hoy'", 
    $approvedBoost && (int)$pubAfterBoost['disponible_hoy'] === 1,
    "Vence: " . ($pubAfterBoost['destacada_hasta'] ?? 'N/A')
);

// -------------------------------------------------------------------------
// RESUMEN GENERAL E2E
// -------------------------------------------------------------------------
echo "\n====================================================================\n";
echo "   RESUMEN SUITE E2E: " . $e2ePassed . " PRUEBAS PASADAS, " . $e2eFailed . " FALLIDAS\n";
echo "====================================================================\n";

if ($e2eFailed > 0) {
    exit(1);
}
exit(0);
