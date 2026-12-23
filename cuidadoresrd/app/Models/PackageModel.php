<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class PackageModel extends Model
{
    /**
     * Portada principal: SOLO niveles 1 al 4 (visible_on_main = 1).
     * Nivel 5 (Legado y Homenaje) se excluye por regla estricta de UX.
     */
    public static function getMainPackages(): array
    {
        return Database::fetchAll(
            "SELECT * FROM service_packages WHERE activo = 1 AND visible_on_main = 1 ORDER BY nivel ASC"
        );
    }

    public static function getAllActive(): array
    {
        return Database::fetchAll(
            "SELECT * FROM service_packages WHERE activo = 1 ORDER BY nivel ASC"
        );
    }

    public static function findById(int $id): ?array
    {
        return Database::fetch(
            "SELECT * FROM service_packages WHERE id = :id AND activo = 1 LIMIT 1",
            ['id' => $id]
        ) ?: null;
    }

    public static function findBySlug(string $slug): ?array
    {
        return Database::fetch(
            "SELECT * FROM service_packages WHERE slug = :slug AND activo = 1 LIMIT 1",
            ['slug' => $slug]
        ) ?: null;
    }
}
