<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\ProviderModel;

/**
 * Controlador de Administración y Verificación de Proveedores (Fase 1)
 */
class AdminController extends Controller
{
    public function verifications(): void
    {
        $this->requireAdmin();
        $estado = trim((string)$this->request->input('estado', 'pendiente_revision'));
        $list = ProviderModel::getVerificationsList($estado);

        $this->render('admin.verificaciones', [
            'title'        => 'Verificación de Proveedores y Veterinarios - AmorPeludo',
            'list'         => $list,
            'estadoFiltro' => $estado
        ]);
    }

    public function approveVerification(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        if (ProviderModel::approveVerification((int)$id)) {
            Session::setFlash('success', 'Proveedor verificado y publicado en el catálogo oficial de AmorPeludo.');
        } else {
            Session::setFlash('error', 'No se pudo aprobar la verificación.');
        }

        $this->redirect('admin/verificaciones');
    }

    public function rejectVerification(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        $motivo = trim((string)$this->request->input('motivo', 'Documentación ilegible o licencia veterinaria incompleta.'));
        if (ProviderModel::rejectVerification((int)$id, $motivo)) {
            Session::setFlash('info', 'Solicitud rechazada y motivo registrado.');
        } else {
            Session::setFlash('error', 'No se pudo registrar el rechazo.');
        }

        $this->redirect('admin/verificaciones');
    }

    public function approveCertificates(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }
        ProviderModel::approveCertificates((int)$id);
        Session::setFlash('success', 'Certificados o diplomas del proveedor aprobados.');
        $this->redirect('admin/verificaciones');
    }
}
