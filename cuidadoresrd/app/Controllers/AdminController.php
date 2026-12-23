<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\LegacyModel;
use App\Models\ProviderModel;
use App\Models\RequestModel;

class AdminController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $estado = trim((string)$this->request->input('estado', 'pendiente_revision'));
        $verifications = ProviderModel::getVerificationsList($estado);
        $requests = RequestModel::getAllForAdmin();
        $evaluations = LegacyModel::getEvaluations();
        $designs = LegacyModel::getDesigns();
        $anniversaries = LegacyModel::getAnniversaries();
        $memorials = LegacyModel::getAllMemorials();

        $this->render('admin.index', [
            'title'         => 'Panel Administrativo - CuidadoresRD',
            'verifications' => $verifications,
            'estadoFiltro'  => $estado,
            'requests'      => $requests,
            'evaluations'   => $evaluations,
            'designs'       => $designs,
            'anniversaries' => $anniversaries,
            'memorials'     => $memorials,
        ]);
    }

    public function approveVerification(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) return;
        ProviderModel::approveVerification((int)$id);
        Session::setFlash('success', 'Proveedor aprobado y visible en el directorio.');
        $this->redirect('admin');
    }

    public function rejectVerification(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) return;
        $motivo = trim((string)$this->request->input('motivo_rechazo', ''));
        if ($motivo !== '') {
            ProviderModel::rejectVerification((int)$id, $motivo);
            Session::setFlash('info', 'Solicitud rechazada con motivo.');
        }
        $this->redirect('admin');
    }

    public function updateRequestStatus(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) return;
        $est = (string)$this->request->input('estado', 'en_revision');
        RequestModel::updateStatus((int)$id, $est);
        Session::setFlash('success', 'Estado de solicitud actualizado.');
        $this->redirect('admin');
    }

    public function confirmRequestPayment(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) return;
        RequestModel::confirmPayment((int)$id);
        Session::setFlash('success', 'Pago confirmado. El chat entre cliente y proveedor quedó desbloqueado.');
        $this->redirect('admin');
    }

    public function approveCertificates(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) return;
        ProviderModel::approveCertificates((int)$id);
        Session::setFlash('success', 'Certificados o diplomas aprobados.');
        $this->redirect('admin');
    }

    public function rejectCertificates(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) return;
        $motivo = trim((string)$this->request->input('motivo', 'Certificado ilegible o incompleto.'));
        ProviderModel::rejectCertificates((int)$id, $motivo);
        Session::setFlash('info', 'Certificados rechazados.');
        $this->redirect('admin');
    }

    public function updateEvaluationStatus(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) return;
        $est = (string)$this->request->input('estado', 'aprobado_preferencial');
        LegacyModel::updateEvaluationStatus((int)$id, $est);
        Session::setFlash('success', 'Evaluación de Legado y Homenaje actualizada.');
        $this->redirect('admin');
    }

    public function updateDesignStatus(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) return;
        $est = (string)$this->request->input('estado', 'coordinado');
        LegacyModel::updateDesignStatus((int)$id, $est);
        Session::setFlash('success', 'Estado de despedida a medida actualizado.');
        $this->redirect('admin');
    }

    public function updateAnniversaryStatus(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) return;
        $est = (string)$this->request->input('estado', 'coordinado');
        LegacyModel::updateAnniversaryStatus((int)$id, $est);
        Session::setFlash('success', 'Estado de solicitud de conmemoración actualizado.');
        $this->redirect('admin');
    }

    public function moderateMemorial(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) return;
        $est = (string)$this->request->input('estado', 'publicado');
        LegacyModel::moderateMemorial((int)$id, $est);
        Session::setFlash('success', 'Estado del homenaje actualizado.');
        $this->redirect('admin');
    }
}
