<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo de Usuarios para AmorPeludo
 */
class UserModel extends Model
{
    public static function findById(int $id): ?array
    {
        $sql = "SELECT u.*, p.nombre AS provincia_nombre, m.nombre AS municipio_nombre
                FROM usuarios u
                LEFT JOIN provincias p ON u.provincia_id = p.id
                LEFT JOIN municipios m ON u.municipio_id = m.id
                WHERE u.id = :id
                LIMIT 1";
        return Database::fetch($sql, ['id' => $id]);
    }

    public static function findByPhone(string $phone): ?array
    {
        $sql = "SELECT * FROM usuarios WHERE telefono = :telefono LIMIT 1";
        return Database::fetch($sql, ['telefono' => $phone]);
    }

    public static function createWithPhone(string $phone, ?string $nombre = null): int
    {
        $cleanDigits = preg_replace('/\D/', '', $phone);
        $defaultName = $nombre ?: 'Miembro ' . substr($cleanDigits, -4);

        Database::execute(
            "INSERT INTO usuarios (telefono, nombre, rol, estado) VALUES (:tel, :nombre, 'usuario', 'activo')",
            ['tel' => $phone, 'nombre' => $defaultName]
        );

        return (int)Database::lastInsertId();
    }

    public static function touchLastLogin(int $id): void
    {
        Database::execute("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = :id", ['id' => $id]);
    }

    public static function updateBasicInfo(int $id, array $data): bool
    {
        $sql = "UPDATE usuarios SET
                    nombre = :nombre,
                    provincia_id = :provincia_id,
                    municipio_id = :municipio_id,
                    direccion_referencia = :direccion_referencia,
                    bio = :bio,
                    actualizado_en = NOW()
                WHERE id = :id";

        return Database::execute($sql, [
            'id'                   => $id,
            'nombre'               => $data['nombre'],
            'provincia_id'         => !empty($data['provincia_id']) ? (int)$data['provincia_id'] : null,
            'municipio_id'         => !empty($data['municipio_id']) ? (int)$data['municipio_id'] : null,
            'direccion_referencia' => $data['direccion_referencia'] ?? null,
            'bio'                  => $data['bio'] ?? null
        ]) >= 0;
    }
}
