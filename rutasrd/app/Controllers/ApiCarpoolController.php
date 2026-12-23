<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\BookingModel;
use App\Models\TripModel;
use App\Models\VehicleModel;
use App\Services\CarpoolService;

/**
 * 10 Endpoints REST oficiales de Carpooling RD:
 * 1. POST   /api/carpool/vehicles
 * 2. GET    /api/carpool/vehicles/me
 * 3. POST   /api/carpool/trips
 * 4. GET    /api/carpool/trips
 * 5. GET    /api/carpool/trips/{id}
 * 6. POST   /api/carpool/trips/{id}/book
 * 7. PATCH  /api/carpool/bookings/{id}/respond
 * 8. POST   /api/carpool/bookings/{id}/verify-pin
 * 9. PATCH  /api/carpool/trips/{id}/complete
 * 10. POST  /api/carpool/bookings/{id}/review
 */
final class ApiCarpoolController extends Controller
{
    public function registerVehicle(): void
    {
        $userId = $this->requireApiAuth();
        $result = (new CarpoolService())->registerVehicle($userId, $_POST, $_FILES);
        $this->json($result, $result['ok'] ? 201 : 422);
    }

    public function myVehicles(): void
    {
        $userId = $this->requireApiAuth();
        $vehicles = (new VehicleModel())->findByUser($userId);
        $this->json(['ok' => true, 'vehicles' => $vehicles]);
    }

    public function createTrip(): void
    {
        $userId = $this->requireApiAuth();
        $input = $this->jsonOrPostBody();
        $result = (new CarpoolService())->publishTrip($userId, $input);
        $this->json($result, $result['ok'] ? 201 : 422);
    }

    public function listTrips(): void
    {
        $filters = [
            'origin' => trim((string) ($_GET['origin'] ?? '')),
            'destination' => trim((string) ($_GET['destination'] ?? '')),
            'date' => trim((string) ($_GET['date'] ?? '')),
            'seats' => trim((string) ($_GET['seats'] ?? '')),
            'women_only' => !empty($_GET['women_only']),
            'has_ac' => !empty($_GET['has_ac']),
            'accepts_children' => !empty($_GET['accepts_children']),
            'accepts_seniors' => !empty($_GET['accepts_seniors']),
        ];
        $trips = (new TripModel())->search($filters);
        $this->json(['ok' => true, 'count' => count($trips), 'trips' => $trips]);
    }

    public function showTrip(string $id): void
    {
        $tripId = (int) $id;
        $trip = (new TripModel())->findDetail($tripId);
        if (!$trip) {
            $this->json(['ok' => false, 'message' => 'Viaje no encontrado.'], 404);
        }

        $userId = $this->userId();
        $isDriver = $userId !== null && (int) $trip['driver_id'] === $userId;
        $confirmed = $userId !== null ? (new BookingModel())->findUserConfirmedForTrip($tripId, $userId) : null;

        if (!$isDriver && $confirmed === null) {
            unset($trip['vehicle_plate'], $trip['driver_phone']);
            $trip['private_fields_masked'] = true;
        } else {
            $trip['private_fields_masked'] = false;
        }

        $this->json(['ok' => true, 'trip' => $trip]);
    }

    public function bookTrip(string $id): void
    {
        $userId = $this->requireApiAuth();
        $input = $this->jsonOrPostBody();
        $seats = (int) ($input['seats_booked'] ?? 1);
        $method = (string) ($input['payment_method'] ?? 'online_card');

        $result = (new CarpoolService())->bookTrip((int) $id, $userId, $seats, $method);
        $this->json($result, $result['ok'] ? 201 : 422);
    }

    public function respondBooking(string $id): void
    {
        $userId = $this->requireApiAuth();
        $input = $this->jsonOrPostBody();
        $decision = (string) ($input['decision'] ?? 'accept');

        $result = (new CarpoolService())->respondBooking((int) $id, $userId, $decision);
        $this->json($result, $result['ok'] ? 200 : 422);
    }

    public function verifyPin(string $id): void
    {
        $userId = $this->requireApiAuth();
        $input = $this->jsonOrPostBody();
        $pin = (string) ($input['boarding_pin'] ?? ($input['pin'] ?? ''));

        $result = (new CarpoolService())->verifyPin((int) $id, $userId, $pin);
        $this->json($result, $result['ok'] ? 200 : 422);
    }

    public function completeTrip(string $id): void
    {
        $userId = $this->requireApiAuth();
        $result = (new CarpoolService())->completeTrip((int) $id, $userId);
        $this->json($result, $result['ok'] ? 200 : 422);
    }

    public function reviewBooking(string $id): void
    {
        $userId = $this->requireApiAuth();
        $input = $this->jsonOrPostBody();
        $rating = (int) ($input['rating'] ?? 5);
        $comment = (string) ($input['comment'] ?? '');

        $result = (new CarpoolService())->submitReview((int) $id, $userId, $rating, $comment);
        $this->json($result, $result['ok'] ? 201 : 422);
    }

    private function requireApiAuth(): int
    {
        $uid = $this->userId();
        if ($uid === null) {
            $this->json(['ok' => false, 'message' => 'Autenticación requerida.'], 401);
        }
        return $uid;
    }

    private function jsonOrPostBody(): array
    {
        if (!empty($_POST)) {
            return $_POST;
        }
        $raw = file_get_contents('php://input');
        if ($raw !== false && trim($raw) !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        return [];
    }
}
