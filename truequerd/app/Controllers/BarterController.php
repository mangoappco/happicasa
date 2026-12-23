<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\BarterModel;
use App\Models\ChatModel;
use App\Models\GeoModel;
use App\Models\PublicationModel;
use App\Models\ShipmentModel;
use App\Models\WalletModel;
use App\Services\ImageUploader;
use App\Services\PrivateDocumentUploader;

/**
 * Controlador del Motor de Propuestas, Chat en Tiempo Real, Zonas Seguras RD y Cierre PIN/QR
 */
class BarterController extends Controller
{
    public function create(mixed $targetPubId): void
    {
        $this->requireAuth();
        $userId = (int)$this->userId();
        $targetId = (int)$targetPubId;

        $target = PublicationModel::findById($targetId);
        if (!$target || $target['estado'] !== 'activa') {
            Session::setFlash('error', 'La publicación no está disponible para trueque.');
            $this->redirect('catalogo');
        }

        if ((int)$target['usuario_id'] === $userId) {
            Session::setFlash('error', 'No puedes proponer un trueque a tu propia publicación.');
            $this->redirect('publicacion/' . $target['slug']);
        }

        // Obtener publicaciones activas y wallet del usuario proponente
        $myItems = PublicationModel::getUserPublications($userId);
        $wallet = WalletModel::getOrCreateWallet($userId);

        $this->render('barter.create', [
            'title'   => 'Proponer Trueque - TruequeRD',
            'target'  => $target,
            'myItems' => $myItems,
            'wallet'  => $wallet
        ]);
    }

    public function store(mixed $targetPubId): void
    {
        $this->requireAuth();

        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$this->userId();
        $targetId = (int)$targetPubId;

        $target = PublicationModel::findById($targetId);
        if (!$target || (int)$target['usuario_id'] === $userId) {
            $this->redirect('catalogo');
        }

        $tipoPropuesta = (string)$this->request->input('tipo_propuesta', '100_trueque');
        $montoRd = (float)$this->request->input('monto_diferencia_rd', 0.0);
        $montoTrukes = (float)$this->request->input('monto_trukes', 0.0);
        $quienPaga = (string)$this->request->input('quien_paga_diferencia', 'ninguno');
        $mensaje = trim((string)$this->request->input('mensaje_inicial', ''));
        $offeredIds = (array)$this->request->input('items_ofrecidos', []);

        $esAporteGratuito = in_array($target['tipo'] ?? 'bien', ['donacion', 'voluntariado'], true);

        if (empty($mensaje)) {
            $mensaje = $esAporteGratuito
                ? '¡Hola! Me interesa coordinar esta donación o voluntariado.'
                : '¡Hola! Me interesa tu publicación y te propongo este trueque.';
        }

        if (!$esAporteGratuito && empty($offeredIds) && $tipoPropuesta === '100_trueque') {
            Session::setFlash('error', 'Debes seleccionar al menos un bien o talento propio para ofrecer a cambio.');
            $this->redirect('trueque/proponer/' . $targetId);
            return;
        }

        if ($tipoPropuesta === 'trukes' && $montoTrukes <= 0) {
            Session::setFlash('error', 'Ingresa una cantidad válida de Coins mayor que 0.');
            $this->redirect('trueque/proponer/' . $targetId);
            return;
        }

        $estadoPago = 'no_aplica';
        $refPago = trim((string)$this->request->input('referencia_pago', ''));
        $compPath = null;
        if ($tipoPropuesta === 'mixto') {
            if ($montoRd <= 0) {
                Session::setFlash('error', 'En un trueque mixto debes indicar el monto en RD$.');
                $this->redirect('trueque/proponer/' . $targetId);
                return;
            }
            $compFile = $this->request->file('comprobante_pago');
            if ($compFile && ($compFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                $up = PrivateDocumentUploader::upload($compFile, 'comprobantes');
                if (!$up['success']) {
                    Session::setFlash('error', 'Error en comprobante de pago: ' . ($up['error'] ?? ''));
                    $this->redirect('trueque/proponer/' . $targetId);
                    return;
                }
                $compPath = $up['path'];
            }
            if ($refPago === '' && $compPath === null) {
                Session::setFlash('error', 'Para solicitar un trueque mixto debes adjuntar el pago previo (referencia o comprobante) sujeto a confirmación del dueño.');
                $this->redirect('trueque/proponer/' . $targetId);
                return;
            }
            $estadoPago = 'prepagado_pendiente_confirmacion';
        }

        try {
            $proposalId = BarterModel::createProposal([
                'publicacion_objetivo_id' => $targetId,
                'usuario_proponente_id'   => $userId,
                'usuario_receptor_id'     => (int)$target['usuario_id'],
                'tipo_propuesta'          => $tipoPropuesta,
                'monto_diferencia_rd'     => $montoRd,
                'monto_trukes'            => ($tipoPropuesta === 'trukes') ? $montoTrukes : 0.00,
                'quien_paga_diferencia'   => $quienPaga,
                'estado_pago'             => $estadoPago,
                'referencia_pago'         => $refPago !== '' ? $refPago : null,
                'comprobante_pago'        => $compPath,
                'mensaje_inicial'         => $mensaje
            ], $offeredIds);

            Session::setFlash('success', '¡Propuesta de trueque enviada! Ahora puedes coordinar los detalles en el chat.');
            $this->redirect('trueque/chat/' . $proposalId);
        } catch (\Throwable $e) {
            Session::setFlash('error', $e->getMessage());
            $this->redirect('trueque/proponer/' . $targetId);
        }
    }

    public function myBarters(): void
    {
        $this->requireAuth();
        $userId = (int)$this->userId();
        $proposals = BarterModel::getUserProposals($userId);

        $this->render('barter.index', [
            'title'     => 'Mis Negociaciones y Trueques - TruequeRD',
            'proposals' => $proposals,
            'userId'    => $userId
        ]);
    }

    public function chat(mixed $proposalId): void
    {
        $this->requireAuth();
        $userId = (int)$this->userId();
        $pid = (int)$proposalId;

        $proposal = BarterModel::getProposalById($pid);
        if (!$proposal) {
            Session::setFlash('error', 'La propuesta de trueque no existe.');
            $this->redirect('mis-trueques');
        }

        $isProposer = ((int)$proposal['usuario_proponente_id'] === $userId);
        $isReceiver = ((int)$proposal['usuario_receptor_id'] === $userId);

        if (!$isProposer && !$isReceiver) {
            Session::setFlash('error', 'No tienes permiso para acceder a esta negociación.');
            $this->redirect('mis-trueques');
        }

        $chatUnlocked = BarterModel::isChatUnlocked($proposal);

        // Marcar mensajes como leídos y obtener historial solo si chat desbloqueado
        $messages = [];
        if ($chatUnlocked) {
            ChatModel::markAsRead($pid, $userId);
            $messages = ChatModel::getMessages($pid);
        }

        // Obtener Zonas Seguras de la provincia del ítem
        $zonasSeguras = GeoModel::getZonasSeguras((int)$proposal['target_provincia_id']);

        // Comprobar si ya calificó
        $hasReviewed = BarterModel::hasUserReviewed($pid, $userId);

        // Envíos interprovinciales (Fase 2 - M4)
        $shipments = ShipmentModel::getByProposalId($pid);
        $empresasTransporte = ShipmentModel::getEmpresasRD();

        $this->render('barter.chat', [
            'title'              => 'Negociación Trueque #' . $proposal['codigo_propuesta'] . ' - TruequeRD',
            'proposal'           => $proposal,
            'messages'           => $messages,
            'chatUnlocked'       => $chatUnlocked,
            'zonasSeguras'       => $zonasSeguras,
            'shipments'          => $shipments,
            'empresasTransporte' => $empresasTransporte,
            'userId'             => $userId,
            'isProposer'         => $isProposer,
            'isReceiver'         => $isReceiver,
            'hasReviewed'        => $hasReviewed
        ]);
    }

    public function apiGetMessages(mixed $proposalId): void
    {
        $this->requireAuth();
        $pid = (int)$proposalId;
        $userId = (int)$this->userId();

        $proposal = BarterModel::getProposalById($pid);
        if (!$proposal || ((int)$proposal['usuario_proponente_id'] !== $userId && (int)$proposal['usuario_receptor_id'] !== $userId)) {
            $this->json(['error' => 'No autorizado'], 403);
        }
        if (!BarterModel::isChatUnlocked($proposal)) {
            $this->json(['success' => true, 'messages' => [], 'locked' => true, 'status' => $proposal['estado']]);
        }

        $afterId = (int)$this->request->input('after_id', 0);
        $messages = ChatModel::getMessages($pid, $afterId);
        ChatModel::markAsRead($pid, $userId);

        $this->json([
            'success'  => true,
            'messages' => $messages,
            'status'   => $proposal['estado']
        ]);
    }

    public function apiSendMessage(mixed $proposalId): void
    {
        $this->requireAuth();
        $pid = (int)$proposalId;
        $userId = (int)$this->userId();

        $proposal = BarterModel::getProposalById($pid);
        if (!$proposal || ((int)$proposal['usuario_proponente_id'] !== $userId && (int)$proposal['usuario_receptor_id'] !== $userId)) {
            $this->json(['error' => 'No autorizado'], 403);
        }
        if (!BarterModel::isChatUnlocked($proposal)) {
            $this->json(['error' => 'Chat bloqueado hasta registrar pago previo sujeto a confirmación.'], 403);
        }

        $mensaje = trim((string)$this->request->input('mensaje', ''));
        if (empty($mensaje)) {
            $this->json(['error' => 'El mensaje no puede estar vacío'], 400);
        }

        $partnerId = ((int)$proposal['usuario_proponente_id'] === $userId) 
            ? (int)$proposal['usuario_receptor_id'] 
            : (int)$proposal['usuario_proponente_id'];

        $msgId = ChatModel::sendMessage($pid, $userId, $partnerId, $mensaje, 'texto');

        $this->json([
            'success'    => true,
            'message_id' => $msgId
        ]);
    }

    public function accept(mixed $proposalId): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) return;

        $pid = (int)$proposalId;
        $userId = (int)$this->userId();

        if (BarterModel::acceptProposal($pid, $userId)) {
            Session::setFlash('success', '¡Has aceptado la propuesta de trueque! Selecciona un punto seguro de encuentro.');
        } else {
            Session::setFlash('error', 'No se pudo aceptar la propuesta.');
        }

        $this->redirect('trueque/chat/' . $pid);
    }

    public function reject(mixed $proposalId): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) return;

        $pid = (int)$proposalId;
        $userId = (int)$this->userId();

        if (BarterModel::rejectProposal($pid, $userId)) {
            Session::setFlash('info', 'Has rechazado la propuesta de trueque.');
        } else {
            Session::setFlash('error', 'No se pudo rechazar la propuesta.');
        }

        $this->redirect('trueque/chat/' . $pid);
    }

    public function setZone(mixed $proposalId): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) return;

        $pid = (int)$proposalId;
        $userId = (int)$this->userId();
        $zoneId = (int)$this->request->input('zona_segura_id', 0);

        if ($zoneId > 0 && BarterModel::setSafeZone($pid, $zoneId, $userId)) {
            Session::setFlash('success', 'Punto de encuentro seguro acordado y publicado en el chat.');
        } else {
            Session::setFlash('error', 'Debes seleccionar una Zona Segura válida.');
        }

        $this->redirect('trueque/chat/' . $pid);
    }

    public function validatePin(mixed $proposalId): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) return;

        $pid = (int)$proposalId;
        $userId = (int)$this->userId();
        $pin = (string)$this->request->input('pin_cierre', '');

        $result = BarterModel::validatePin($pid, $pin, $userId);

        if ($result['success']) {
            Session::setFlash('success', $result['message']);
        } else {
            Session::setFlash('error', $result['error']);
        }

        $this->redirect('trueque/chat/' . $pid);
    }

    public function review(mixed $proposalId): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) return;

        $pid = (int)$proposalId;
        $userId = (int)$this->userId();

        $proposal = BarterModel::getProposalById($pid);
        if (!$proposal || $proposal['estado'] !== 'completada') {
            Session::setFlash('error', 'Solo puedes calificar un trueque que haya sido completado.');
            $this->redirect('trueque/chat/' . $pid);
        }

        $partnerId = ((int)$proposal['usuario_proponente_id'] === $userId) 
            ? (int)$proposal['usuario_receptor_id'] 
            : (int)$proposal['usuario_proponente_id'];

        $puntuacion = (int)$this->request->input('puntuacion', 5);
        $puntualidad = (int)$this->request->input('puntualidad', 5);
        $veracidad = (int)$this->request->input('veracidad_producto', 5);
        $talento = (int)$this->request->input('talento_validado', 0);
        $comentario = trim((string)$this->request->input('comentario', ''));

        $saved = BarterModel::submitReview([
            'propuesta_id'       => $pid,
            'calificador_id'     => $userId,
            'calificado_id'      => $partnerId,
            'puntuacion'         => min(max($puntuacion, 1), 5),
            'puntualidad'        => min(max($puntualidad, 1), 5),
            'veracidad_producto' => min(max($veracidad, 1), 5),
            'talento_validado'   => $talento,
            'comentario'         => $comentario
        ]);

        if ($saved) {
            Session::setFlash('success', '¡Gracias por calificar! Has sumado puntos de confianza a la comunidad.');
        } else {
            Session::setFlash('info', 'Ya habías calificado esta transacción.');
        }

        $this->redirect('trueque/chat/' . $pid);
    }

    /**
     * Registra una guía de envío interprovincial (Fase 2 - M4)
     */
    public function registerShipment(mixed $proposalId): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) return;

        $pid = (int)$proposalId;
        $userId = (int)$this->userId();
        $proposal = BarterModel::getProposalById($pid);

        if (!$proposal || ((int)$proposal['usuario_proponente_id'] !== $userId && (int)$proposal['usuario_receptor_id'] !== $userId)) {
            Session::setFlash('error', 'No tienes permiso para registrar envíos en este trueque.');
            $this->redirect('mis-trueques');
            return;
        }

        if ($proposal['estado'] !== 'aceptada') {
            Session::setFlash('error', 'El trueque debe estar aceptado para registrar una guía de envío.');
            $this->redirect('trueque/chat/' . $pid);
            return;
        }

        $empresa = trim((string)$this->request->input('empresa_transporte', 'caribe_tours'));
        $guia = trim((string)$this->request->input('numero_guia', ''));
        $origen = trim((string)$this->request->input('sucursal_origen', ''));
        $destino = trim((string)$this->request->input('sucursal_destino', ''));
        $costo = (float)$this->request->input('costo_envio_rd', 0);
        $quienPaga = (string)$this->request->input('quien_paga_envio', 'destinatario');
        $observaciones = trim((string)$this->request->input('observaciones', ''));

        if (empty($guia) || empty($origen) || empty($destino)) {
            Session::setFlash('error', 'Completa el número de guía, la sucursal de origen y la sucursal de destino.');
            $this->redirect('trueque/chat/' . $pid);
            return;
        }

        if (!array_key_exists($empresa, ShipmentModel::EMPRESAS_RD)) {
            $empresa = 'otro';
        }

        $fotoPath = null;
        if (isset($_FILES['foto_comprobante_guia']) && $_FILES['foto_comprobante_guia']['error'] === UPLOAD_ERR_OK) {
            $upload = ImageUploader::uploadAndConvertToWebP($_FILES['foto_comprobante_guia'], 'comprobantes', 1000);
            if ($upload['success']) {
                $fotoPath = $upload['path'];
            }
        }

        $partnerId = ((int)$proposal['usuario_proponente_id'] === $userId)
            ? (int)$proposal['usuario_receptor_id']
            : (int)$proposal['usuario_proponente_id'];

        $shipmentId = ShipmentModel::create([
            'propuesta_id'          => $pid,
            'empresa_transporte'    => $empresa,
            'numero_guia'           => $guia,
            'sucursal_origen'       => $origen,
            'sucursal_destino'      => $destino,
            'remitente_id'          => $userId,
            'destinatario_id'       => $partnerId,
            'costo_envio_rd'        => $costo > 0 ? $costo : null,
            'quien_paga_envio'      => in_array($quienPaga, ['remitente', 'destinatario', 'mitad_y_mitad'], true) ? $quienPaga : 'destinatario',
            'foto_comprobante_guia' => $fotoPath,
            'observaciones'         => $observaciones
        ]);

        if ($shipmentId > 0) {
            $empresaLabel = ShipmentModel::getEmpresaLabel($empresa);
            ChatModel::sendMessage(
                $pid,
                $userId,
                $partnerId,
                "Envío interprovincial registrado vía {$empresaLabel}. Guía #{$guia} ({$origen} -> {$destino}).",
                'sistema'
            );
            Session::setFlash('success', 'Guía de envío interprovincial registrada y notificada en el chat.');
        } else {
            Session::setFlash('error', 'No se pudo registrar la guía de envío.');
        }

        $this->redirect('trueque/chat/' . $pid);
    }

    /**
     * Actualiza el estado de un envío interprovincial (Fase 2 - M4)
     */
    public function updateShipmentStatus(mixed $shipmentId): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) return;

        $sid = (int)$shipmentId;
        $userId = (int)$this->userId();
        $nuevoEstado = trim((string)$this->request->input('estado_envio', ''));

        $shipment = ShipmentModel::findById($sid);
        if (!$shipment) {
            Session::setFlash('error', 'Envío no encontrado.');
            $this->redirect('mis-trueques');
            return;
        }

        $pid = (int)$shipment['propuesta_id'];

        if (ShipmentModel::updateStatus($sid, $nuevoEstado, $userId)) {
            $partnerId = ((int)$shipment['remitente_id'] === $userId)
                ? (int)$shipment['destinatario_id']
                : (int)$shipment['remitente_id'];

            $estadoLabel = ShipmentModel::getEstadoLabel($nuevoEstado);
            ChatModel::sendMessage(
                $pid,
                $userId,
                $partnerId,
                "Actualización de envío Guía #{$shipment['numero_guia']}: {$estadoLabel}.",
                'sistema'
            );
            Session::setFlash('success', "Estado del envío actualizado a: {$estadoLabel}.");
        } else {
            Session::setFlash('error', 'No tienes permisos o el estado indicado no es válido.');
        }

        $this->redirect('trueque/chat/' . $pid);
    }
}
