<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class BookingModel
{
    public function find(int $id): ?array
    {
        return Database::fetch(
            "SELECT b.*,
                    t.driver_id, t.origin_city, t.origin_landmark, t.destination_city, t.destination_landmark,
                    t.departure_datetime, t.status AS trip_status, t.base_price_per_seat,
                    d.nombre AS driver_name, d.telefono AS driver_phone, d.calificacion_promedio AS driver_rating,
                    p.nombre AS passenger_name, p.telefono AS passenger_phone, p.calificacion_promedio AS passenger_rating,
                    v.brand AS vehicle_brand, v.model AS vehicle_model, v.color AS vehicle_color, v.plate_number AS vehicle_plate
             FROM carpool_bookings b
             INNER JOIN carpool_trips t ON t.id = b.trip_id
             INNER JOIN usuarios d ON d.id = t.driver_id
             INNER JOIN usuarios p ON p.id = b.passenger_id
             INNER JOIN carpool_vehicles v ON v.id = t.vehicle_id
             WHERE b.id = :id LIMIT 1",
            ['id' => $id]
        );
    }

    public function findUserConfirmedForTrip(int $tripId, int $userId): ?array
    {
        return Database::fetch(
            "SELECT * FROM carpool_bookings
             WHERE trip_id = :tid AND passenger_id = :pid
               AND status IN ('confirmed', 'boarded', 'completed')
             ORDER BY id DESC LIMIT 1",
            ['tid' => $tripId, 'pid' => $userId]
        );
    }

    public function listByPassenger(int $passengerId): array
    {
        return Database::fetchAll(
            "SELECT b.*,
                    t.driver_id, t.origin_city, t.origin_landmark, t.destination_city, t.destination_landmark,
                    t.departure_datetime, t.status AS trip_status,
                    d.nombre AS driver_name, d.telefono AS driver_phone, d.calificacion_promedio AS driver_rating,
                    v.brand AS vehicle_brand, v.model AS vehicle_model, v.color AS vehicle_color, v.plate_number AS vehicle_plate,
                    (SELECT COUNT(*) FROM carpool_reviews r WHERE r.booking_id = b.id AND r.reviewer_id = :pid2) AS already_reviewed
             FROM carpool_bookings b
             INNER JOIN carpool_trips t ON t.id = b.trip_id
             INNER JOIN usuarios d ON d.id = t.driver_id
             INNER JOIN carpool_vehicles v ON v.id = t.vehicle_id
             WHERE b.passenger_id = :pid
             ORDER BY b.created_at DESC",
            ['pid' => $passengerId, 'pid2' => $passengerId]
        );
    }

    public function listByDriver(int $driverId): array
    {
        return Database::fetchAll(
            "SELECT b.*,
                    t.origin_city, t.destination_city, t.departure_datetime, t.status AS trip_status,
                    p.nombre AS passenger_name, p.telefono AS passenger_phone, p.calificacion_promedio AS passenger_rating,
                    (SELECT COUNT(*) FROM carpool_reviews r WHERE r.booking_id = b.id AND r.reviewer_id = :did2) AS already_reviewed
             FROM carpool_bookings b
             INNER JOIN carpool_trips t ON t.id = b.trip_id
             INNER JOIN usuarios p ON p.id = b.passenger_id
             WHERE t.driver_id = :did
             ORDER BY FIELD(b.status, 'pending_approval', 'confirmed', 'boarded', 'completed', 'cancelled_by_passenger', 'cancelled_by_driver', 'no_show'), b.created_at DESC",
            ['did' => $driverId, 'did2' => $driverId]
        );
    }

    public function listByTrip(int $tripId): array
    {
        return Database::fetchAll(
            "SELECT b.*, p.nombre AS passenger_name, p.telefono AS passenger_phone, p.calificacion_promedio AS passenger_rating
             FROM carpool_bookings b
             INNER JOIN usuarios p ON p.id = b.passenger_id
             WHERE b.trip_id = :tid
             ORDER BY b.created_at ASC",
            ['tid' => $tripId]
        );
    }

    public function create(array $data): int
    {
        Database::execute(
            "INSERT INTO carpool_bookings (
                trip_id, passenger_id, seats_booked, base_subtotal,
                passenger_fee, driver_fee, platform_total_fee,
                passenger_total_paid, driver_net_payout, boarding_pin,
                payment_method, status
             ) VALUES (
                :trip_id, :passenger_id, :seats_booked, :base_subtotal,
                :passenger_fee, :driver_fee, :platform_total_fee,
                :passenger_total_paid, :driver_net_payout, :boarding_pin,
                :payment_method, :status
             )",
            [
                'trip_id' => $data['trip_id'],
                'passenger_id' => $data['passenger_id'],
                'seats_booked' => $data['seats_booked'],
                'base_subtotal' => $data['base_subtotal'],
                'passenger_fee' => $data['passenger_fee'],
                'driver_fee' => $data['driver_fee'],
                'platform_total_fee' => $data['platform_total_fee'],
                'passenger_total_paid' => $data['passenger_total_paid'],
                'driver_net_payout' => $data['driver_net_payout'],
                'boarding_pin' => $data['boarding_pin'],
                'payment_method' => $data['payment_method'],
                'status' => $data['status'],
            ]
        );
        return (int) Database::lastInsertId();
    }

    public function updateStatus(int $bookingId, string $status): void
    {
        Database::execute(
            "UPDATE carpool_bookings SET status = :st WHERE id = :id",
            ['st' => $status, 'id' => $bookingId]
        );
    }

    public function markBoarded(int $bookingId): void
    {
        Database::execute(
            "UPDATE carpool_bookings SET status = 'boarded', pin_verified_at = NOW() WHERE id = :id",
            ['id' => $bookingId]
        );
    }

    public function financialSummaryForAdmin(): array
    {
        $row = Database::fetch(
            "SELECT
                COUNT(*) AS total_bookings,
                COALESCE(SUM(CASE WHEN status IN ('confirmed', 'boarded', 'completed') THEN base_subtotal ELSE 0 END), 0) AS gross_volume,
                COALESCE(SUM(CASE WHEN status IN ('confirmed', 'boarded', 'completed') THEN passenger_fee ELSE 0 END), 0) AS total_passenger_fees,
                COALESCE(SUM(CASE WHEN status IN ('confirmed', 'boarded', 'completed') THEN driver_fee ELSE 0 END), 0) AS total_driver_fees,
                COALESCE(SUM(CASE WHEN status IN ('confirmed', 'boarded', 'completed') THEN platform_total_fee ELSE 0 END), 0) AS total_platform_net,
                COALESCE(SUM(CASE WHEN status IN ('confirmed', 'boarded', 'completed') THEN driver_net_payout ELSE 0 END), 0) AS total_driver_payout
             FROM carpool_bookings"
        );
        return $row ?: [
            'total_bookings' => 0,
            'gross_volume' => 0,
            'total_passenger_fees' => 0,
            'total_driver_fees' => 0,
            'total_platform_net' => 0,
            'total_driver_payout' => 0,
        ];
    }
}
