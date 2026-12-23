<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class UserModel extends Model
{
    public static function findById(int $id): ?array
    {
        return Database::fetch(
            "SELECT u.*, p.nombre AS provincia_nombre, m.nombre AS municipio_nombre
             FROM usuarios u
             LEFT JOIN provincias p ON u.provincia_id = p.id
             LEFT JOIN municipios m ON u.municipio_id = m.id
             WHERE u.id = :id LIMIT 1",
            ['id' => $id]
        ) ?: null;
    }

    public static function findByPhone(string $phone): ?array
    {
        return Database::fetch(
            "SELECT * FROM usuarios WHERE telefono = :tel LIMIT 1",
            ['tel' => $phone]
        ) ?: null;
    }

    public static function createWithPhone(string $phone, string $nombre = 'Familia CuidadoresRD'): int
    {
        Database::execute(
            "INSERT INTO usuarios (telefono, nombre, rol, estado, ultimo_login)
             VALUES (:tel, :nom, 'familia', 'activo', NOW())",
            ['tel' => $phone, 'nom' => $nombre]
        );
        return (int)Database::lastInsertId();
    }

    public static function touchLastLogin(int $userId): void
    {
        Database::execute("UPDATE usuarios SET ultimo_login = NOW() WHERE id = :id", ['id' => $userId]);
    }

    public static function updateProfile(int $userId, array $data): void
    {
        Database::execute(
            "UPDATE usuarios
             SET nombre = :nombre, provincia_id = :prov, municipio_id = :muni, direccion_referencia = :dir
             WHERE id = :id",
            [
                'nombre' => $data['nombre'],
                'prov'   => (int)$data['provincia_id'],
                'muni'   => (int)$data['municipio_id'],
                'dir'    => $data['direccion_referencia'] ?? null,
                'id'     => $userId,
            ]
        );
    }

    public static function hasCareHistory(int $userId): bool
    {
        $row = Database::fetch(
            "SELECT id FROM solicitudes_servicio WHERE usuario_id = :uid LIMIT 1",
            ['uid' => $userId]
        );
        return $row !== null;
    }
}
