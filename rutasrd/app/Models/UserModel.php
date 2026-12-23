<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class UserModel
{
    public static function findById(int $id): ?array
    {
        return Database::fetch(
            "SELECT u.*, p.nombre AS provincia_nombre, m.nombre AS municipio_nombre
             FROM usuarios u
             LEFT JOIN provincias p ON p.id = u.provincia_id
             LEFT JOIN municipios m ON m.id = u.municipio_id
             WHERE u.id = :id LIMIT 1",
            ['id' => $id]
        );
    }

    public function find(int $id): ?array
    {
        return self::findById($id);
    }

    public static function findByPhone(string $phone): ?array
    {
        return Database::fetch(
            "SELECT u.*, p.nombre AS provincia_nombre, m.nombre AS municipio_nombre
             FROM usuarios u
             LEFT JOIN provincias p ON p.id = u.provincia_id
             LEFT JOIN municipios m ON m.id = u.municipio_id
             WHERE u.telefono = :tel LIMIT 1",
            ['tel' => $phone]
        );
    }

    public static function createWithPhone(string $phone): int
    {
        Database::execute(
            "INSERT INTO usuarios (nombre, telefono, provincia_id, municipio_id, rol, estado)
             VALUES (:nombre, :telefono, 1, 1, 'miembro', 'activo')",
            [
                'nombre' => 'Miembro ' . substr(preg_replace('/\D/', '', $phone), -4),
                'telefono' => $phone,
            ]
        );
        return (int) Database::lastInsertId();
    }

    public static function touchLastLogin(int $userId): void
    {
        Database::execute(
            "UPDATE usuarios SET updated_at = CURRENT_TIMESTAMP WHERE id = :id",
            ['id' => $userId]
        );
    }

    public function create(array $data): int
    {
        Database::execute(
            "INSERT INTO usuarios (nombre, telefono, provincia_id, municipio_id, rol, estado)
             VALUES (:nombre, :telefono, :provincia_id, :municipio_id, :rol, 'activo')",
            [
                'nombre' => $data['nombre'],
                'telefono' => $data['telefono'],
                'provincia_id' => $data['provincia_id'] ?? 1,
                'municipio_id' => $data['municipio_id'] ?? 1,
                'rol' => $data['rol'] ?? 'miembro',
            ]
        );
        return (int) Database::lastInsertId();
    }

    public function updateKyc(int $userId, array $data): void
    {
        Database::execute(
            "UPDATE usuarios
             SET cedula_numero = COALESCE(:ced, cedula_numero),
                 cedula_frontal = COALESCE(:front, cedula_frontal),
                 cedula_reverso = COALESCE(:rev, cedula_reverso),
                 verificado_kyc = 0
             WHERE id = :id",
            [
                'ced' => $data['cedula_numero'] ?? null,
                'front' => $data['cedula_frontal'] ?? null,
                'rev' => $data['cedula_reverso'] ?? null,
                'id' => $userId,
            ]
        );
    }

    public function setKycApproved(int $userId, bool $approved): void
    {
        Database::execute(
            "UPDATE usuarios SET verificado_kyc = :val WHERE id = :id",
            ['val' => $approved ? 1 : 0, 'id' => $userId]
        );
    }

    public function incrementCancellationWarning(int $userId): void
    {
        Database::execute(
            "UPDATE usuarios SET advertencias_cancelacion = advertencias_cancelacion + 1 WHERE id = :id",
            ['id' => $userId]
        );
    }

    public function recalculateRating(int $userId): void
    {
        Database::execute(
            "UPDATE usuarios u
             SET calificacion_promedio = COALESCE(
                 (SELECT ROUND(AVG(r.rating), 2) FROM carpool_reviews r WHERE r.reviewed_user_id = u.id),
                 5.00
             )
             WHERE u.id = :id",
            ['id' => $userId]
        );
    }
}
