<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class VehicleModel
{
    public function findByUser(int $userId): array
    {
        return Database::fetchAll(
            "SELECT * FROM carpool_vehicles WHERE user_id = :uid ORDER BY created_at DESC",
            ['uid' => $userId]
        );
    }

    public function findApprovedByUser(int $userId): array
    {
        return Database::fetchAll(
            "SELECT * FROM carpool_vehicles WHERE user_id = :uid AND verification_status = 'approved' ORDER BY created_at DESC",
            ['uid' => $userId]
        );
    }

    public function find(int $id): ?array
    {
        return Database::fetch(
            "SELECT v.*, u.nombre AS owner_name, u.telefono AS owner_phone, u.cedula_numero,
                    u.cedula_frontal, u.cedula_reverso, u.verificado_kyc
             FROM carpool_vehicles v
             INNER JOIN usuarios u ON u.id = v.user_id
             WHERE v.id = :id LIMIT 1",
            ['id' => $id]
        );
    }

    public function existsPlate(string $plate): bool
    {
        $row = Database::fetch(
            "SELECT id FROM carpool_vehicles WHERE UPPER(plate_number) = UPPER(:plate) LIMIT 1",
            ['plate' => trim($plate)]
        );
        return $row !== null;
    }

    public function create(array $data): int
    {
        Database::execute(
            "INSERT INTO carpool_vehicles (
                user_id, brand, model, year, color, plate_number, seats_capacity, has_ac,
                license_doc_url, registration_doc_url, vehicle_photo_url, verification_status
             ) VALUES (
                :user_id, :brand, :model, :year, :color, :plate_number, :seats_capacity, :has_ac,
                :license_doc_url, :registration_doc_url, :vehicle_photo_url, 'pending'
             )",
            [
                'user_id' => $data['user_id'],
                'brand' => $data['brand'],
                'model' => $data['model'],
                'year' => $data['year'],
                'color' => $data['color'],
                'plate_number' => strtoupper(trim($data['plate_number'])),
                'seats_capacity' => max(1, min(4, (int) $data['seats_capacity'])),
                'has_ac' => !empty($data['has_ac']) ? 1 : 0,
                'license_doc_url' => $data['license_doc_url'],
                'registration_doc_url' => $data['registration_doc_url'],
                'vehicle_photo_url' => $data['vehicle_photo_url'],
            ]
        );
        return (int) Database::lastInsertId();
    }

    public function listAllForAdmin(?string $status = null): array
    {
        $sql = "SELECT v.*, u.nombre AS owner_name, u.telefono AS owner_phone, u.cedula_numero,
                       u.cedula_frontal, u.cedula_reverso, u.verificado_kyc
                FROM carpool_vehicles v
                INNER JOIN usuarios u ON u.id = v.user_id";
        $params = [];
        if ($status !== null && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $sql .= " WHERE v.verification_status = :st";
            $params['st'] = $status;
        }
        $sql .= " ORDER BY FIELD(v.verification_status, 'pending', 'rejected', 'approved'), v.created_at DESC";
        return Database::fetchAll($sql, $params);
    }

    public function review(int $vehicleId, string $status, ?string $reason = null): void
    {
        Database::execute(
            "UPDATE carpool_vehicles
             SET verification_status = :st, rejection_reason = :reason
             WHERE id = :id",
            [
                'st' => $status,
                'reason' => $reason,
                'id' => $vehicleId,
            ]
        );
    }
}
