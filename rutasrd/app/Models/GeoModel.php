<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo de Geolocalización para República Dominicana
 */
class GeoModel extends Model
{
    public static function getProvinces(): array
    {
        return self::getProvincias();
    }

    public static function getMunicipalities(int $provinciaId): array
    {
        return self::getMunicipiosByProvincia($provinciaId);
    }

    public static function getProvincias(): array
    {
        return Database::fetchAll("SELECT * FROM provincias ORDER BY nombre ASC");
    }

    public static function getMunicipiosByProvincia(int $provinciaId): array
    {
        return Database::fetchAll(
            "SELECT * FROM municipios WHERE provincia_id = :pid ORDER BY es_cabecera DESC, nombre ASC",
            ['pid' => $provinciaId]
        );
    }

    public static function getZonasSeguras(int $provinciaId, ?int $municipioId = null): array
    {
        if ($municipioId !== null && $municipioId > 0) {
            return Database::fetchAll(
                "SELECT * FROM zonas_seguras WHERE provincia_id = :pid AND municipio_id = :mid AND activo = 1 ORDER BY nombre ASC",
                ['pid' => $provinciaId, 'mid' => $municipioId]
            );
        }

        return Database::fetchAll(
            "SELECT * FROM zonas_seguras WHERE provincia_id = :pid AND activo = 1 ORDER BY nombre ASC",
            ['pid' => $provinciaId]
        );
    }
}
