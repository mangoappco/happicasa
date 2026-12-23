<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo de Categorías de Economía Circular
 */
class CategoryModel extends Model
{
    public static function getAllActive(?string $tipo = null): array
    {
        if ($tipo !== null && in_array($tipo, ['bien', 'talento'], true)) {
            $sql = "SELECT * FROM categorias 
                    WHERE activo = 1 AND (tipo_permitido = :tipo OR tipo_permitido = 'ambos')
                    ORDER BY orden ASC, nombre ASC";
            return Database::fetchAll($sql, ['tipo' => $tipo]);
        }

        return Database::fetchAll("SELECT * FROM categorias WHERE activo = 1 ORDER BY orden ASC, nombre ASC");
    }

    public static function findById(int $id): ?array
    {
        return Database::fetch("SELECT * FROM categorias WHERE id = :id LIMIT 1", ['id' => $id]);
    }
}
