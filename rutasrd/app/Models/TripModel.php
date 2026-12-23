<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class TripModel
{
    public function search(array $filters = []): array
    {
        $where = ["t.status IN ('open', 'full')"];
        $params = [];

        if (!empty($filters['origin'])) {
            $where[] = "t.origin_city LIKE :origin";
            $params['origin'] = '%' . trim((string) $filters['origin']) . '%';
        }
        if (!empty($filters['destination'])) {
            $where[] = "t.destination_city LIKE :destination";
            $params['destination'] = '%' . trim((string) $filters['destination']) . '%';
        }
        if (!empty($filters['date'])) {
            $where[] = "DATE(t.departure_datetime) = :dep_date";
            $params['dep_date'] = trim((string) $filters['date']);
        }
        if (!empty($filters['seats'])) {
            $where[] = "t.available_seats >= :seats";
            $params['seats'] = max(1, min(4, (int) $filters['seats']));
        }
        if (!empty($filters['max_price'])) {
            $where[] = "t.base_price_per_seat <= :max_price";
            $params['max_price'] = (float) $filters['max_price'];
        }
        if (!empty($filters['women_only'])) {
            $where[] = "JSON_EXTRACT(t.preferences, '$.women_only') = true";
        }
        if (!empty($filters['has_ac'])) {
            $where[] = "v.has_ac = 1";
        }
        if (!empty($filters['instant_only'])) {
            $where[] = "t.instant_booking = 1";
        }
        if (!empty($filters['accepts_children'])) {
            $where[] = "JSON_EXTRACT(t.preferences, '$.children') = true";
        }
        if (!empty($filters['accepts_seniors'])) {
            $where[] = "JSON_EXTRACT(t.preferences, '$.seniors') = true";
        }

        $sql = "SELECT t.*,
                       u.nombre AS driver_name, u.avatar AS driver_avatar, u.calificacion_promedio AS driver_rating,
                       u.verificado_kyc AS driver_kyc, u.advertencias_cancelacion AS driver_warnings,
                       v.brand AS vehicle_brand, v.model AS vehicle_model, v.year AS vehicle_year,
                       v.color AS vehicle_color, v.has_ac AS vehicle_has_ac, v.vehicle_photo_url
                FROM carpool_trips t
                INNER JOIN usuarios u ON u.id = t.driver_id
                INNER JOIN carpool_vehicles v ON v.id = t.vehicle_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY t.departure_datetime ASC";

        return Database::fetchAll($sql, $params);
    }

    public function findDetail(int $tripId): ?array
    {
        return Database::fetch(
            "SELECT t.*,
                    u.nombre AS driver_name, u.telefono AS driver_phone, u.avatar AS driver_avatar,
                    u.calificacion_promedio AS driver_rating, u.verificado_kyc AS driver_kyc,
                    u.advertencias_cancelacion AS driver_warnings,
                    v.brand AS vehicle_brand, v.model AS vehicle_model, v.year AS vehicle_year,
                    v.color AS vehicle_color, v.plate_number AS vehicle_plate, v.has_ac AS vehicle_has_ac,
                    v.vehicle_photo_url, v.seats_capacity AS vehicle_capacity
             FROM carpool_trips t
             INNER JOIN usuarios u ON u.id = t.driver_id
             INNER JOIN carpool_vehicles v ON v.id = t.vehicle_id
             WHERE t.id = :id LIMIT 1",
            ['id' => $tripId]
        );
    }

    public function countTripsForVehicleOnDate(int $vehicleId, string $dateYmd): int
    {
        $row = Database::fetch(
            "SELECT COUNT(*) AS cnt
             FROM carpool_trips
             WHERE vehicle_id = :vid
               AND DATE(departure_datetime) = :dt
               AND status <> 'cancelled'",
            ['vid' => $vehicleId, 'dt' => $dateYmd]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    public function create(array $data): int
    {
        $seats = max(1, min(4, (int) $data['total_seats']));
        Database::execute(
            "INSERT INTO carpool_trips (
                driver_id, vehicle_id, origin_city, origin_landmark,
                destination_city, destination_landmark, waypoints, departure_datetime,
                is_recurring, recurring_days, total_seats, available_seats,
                base_price_per_seat, instant_booking, preferences, notes, status
             ) VALUES (
                :driver_id, :vehicle_id, :origin_city, :origin_landmark,
                :destination_city, :destination_landmark, :waypoints, :departure_datetime,
                :is_recurring, :recurring_days, :total_seats, :available_seats,
                :base_price_per_seat, :instant_booking, :preferences, :notes, 'open'
             )",
            [
                'driver_id' => $data['driver_id'],
                'vehicle_id' => $data['vehicle_id'],
                'origin_city' => $data['origin_city'],
                'origin_landmark' => $data['origin_landmark'],
                'destination_city' => $data['destination_city'],
                'destination_landmark' => $data['destination_landmark'],
                'waypoints' => $data['waypoints'] ? json_encode($data['waypoints'], JSON_UNESCAPED_UNICODE) : null,
                'departure_datetime' => $data['departure_datetime'],
                'is_recurring' => !empty($data['is_recurring']) ? 1 : 0,
                'recurring_days' => !empty($data['recurring_days']) ? json_encode($data['recurring_days'], JSON_UNESCAPED_UNICODE) : null,
                'total_seats' => $seats,
                'available_seats' => $seats,
                'base_price_per_seat' => round((float) $data['base_price_per_seat'], 2),
                'instant_booking' => !empty($data['instant_booking']) ? 1 : 0,
                'preferences' => json_encode($data['preferences'] ?? [], JSON_UNESCAPED_UNICODE),
                'notes' => $data['notes'] ?? null,
            ]
        );
        return (int) Database::lastInsertId();
    }

    public function listByDriver(int $driverId): array
    {
        return Database::fetchAll(
            "SELECT t.*, v.brand AS vehicle_brand, v.model AS vehicle_model, v.plate_number AS vehicle_plate
             FROM carpool_trips t
             INNER JOIN carpool_vehicles v ON v.id = t.vehicle_id
             WHERE t.driver_id = :uid
             ORDER BY t.departure_datetime DESC",
            ['uid' => $driverId]
        );
    }

    public function updateStatus(int $tripId, string $status): void
    {
        Database::execute(
            "UPDATE carpool_trips SET status = :st WHERE id = :id",
            ['st' => $status, 'id' => $tripId]
        );
    }

    public function adjustAvailableSeats(int $tripId, int $delta): void
    {
        Database::execute(
            "UPDATE carpool_trips
             SET available_seats = GREATEST(0, LEAST(total_seats, available_seats + :delta)),
                 status = CASE
                     WHEN status IN ('completed', 'cancelled', 'in_progress') THEN status
                     WHEN GREATEST(0, LEAST(total_seats, available_seats + :delta2)) = 0 THEN 'full'
                     ELSE 'open'
                 END
             WHERE id = :id",
            ['delta' => $delta, 'delta2' => $delta, 'id' => $tripId]
        );
    }

    public function listActiveForAdmin(): array
    {
        return Database::fetchAll(
            "SELECT t.*, u.nombre AS driver_name, u.advertencias_cancelacion,
                    v.brand AS vehicle_brand, v.model AS vehicle_model, v.plate_number,
                    (SELECT COUNT(*) FROM carpool_bookings b WHERE b.trip_id = t.id AND b.status IN ('confirmed', 'boarded')) AS confirmed_bookings
             FROM carpool_trips t
             INNER JOIN usuarios u ON u.id = t.driver_id
             INNER JOIN carpool_vehicles v ON v.id = t.vehicle_id
             ORDER BY FIELD(t.status, 'in_progress', 'open', 'full', 'completed', 'cancelled'), t.departure_datetime DESC
             LIMIT 50"
        );
    }
}
