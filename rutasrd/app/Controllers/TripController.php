<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\BookingModel;
use App\Models\GeoModel;
use App\Models\ReviewModel;
use App\Models\TripModel;
use App\Models\VehicleModel;
use App\Services\CarpoolFinanceService;
use App\Services\CarpoolService;

final class TripController extends Controller
{
    public function index(): void
    {
        $filters = [
            'origin' => trim((string) ($_GET['origin'] ?? '')),
            'destination' => trim((string) ($_GET['destination'] ?? '')),
            'date' => trim((string) ($_GET['date'] ?? '')),
            'seats' => trim((string) ($_GET['seats'] ?? '')),
            'max_price' => trim((string) ($_GET['max_price'] ?? '')),
            'women_only' => !empty($_GET['women_only']),
            'has_ac' => !empty($_GET['has_ac']),
            'instant_only' => !empty($_GET['instant_only']),
            'accepts_children' => !empty($_GET['accepts_children']),
            'accepts_seniors' => !empty($_GET['accepts_seniors']),
        ];

        $trips = (new TripModel())->search($filters);
        $provincias = (new GeoModel())->getProvincias();

        $this->render('trips.index', [
            'pageTitle' => APP_NAME . ' — Viajes Compartidos en República Dominicana',
            'trips' => $trips,
            'filters' => $filters,
            'provincias' => $provincias,
            'activeNav' => 'explore',
            'extraCss' => ['pages/rutas.css'],
        ]);
    }

    public function show(string $id): void
    {
        $tripId = (int) $id;
        $trip = (new TripModel())->findDetail($tripId);
        if (!$trip) {
            http_response_code(404);
            Session::flash('error', 'Viaje no encontrado.');
            $this->redirect('/');
        }

        $userId = $this->userId();
        $isDriver = $userId !== null && (int) $trip['driver_id'] === $userId;
        $confirmedBooking = $userId !== null ? (new BookingModel())->findUserConfirmedForTrip($tripId, $userId) : null;
        $canSeePrivateInfo = $isDriver || $confirmedBooking !== null;

        if (!$canSeePrivateInfo) {
            $trip['vehicle_plate'] = null;
            $trip['driver_phone'] = null;
        }

        $driverReviews = (new ReviewModel())->listByUser((int) $trip['driver_id']);
        $breakdownSample = CarpoolFinanceService::calculateBreakdown((float) $trip['base_price_per_seat'], 1);

        $this->render('trips.detail', [
            'pageTitle' => $trip['origin_city'] . ' → ' . $trip['destination_city'] . ' — ' . APP_NAME,
            'trip' => $trip,
            'canSeePrivateInfo' => $canSeePrivateInfo,
            'confirmedBooking' => $confirmedBooking,
            'isDriver' => $isDriver,
            'driverReviews' => $driverReviews,
            'breakdownSample' => $breakdownSample,
            'activeNav' => 'explore',
            'extraCss' => ['pages/rutas.css'],
            'extraJs' => ['modules/booking-calc.js'],
        ]);
    }

    public function create(): void
    {
        $this->requireAuth();
        $userId = (int) $this->userId();
        $approvedVehicles = (new VehicleModel())->findApprovedByUser($userId);
        $provincias = (new GeoModel())->getProvincias();

        $this->render('trips.create', [
            'pageTitle' => 'Publicar Viaje — ' . APP_NAME,
            'approvedVehicles' => $approvedVehicles,
            'provincias' => $provincias,
            'activeNav' => 'publish',
            'extraCss' => ['pages/rutas.css'],
            'extraJs' => ['modules/trip-form.js'],
        ]);
    }

    public function store(): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            Session::flash('error', 'Token de seguridad inválido.');
            $this->redirect('/publicar-viaje');
        }

        $result = (new CarpoolService())->publishTrip((int) $this->userId(), $_POST);
        if (!$result['ok']) {
            Session::flash('error', $result['message']);
            $this->redirect('/publicar-viaje');
        }

        Session::flash('success', $result['message']);
        $this->redirect('/viaje/' . (int) $result['trip_id']);
    }

    public function complete(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            Session::flash('error', 'Token de seguridad inválido.');
            $this->redirect('/mis-viajes');
        }

        $result = (new CarpoolService())->completeTrip((int) $id, (int) $this->userId());
        Session::flash($result['ok'] ? 'success' : 'error', $result['message']);
        $this->redirect('/mis-viajes');
    }
}
