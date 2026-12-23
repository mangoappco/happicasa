<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\VehicleModel;
use App\Services\CarpoolService;

final class VehicleController extends Controller
{
    public function manage(): void
    {
        $this->requireAuth();
        $userId = (int) $this->userId();
        $vehicles = (new VehicleModel())->findByUser($userId);

        $this->render('vehicles.manage', [
            'pageTitle' => 'Verificar Vehículo — ' . APP_NAME,
            'vehicles' => $vehicles,
            'activeNav' => 'vehicle',
            'extraCss' => ['pages/rutas.css'],
        ]);
    }

    public function store(): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            Session::flash('error', 'Token de seguridad inválido. Intenta nuevamente.');
            $this->redirect('/mi-vehiculo');
        }

        $result = (new CarpoolService())->registerVehicle((int) $this->userId(), $_POST, $_FILES);
        Session::flash($result['ok'] ? 'success' : 'error', $result['message']);
        $this->redirect('/mi-vehiculo');
    }
}
