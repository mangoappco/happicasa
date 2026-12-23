<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\BookingModel;
use App\Models\TripModel;
use App\Models\UserModel;
use App\Models\VehicleModel;

final class AdminController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $vehicles = (new VehicleModel())->listAllForAdmin();
        $activeTrips = (new TripModel())->listActiveForAdmin();
        $finance = (new BookingModel())->financialSummaryForAdmin();

        $this->render('admin.index', [
            'pageTitle' => 'Backoffice RutasRD — ' . APP_NAME,
            'vehicles' => $vehicles,
            'activeTrips' => $activeTrips,
            'finance' => $finance,
            'activeNav' => 'admin',
            'extraCss' => ['pages/rutas.css'],
        ]);
    }

    public function reviewVehicle(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            Session::flash('error', 'Token inválido.');
            $this->redirect('/admin');
        }

        $vehicleId = (int) $id;
        $status = (string) ($_POST['status'] ?? 'rejected');
        if (!in_array($status, ['approved', 'rejected'], true)) {
            $status = 'rejected';
        }
        $reason = trim((string) ($_POST['rejection_reason'] ?? ''));

        $vehicleModel = new VehicleModel();
        $vehicle = $vehicleModel->find($vehicleId);
        if (!$vehicle) {
            Session::flash('error', 'Vehículo no encontrado.');
            $this->redirect('/admin');
        }

        $vehicleModel->review($vehicleId, $status, $reason !== '' ? $reason : null);
        if ($status === 'approved') {
            (new UserModel())->setKycApproved((int) $vehicle['user_id'], true);
        }

        Session::flash('success', $status === 'approved'
            ? 'Vehículo e identidad del conductor aprobados.'
            : 'Vehículo marcado como rechazado.');
        $this->redirect('/admin');
    }
}
