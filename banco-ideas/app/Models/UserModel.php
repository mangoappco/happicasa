<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Modelo de Usuarios y Perfiles Enriquecidos para Banco de Ideas RD
 */
class UserModel
{
    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT u.*, p.nombre AS provincia_nombre, m.nombre AS municipio_nombre
            FROM usuarios u
            LEFT JOIN provincias p ON p.id = u.provincia_id
            LEFT JOIN municipios m ON m.id = u.municipio_id
            WHERE u.id = :id
            LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByPhone(string $phone): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE telefono = :tel LIMIT 1");
        $stmt->execute(['tel' => $phone]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findOrCreateByPhone(string $phone, string $defaultName = 'Miembro RD'): array
    {
        $existing = self::findByPhone($phone);
        if ($existing) {
            return $existing;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO usuarios (nombre, telefono, rol, provincia_id, municipio_id, verificado)
            VALUES (:nombre, :telefono, 'miembro', 1, 1, 0)
        ");
        $stmt->execute([
            'nombre'   => $defaultName,
            'telefono' => $phone,
        ]);

        return self::findById((int)$pdo->lastInsertId()) ?? [];
    }

    public static function touchLastLogin(int $userId): void
    {
        $pdo = Database::getConnection();
        $pdo->prepare("UPDATE usuarios SET updated_at = NOW() WHERE id = :id")->execute(['id' => $userId]);
    }

    public static function getUsersForAdmin(): array
    {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT u.id, u.nombre, u.telefono, u.rol, u.estado, u.created_at, p.nombre AS provincia_nombre
            FROM usuarios u
            LEFT JOIN provincias p ON p.id = u.provincia_id
            ORDER BY u.id ASC
        ")->fetchAll();
    }

    public static function setStatus(int $userId, string $status): bool
    {
        if (!in_array($status, ['activo', 'suspendido'], true)) {
            return false;
        }
        $pdo = Database::getConnection();
        return $pdo->prepare("UPDATE usuarios SET estado = :st WHERE id = :id AND rol <> 'admin'")
            ->execute(['st' => $status, 'id' => $userId]);
    }

    public static function updateProfile(int $userId, array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE usuarios
            SET nombre = :nombre,
                provincia_id = :provincia_id,
                municipio_id = :municipio_id,
                areas_interes = :areas_interes,
                habilidades = :habilidades,
                biografia = :biografia,
                avatar = COALESCE(:avatar, avatar)
            WHERE id = :id
        ");
        return $stmt->execute([
            'nombre'        => $data['nombre'],
            'provincia_id'  => $data['provincia_id'] ?: null,
            'municipio_id'  => $data['municipio_id'] ?: null,
            'areas_interes' => $data['areas_interes'] ?: null,
            'habilidades'   => $data['habilidades'] ?: null,
            'biografia'     => $data['biografia'] ?: null,
            'avatar'        => $data['avatar'] ?? null,
            'id'            => $userId,
        ]);
    }
}
