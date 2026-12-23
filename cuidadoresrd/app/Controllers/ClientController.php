<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\ProviderModel;
use App\Models\RequestModel;

class ClientController extends Controller
{
    public function profile(): void
    {
        $this->requireAuth();
        $user = $this->user();
        $userId = (int)$user['id'];

        $requests = RequestModel::listByClientUserId($userId);
        $totalCitas = count($requests);
        $completadas = 0;
        $reportesCount = 0;
        foreach ($requests as $r) {
            if (($r['estado'] ?? '') === 'completada') {
                $completadas++;
            }
            if (!empty($r['reporte_cuidado']) || !empty($r['recomendaciones_cuidado'])) {
                $reportesCount++;
            }
        }

        $provider = ProviderModel::findByUserId($userId);

        $this->render('client.profile', [
            'title'         => 'Mi Perfil de Cliente e Historial - CuidadoresRD',
            'user'          => $user,
            'provider'      => $provider,
            'requests'      => $requests,
            'totalCitas'    => $totalCitas,
            'completadas'   => $completadas,
            'reportesCount' => $reportesCount,
        ]);
    }

    public function providerPanel(): void
    {
        $this->requireAuth();
        $userId = (int)$this->userId();
        $provider = ProviderModel::findByUserId($userId);
        if (!$provider) {
            Session::setFlash('error', 'Aún no tienes un perfil profesional registrado.');
            $this->redirect('registro-profesional');
            return;
        }

        $requests = RequestModel::listByProviderId((int)$provider['id']);

        $this->render('providers.panel', [
            'title'    => 'Panel del Profesional y Solicitudes - CuidadoresRD',
            'provider' => $provider,
            'requests' => $requests,
        ]);
    }

    public function providerDecision(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$this->userId();
        $provider = ProviderModel::findByUserId($userId);
        if (!$provider) {
            $this->redirect('mi-perfil');
            return;
        }

        $decision = (string)$this->request->input('decision', 'rechazada');
        $ok = RequestModel::setProviderDecision((int)$id, (int)$provider['id'], $decision);
        Session::setFlash($ok ? 'success' : 'error', $ok
            ? ($decision === 'aprobada' ? 'Solicitud aprobada. Si ya está pre-pagada, el chat quedó habilitado.' : 'Solicitud rechazada.')
            : 'No se pudo actualizar la solicitud.');
        $this->redirect('panel-proveedor');
    }

    public function saveReport(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$this->userId();
        $provider = ProviderModel::findByUserId($userId);
        if (!$provider) {
            $this->redirect('mi-perfil');
            return;
        }

        $reporte = trim((string)$this->request->input('reporte_cuidado', ''));
        $recs = trim((string)$this->request->input('recomendaciones_cuidado', ''));
        if ($reporte === '' && $recs === '') {
            Session::setFlash('error', 'Escribe el reporte o las recomendaciones de la atención.');
            $this->redirect('panel-proveedor');
            return;
        }

        $ok = RequestModel::saveReport((int)$id, (int)$provider['id'], $reporte, $recs);
        Session::setFlash($ok ? 'success' : 'error', $ok
            ? 'Reporte y recomendaciones enviados al perfil del cliente.'
            : 'No se pudo guardar el reporte.');
        $this->redirect('panel-proveedor');
    }

    public function chat(string $id): void
    {
        $this->requireAuth();
        $reqId = (int)$id;
        $user = $this->user();
        $userId = (int)$user['id'];

        $sol = RequestModel::findDetailedById($reqId);
        if (!$sol) {
            Session::setFlash('error', 'Solicitud no encontrada.');
            $this->redirect('mi-perfil');
            return;
        }

        $isClient = (int)($sol['usuario_id'] ?? 0) === $userId;
        $isProvider = (int)($sol['proveedor_usuario_id'] ?? 0) === $userId;
        $isAdmin = ($user['rol'] ?? '') === 'admin';

        if (!$isClient && !$isProvider && !$isAdmin) {
            http_response_code(403);
            Session::setFlash('error', 'No tienes acceso a esta conversación.');
            $this->redirect('mi-perfil');
            return;
        }

        // Regla estricta: ni proveedor ni cliente pueden chatear si la reserva no está pagada o pre-pagada
        if (!in_array($sol['estado_pago'] ?? 'sin_pago', ['prepagado', 'pagado'], true)) {
            Session::setFlash('error', 'Chat bloqueado: la reserva debe estar pagada o pre-pagada para habilitar la comunicación.');
            $this->redirect($isProvider ? 'panel-proveedor' : 'mi-perfil');
            return;
        }

        $messages = RequestModel::listMessages($reqId);
        $this->render('client.chat', [
            'title'    => 'Chat Seguro de Reserva #' . $reqId . ' - CuidadoresRD',
            'sol'      => $sol,
            'messages' => $messages,
            'userId'   => $userId,
        ]);
    }

    public function sendMessage(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $reqId = (int)$id;
        $user = $this->user();
        $userId = (int)$user['id'];
        $sol = RequestModel::findDetailedById($reqId);
        if (!$sol) {
            $this->redirect('mi-perfil');
            return;
        }

        $isClient = (int)($sol['usuario_id'] ?? 0) === $userId;
        $isProvider = (int)($sol['proveedor_usuario_id'] ?? 0) === $userId;
        if (!$isClient && !$isProvider) {
            http_response_code(403);
            exit('No autorizado');
        }

        if (!in_array($sol['estado_pago'] ?? 'sin_pago', ['prepagado', 'pagado'], true)) {
            Session::setFlash('error', 'Chat bloqueado hasta confirmar el pago o pre-pago.');
            $this->redirect($isProvider ? 'panel-proveedor' : 'mi-perfil');
            return;
        }

        $msg = trim((string)$this->request->input('mensaje', ''));
        if ($msg !== '') {
            RequestModel::addMessage($reqId, $userId, $msg);
        }
        $this->redirect('solicitud/' . $reqId . '/chat');
    }
}
