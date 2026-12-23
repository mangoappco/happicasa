<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\ProviderModel;
use App\Models\ServiceRequestModel;
use App\Services\PrivateDocumentUploader;

class ServiceRequestController extends Controller
{
    public function createForm(string $slug): void
    {
        $this->requireAuth();
        $provider = ProviderModel::findBySlug($slug);
        if (!$provider) {
            Session::setFlash('error', 'Profesional no encontrado.');
            $this->redirect('catalogo');
            return;
        }

        $this->render('requests.create', [
            'title'    => 'Solicitar Servicio y Realizar Pago - AmorPeludoRD',
            'provider' => $provider,
            'user'     => $this->user(),
        ]);
    }

    public function store(string $slug): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $provider = ProviderModel::findBySlug($slug);
        if (!$provider) {
            Session::setFlash('error', 'Profesional no encontrado.');
            $this->redirect('catalogo');
            return;
        }

        $userId = (int)$this->userId();
        $mascota = trim((string)$this->request->input('nombre_mascota', ''));
        $especie = trim((string)$this->request->input('especie_mascota', 'Perro'));
        $servicio = trim((string)$this->request->input('servicio_solicitado', ''));
        $fecha = trim((string)$this->request->input('fecha_cita', ''));
        $detalles = trim((string)$this->request->input('detalles_caso', ''));
        $monto = (float)$this->request->input('monto_bruto_rd', (float)($provider['tarifa_desde_rd'] ?? 0));
        $refPago = trim((string)$this->request->input('referencia_pago', ''));

        if ($mascota === '' || $servicio === '' || $detalles === '' || $monto <= 0) {
            Session::setFlash('error', 'Completa el nombre de tu mascota, el servicio, los detalles y un monto válido.');
            $this->redirect('solicitar-servicio/' . $slug);
            return;
        }

        $compFile = $this->request->file('comprobante_pago');
        $compPath = null;
        if ($compFile && ($compFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $up = PrivateDocumentUploader::upload($compFile, 'comprobantes');
            if (!$up['success']) {
                Session::setFlash('error', 'Error en comprobante de pago: ' . ($up['error'] ?? ''));
                $this->redirect('solicitar-servicio/' . $slug);
                return;
            }
            $compPath = $up['path'];
        }

        if ($refPago === '' && $compPath === null) {
            Session::setFlash('error', 'Debes completar el pago (referencia de autorización o comprobante) para enviar la solicitud al proveedor.');
            $this->redirect('solicitar-servicio/' . $slug);
            return;
        }

        $reqId = ServiceRequestModel::create([
            'usuario_id'          => $userId,
            'proveedor_id'        => (int)$provider['id'],
            'nombre_mascota'      => $mascota,
            'especie_mascota'     => $especie,
            'servicio_solicitado' => $servicio,
            'fecha_cita'          => $fecha,
            'detalles_caso'       => $detalles,
            'monto_bruto_rd'      => $monto,
            'referencia_pago'     => $refPago,
            'comprobante_pago'    => $compPath,
        ]);

        Session::setFlash('success', "Solicitud #{$reqId} enviada con pago adjunto al profesional (9% HappiCasaRD / 91% proveedor).");
        $this->redirect('mi-perfil');
    }

    public function clientProfile(): void
    {
        $this->requireAuth();
        $user = $this->user();
        $userId = (int)$user['id'];

        $requests = ServiceRequestModel::listByClientUserId($userId);
        $totalCitas = count($requests);
        $completadas = 0;
        $reportesCount = 0;
        foreach ($requests as $r) {
            if (($r['estado'] ?? '') === 'completada') {
                $completadas++;
            }
            if (!empty($r['reporte_veterinario']) || !empty($r['recomendaciones_veterinario'])) {
                $reportesCount++;
            }
        }

        $provider = ProviderModel::findByUserId($userId);

        $this->render('client.profile', [
            'title'         => 'Mi Perfil e Historial de Citas - AmorPeludoRD',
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
        $provider = ProviderModel::findByUserId((int)$this->userId());
        if (!$provider) {
            Session::setFlash('error', 'Aún no tienes perfil profesional registrado.');
            $this->redirect('soy-proveedor');
            return;
        }

        $requests = ServiceRequestModel::listByProviderId((int)$provider['id']);
        $this->render('providers.panel', [
            'title'    => 'Panel Profesional y Solicitudes Pagadas - AmorPeludoRD',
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
        $provider = ProviderModel::findByUserId((int)$this->userId());
        if (!$provider) {
            $this->redirect('mi-perfil');
            return;
        }

        $decision = (string)$this->request->input('decision', 'rechazada');
        $ok = ServiceRequestModel::setProviderDecision((int)$id, (int)$provider['id'], $decision);
        Session::setFlash($ok ? 'success' : 'error', $ok
            ? ($decision === 'aprobada' ? 'Cita aprobada.' : 'Cita rechazada.')
            : 'No se pudo actualizar la cita.');
        $this->redirect('panel-proveedor');
    }

    public function saveReport(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }
        $provider = ProviderModel::findByUserId((int)$this->userId());
        if (!$provider) {
            $this->redirect('mi-perfil');
            return;
        }

        $reporte = trim((string)$this->request->input('reporte_veterinario', ''));
        $recs = trim((string)$this->request->input('recomendaciones_veterinario', ''));
        if ($reporte === '' && $recs === '') {
            Session::setFlash('error', 'Escribe el reporte clínico o las recomendaciones.');
            $this->redirect('panel-proveedor');
            return;
        }

        $ok = ServiceRequestModel::saveReport((int)$id, (int)$provider['id'], $reporte, $recs);
        Session::setFlash($ok ? 'success' : 'error', $ok
            ? 'Reporte y recomendaciones enviados al perfil del cliente.'
            : 'No se pudo guardar el reporte.');
        $this->redirect('panel-proveedor');
    }
}
