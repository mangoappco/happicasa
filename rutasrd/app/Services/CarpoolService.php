<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\BookingModel;
use App\Models\ReviewModel;
use App\Models\TripModel;
use App\Models\UserModel;
use App\Models\VehicleModel;
use App\Models\WalletModel;

final class CarpoolService
{
    public function __construct(
        private VehicleModel $vehicleModel = new VehicleModel(),
        private TripModel $tripModel = new TripModel(),
        private BookingModel $bookingModel = new BookingModel(),
        private WalletModel $walletModel = new WalletModel(),
        private UserModel $userModel = new UserModel(),
        private ReviewModel $reviewModel = new ReviewModel()
    ) {}

    /**
     * Registra vehiculo + documentos KYC (cedula frontal/reverso, licencia, matricula, foto con placa).
     *
     * @return array{ok: bool, message: string, vehicle_id?: int}
     */
    public function registerVehicle(int $userId, array $input, array $files): array
    {
        $brand = trim((string) ($input['brand'] ?? ''));
        $model = trim((string) ($input['model'] ?? ''));
        $year = (int) ($input['year'] ?? 0);
        $color = trim((string) ($input['color'] ?? ''));
        $plate = strtoupper(trim((string) ($input['plate_number'] ?? '')));
        $seats = max(1, min(4, (int) ($input['seats_capacity'] ?? 4)));
        $hasAc = !empty($input['has_ac']);
        $cedula = trim((string) ($input['cedula_numero'] ?? ''));

        if ($brand === '' || $model === '' || $year < 1995 || $year > (int) date('Y') + 1 || $color === '' || $plate === '') {
            return ['ok' => false, 'message' => 'Completa marca, modelo, año, color y placa del vehículo.'];
        }
        if ($this->vehicleModel->existsPlate($plate)) {
            return ['ok' => false, 'message' => 'Esa placa ya se encuentra registrada en RutasRD.'];
        }

        $licenseUrl = $this->uploadOrRequire($files['license_doc'] ?? null, 'kyc');
        $regUrl = $this->uploadOrRequire($files['registration_doc'] ?? null, 'kyc');
        $photoUrl = $this->uploadOrRequire($files['vehicle_photo'] ?? null, 'vehiculos');
        $cedFrontUrl = $this->uploadOrOptional($files['cedula_frontal'] ?? null, 'kyc');
        $cedBackUrl = $this->uploadOrOptional($files['cedula_reverso'] ?? null, 'kyc');

        if ($licenseUrl === null || $regUrl === null || $photoUrl === null) {
            return ['ok' => false, 'message' => 'Debes subir foto de la licencia, matrícula y vehículo con placa visible.'];
        }

        if ($cedula !== '' || $cedFrontUrl !== null || $cedBackUrl !== null) {
            $this->userModel->updateKyc($userId, [
                'cedula_numero' => $cedula !== '' ? $cedula : null,
                'cedula_frontal' => $cedFrontUrl,
                'cedula_reverso' => $cedBackUrl,
            ]);
        }

        $vehicleId = $this->vehicleModel->create([
            'user_id' => $userId,
            'brand' => $brand,
            'model' => $model,
            'year' => $year,
            'color' => $color,
            'plate_number' => $plate,
            'seats_capacity' => $seats,
            'has_ac' => $hasAc,
            'license_doc_url' => $licenseUrl,
            'registration_doc_url' => $regUrl,
            'vehicle_photo_url' => $photoUrl,
        ]);

        return [
            'ok' => true,
            'message' => 'Vehículo y documentos enviados. Quedan en estado pendiente de aprobación.',
            'vehicle_id' => $vehicleId,
        ];
    }

    /**
     * Publica un viaje nuevo respetando KYC aprobado, maximo 2 viajes/dia/vehiculo y 1-4 asientos.
     *
     * @return array{ok: bool, message: string, trip_id?: int}
     */
    public function publishTrip(int $driverId, array $input): array
    {
        $user = $this->userModel->find($driverId);
        if (!$user || (int) $user['verificado_kyc'] !== 1) {
            return ['ok' => false, 'message' => 'Tu cuenta requiere verificación de identidad aprobada para publicar viajes.'];
        }

        $vehicleId = (int) ($input['vehicle_id'] ?? 0);
        $vehicle = $this->vehicleModel->find($vehicleId);
        if (!$vehicle || (int) $vehicle['user_id'] !== $driverId || $vehicle['verification_status'] !== 'approved') {
            return ['ok' => false, 'message' => 'Debes seleccionar un vehículo propio con verificación aprobada.'];
        }

        $originCity = trim((string) ($input['origin_city'] ?? ''));
        $originLandmark = trim((string) ($input['origin_landmark'] ?? ''));
        $destCity = trim((string) ($input['destination_city'] ?? ''));
        $destLandmark = trim((string) ($input['destination_landmark'] ?? ''));
        $departureRaw = trim((string) ($input['departure_datetime'] ?? ''));
        $seats = (int) ($input['total_seats'] ?? 0);
        $price = (float) ($input['base_price_per_seat'] ?? 0);

        if ($originCity === '' || $originLandmark === '' || $destCity === '' || $destLandmark === '' || $departureRaw === '') {
            return ['ok' => false, 'message' => 'Completa origen, destino, puntos de encuentro y fecha/hora de salida.'];
        }
        if ($originCity === $destCity) {
            return ['ok' => false, 'message' => 'El origen y el destino deben ser ciudades o puntos distintos.'];
        }
        if ($seats < 1 || $seats > 4 || $seats > (int) $vehicle['seats_capacity']) {
            return ['ok' => false, 'message' => 'Los asientos deben estar entre 1 y 4 (sin exceder la capacidad del vehículo).'];
        }
        if ($price < 100) {
            return ['ok' => false, 'message' => 'El aporte base mínimo por asiento es RD$ 100.00.'];
        }

        $ts = strtotime(str_replace('T', ' ', $departureRaw));
        if ($ts === false || $ts < time() - 300) {
            return ['ok' => false, 'message' => 'La fecha y hora de salida debe ser válida y futura.'];
        }
        $departureDt = date('Y-m-d H:i:s', $ts);
        $dateYmd = date('Y-m-d', $ts);

        if ($this->tripModel->countTripsForVehicleOnDate($vehicleId, $dateYmd) >= 2) {
            return ['ok' => false, 'message' => 'Límite operativo: máximo 2 viajes por día por vehículo para mantener el enfoque de carpooling personal.'];
        }

        $waypoints = [];
        $wpRaw = $input['waypoints'] ?? '';
        if (is_array($wpRaw)) {
            $waypoints = array_values(array_filter(array_map('trim', $wpRaw)));
        } elseif (is_string($wpRaw) && trim($wpRaw) !== '') {
            $waypoints = array_values(array_filter(array_map('trim', explode(',', $wpRaw))));
        }

        $isRecurring = !empty($input['is_recurring']);
        $recurringDays = is_array($input['recurring_days'] ?? null) ? $input['recurring_days'] : [];

        $preferences = [
            'luggage' => (string) ($input['pref_luggage'] ?? 'Mochila o maleta mediana'),
            'pets' => !empty($input['pref_pets']),
            'smoking' => !empty($input['pref_smoking']),
            'women_only' => !empty($input['pref_women_only']),
            'children' => !empty($input['pref_children']),
            'seniors' => !empty($input['pref_seniors']),
            'music' => !empty($input['pref_music']),
        ];

        $tripId = $this->tripModel->create([
            'driver_id' => $driverId,
            'vehicle_id' => $vehicleId,
            'origin_city' => $originCity,
            'origin_landmark' => $originLandmark,
            'destination_city' => $destCity,
            'destination_landmark' => $destLandmark,
            'waypoints' => $waypoints,
            'departure_datetime' => $departureDt,
            'is_recurring' => $isRecurring,
            'recurring_days' => $recurringDays,
            'total_seats' => $seats,
            'base_price_per_seat' => $price,
            'instant_booking' => !empty($input['instant_booking']),
            'preferences' => $preferences,
            'notes' => trim((string) ($input['notes'] ?? '')),
        ]);

        return [
            'ok' => true,
            'message' => 'Viaje publicado correctamente en RutasRD.',
            'trip_id' => $tripId,
        ];
    }

    /**
     * Solicita o confirma reserva con desglose 4.5% + 4.5% y reglas de monedero.
     *
     * @return array{ok: bool, message: string, booking_id?: int, breakdown?: array}
     */
    public function bookTrip(int $tripId, int $passengerId, int $seatsBooked, string $paymentMethod = 'online_card'): array
    {
        $trip = $this->tripModel->findDetail($tripId);
        if (!$trip) {
            return ['ok' => false, 'message' => 'Viaje no encontrado.'];
        }
        if ((int) $trip['driver_id'] === $passengerId) {
            return ['ok' => false, 'message' => 'No puedes reservar asientos en tu propio viaje.'];
        }
        if (!in_array($trip['status'], ['open'], true) || (int) $trip['available_seats'] < $seatsBooked) {
            return ['ok' => false, 'message' => 'No hay suficientes asientos disponibles en este viaje.'];
        }

        $seats = max(1, min(4, $seatsBooked));
        $method = $paymentMethod === 'cash' ? 'cash' : 'online_card';
        $breakdown = CarpoolFinanceService::calculateBreakdown((float) $trip['base_price_per_seat'], $seats);

        if ($method === 'cash') {
            $driverWallet = $this->walletModel->getOrCreate((int) $trip['driver_id']);
            if ((float) $driverWallet['prepaid_commission_rd'] < $breakdown['platform_total_fee']) {
                return [
                    'ok' => false,
                    'message' => 'El conductor aún no tiene saldo prepagado suficiente para cubrir el 9% en efectivo. Selecciona pago en línea con tarjeta.',
                ];
            }
        }

        $isInstant = (int) $trip['instant_booking'] === 1;
        $status = $isInstant ? 'confirmed' : 'pending_approval';
        $pin = CarpoolFinanceService::generateBoardingPin();

        $bookingId = $this->bookingModel->create([
            'trip_id' => $tripId,
            'passenger_id' => $passengerId,
            'seats_booked' => $seats,
            'base_subtotal' => $breakdown['base_subtotal'],
            'passenger_fee' => $breakdown['passenger_fee'],
            'driver_fee' => $breakdown['driver_fee'],
            'platform_total_fee' => $breakdown['platform_total_fee'],
            'passenger_total_paid' => $breakdown['passenger_total_paid'],
            'driver_net_payout' => $breakdown['driver_net_payout'],
            'boarding_pin' => $pin,
            'payment_method' => $method,
            'status' => $status,
        ]);

        if ($isInstant) {
            $this->applyConfirmedBookingSettlement($trip, $bookingId, $breakdown, $method);
        }

        return [
            'ok' => true,
            'message' => $isInstant
                ? 'Reserva pagada y confirmada al instante. Tu PIN de abordaje es ' . $pin . ' y ya puedes usar el chat privado.'
                : 'Solicitud pre-pagada enviada al conductor. Cuando la apruebe se desbloquean el chat, el teléfono, la placa y tu PIN.',
            'booking_id' => $bookingId,
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Conductor acepta o rechaza una reserva pendiente.
     *
     * @return array{ok: bool, message: string}
     */
    public function respondBooking(int $bookingId, int $driverId, string $decision): array
    {
        $booking = $this->bookingModel->find($bookingId);
        if (!$booking || (int) $booking['driver_id'] !== $driverId) {
            return ['ok' => false, 'message' => 'Reserva no autorizada o inexistente.'];
        }
        if ($booking['status'] !== 'pending_approval') {
            return ['ok' => false, 'message' => 'Esta reserva ya fue procesada.'];
        }

        if ($decision === 'reject') {
            $this->bookingModel->updateStatus($bookingId, 'cancelled_by_driver');
            return ['ok' => true, 'message' => 'Solicitud rechazada.'];
        }

        $trip = $this->tripModel->findDetail((int) $booking['trip_id']);
        if (!$trip || (int) $trip['available_seats'] < (int) $booking['seats_booked']) {
            return ['ok' => false, 'message' => 'Ya no quedan suficientes cupos disponibles en el viaje.'];
        }

        $breakdown = [
            'seats_booked' => (int) $booking['seats_booked'],
            'platform_total_fee' => (float) $booking['platform_total_fee'],
            'driver_net_payout' => (float) $booking['driver_net_payout'],
        ];

        if ($booking['payment_method'] === 'cash') {
            $wallet = $this->walletModel->getOrCreate($driverId);
            if ((float) $wallet['prepaid_commission_rd'] < $breakdown['platform_total_fee']) {
                return ['ok' => false, 'message' => 'Saldo prepagado insuficiente para aprobar reserva en efectivo (requiere RD$ ' . number_format($breakdown['platform_total_fee'], 2) . ').'];
            }
        }

        $this->bookingModel->updateStatus($bookingId, 'confirmed');
        $this->applyConfirmedBookingSettlement($trip, $bookingId, $breakdown, (string) $booking['payment_method']);

        return ['ok' => true, 'message' => 'Reserva confirmada. Se habilitó el chat privado y los datos de contacto.'];
    }

    /**
     * Valida PIN de 4 digitos al abordar.
     *
     * @return array{ok: bool, message: string}
     */
    public function verifyPin(int $bookingId, int $driverId, string $pin): array
    {
        $booking = $this->bookingModel->find($bookingId);
        if (!$booking || (int) $booking['driver_id'] !== $driverId) {
            return ['ok' => false, 'message' => 'Reserva no encontrada.'];
        }
        if ($booking['status'] !== 'confirmed') {
            return ['ok' => false, 'message' => 'La reserva debe estar confirmada para validar abordaje.'];
        }
        if (trim($pin) !== (string) $booking['boarding_pin']) {
            return ['ok' => false, 'message' => 'PIN incorrecto. Verifica el código de 4 dígitos con el pasajero.'];
        }

        $this->bookingModel->markBoarded($bookingId);
        if ($booking['trip_status'] === 'open' || $booking['trip_status'] === 'full') {
            $this->tripModel->updateStatus((int) $booking['trip_id'], 'in_progress');
        }

        return ['ok' => true, 'message' => 'PIN verificado. Pasajero abordado correctamente.'];
    }

    /**
     * Finaliza el viaje, completa reservas abordadas/confirmadas y libera pagos pendientes al monedero.
     *
     * @return array{ok: bool, message: string}
     */
    public function completeTrip(int $tripId, int $driverId): array
    {
        $trip = $this->tripModel->findDetail($tripId);
        if (!$trip || (int) $trip['driver_id'] !== $driverId) {
            return ['ok' => false, 'message' => 'Viaje no encontrado o sin permisos.'];
        }
        if ($trip['status'] === 'completed' || $trip['status'] === 'cancelled') {
            return ['ok' => false, 'message' => 'Este viaje ya está cerrado.'];
        }

        $this->tripModel->updateStatus($tripId, 'completed');
        $bookings = $this->bookingModel->listByTrip($tripId);
        $releasedCount = 0;

        foreach ($bookings as $b) {
            if (in_array($b['status'], ['confirmed', 'boarded'], true)) {
                $this->bookingModel->updateStatus((int) $b['id'], 'completed');
                if ($b['payment_method'] === 'online_card') {
                    $this->walletModel->releasePendingToAvailable(
                        $driverId,
                        (int) $b['id'],
                        (float) $b['driver_net_payout'],
                        'Pago neto liberado por viaje #' . $tripId . ' completado'
                    );
                    $releasedCount++;
                }
            } elseif ($b['status'] === 'pending_approval') {
                $this->bookingModel->updateStatus((int) $b['id'], 'cancelled_by_driver');
            }
        }

        return [
            'ok' => true,
            'message' => 'Viaje finalizado. ' . ($releasedCount > 0 ? "Se liberaron {$releasedCount} pago(s) neto(s) en tu monedero." : 'Reseñas mutuas habilitadas.'),
        ];
    }

    /**
     * Cancela una reserva (por pasajero o conductor) aplicando reglas de 4h / 6h.
     *
     * @return array{ok: bool, message: string}
     */
    public function cancelBooking(int $bookingId, int $actorId): array
    {
        $booking = $this->bookingModel->find($bookingId);
        if (!$booking) {
            return ['ok' => false, 'message' => 'Reserva no encontrada.'];
        }

        $isPassenger = (int) $booking['passenger_id'] === $actorId;
        $isDriver = (int) $booking['driver_id'] === $actorId;
        if (!$isPassenger && !$isDriver) {
            return ['ok' => false, 'message' => 'Sin autorización sobre esta reserva.'];
        }
        if (!in_array($booking['status'], ['pending_approval', 'confirmed'], true)) {
            return ['ok' => false, 'message' => 'Esta reserva ya no puede cancelarse.'];
        }

        $wasConfirmed = $booking['status'] === 'confirmed';
        if ($wasConfirmed) {
            $this->tripModel->adjustAvailableSeats((int) $booking['trip_id'], (int) $booking['seats_booked']);
        }

        if ($isPassenger) {
            $this->bookingModel->updateStatus($bookingId, 'cancelled_by_passenger');
            $calc = CarpoolFinanceService::calculatePassengerCancellation(
                (float) $booking['base_subtotal'],
                (float) $booking['passenger_fee'],
                (string) $booking['departure_datetime']
            );
            if ($wasConfirmed && $calc['is_late'] && $calc['driver_compensation'] > 0) {
                $this->walletModel->creditCompensation(
                    (int) $booking['driver_id'],
                    $bookingId,
                    $calc['driver_compensation'],
                    'Compensación 50% por cancelación tardía del pasajero'
                );
                return ['ok' => true, 'message' => 'Cancelación tardía (< 4h): el conductor recibe compensación del 50% base.'];
            }
            return ['ok' => true, 'message' => 'Reserva cancelada sin penalidad (reembolso 100% del aporte base).'];
        }

        $this->bookingModel->updateStatus($bookingId, 'cancelled_by_driver');
        if ($wasConfirmed && CarpoolFinanceService::isLateDriverCancellation((string) $booking['departure_datetime'])) {
            $this->userModel->incrementCancellationWarning($actorId);
            return ['ok' => true, 'message' => 'Reserva cancelada con menos de 6h: se registró advertencia en tu perfil.'];
        }

        return ['ok' => true, 'message' => 'Reserva cancelada por el conductor.'];
    }

    /**
     * Registra calificacion mutua (1 a 5 estrellas) sobre una reserva completada.
     *
     * @return array{ok: bool, message: string}
     */
    public function submitReview(int $bookingId, int $reviewerId, int $rating, string $comment): array
    {
        $booking = $this->bookingModel->find($bookingId);
        if (!$booking || $booking['status'] !== 'completed') {
            return ['ok' => false, 'message' => 'Solo puedes calificar viajes completados.'];
        }

        $isPassenger = (int) $booking['passenger_id'] === $reviewerId;
        $isDriver = (int) $booking['driver_id'] === $reviewerId;
        if (!$isPassenger && !$isDriver) {
            return ['ok' => false, 'message' => 'No participaste en esta reserva.'];
        }

        if ($this->reviewModel->hasReviewed($bookingId, $reviewerId)) {
            return ['ok' => false, 'message' => 'Ya enviaste tu calificación para este viaje.'];
        }

        $reviewedUserId = $isPassenger ? (int) $booking['driver_id'] : (int) $booking['passenger_id'];
        $roleReviewed = $isPassenger ? 'driver' : 'passenger';

        $this->reviewModel->create([
            'booking_id' => $bookingId,
            'reviewer_id' => $reviewerId,
            'reviewed_user_id' => $reviewedUserId,
            'role_reviewed' => $roleReviewed,
            'rating' => $rating,
            'comment' => trim($comment),
        ]);
        $this->userModel->recalculateRating($reviewedUserId);

        return ['ok' => true, 'message' => 'Calificación registrada. ¡Gracias por fortalecer la comunidad!'];
    }

    private function applyConfirmedBookingSettlement(array $trip, int $bookingId, array $breakdown, string $method): void
    {
        $this->tripModel->adjustAvailableSeats((int) $trip['id'], -(int) $breakdown['seats_booked']);
        if ($method === 'cash') {
            $this->walletModel->deductCashCommission(
                (int) $trip['driver_id'],
                $bookingId,
                (float) $breakdown['platform_total_fee'],
                'Comisión 9% por reserva en efectivo #' . $bookingId
            );
        } else {
            $this->walletModel->addPendingPayout(
                (int) $trip['driver_id'],
                $bookingId,
                (float) $breakdown['driver_net_payout'],
                'Pago neto retenido (95.5%) reserva #' . $bookingId
            );
        }
    }

    private function uploadOrRequire(?array $file, string $folder): ?string
    {
        if (!$file || empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        return ImageUploader::uploadAsWebp($file, $folder);
    }

    private function uploadOrOptional(?array $file, string $folder): ?string
    {
        if (!$file || empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        return ImageUploader::uploadAsWebp($file, $folder);
    }
}
