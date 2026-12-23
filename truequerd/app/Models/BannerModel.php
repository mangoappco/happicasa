<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo para M3: Banners de Publicidad Local Hipersegmentada
 */
class BannerModel extends Model
{
    /**
     * Obtener banners activos hipersegmentados para el catálogo
     */
    public static function getActiveBanners(?int $provinciaId = null, ?int $categoriaId = null, string $posicion = 'top_catalogo', int $limit = 3): array
    {
        $sql = "SELECT b.*, p.nombre AS provincia_nombre, c.nombre AS categoria_nombre
                FROM banners_publicidad b
                LEFT JOIN provincias p ON b.provincia_id = p.id
                LEFT JOIN categorias c ON b.categoria_id = c.id
                WHERE b.activo = 1
                  AND b.posicion = :posicion
                  AND b.fecha_inicio <= CURDATE()
                  AND b.fecha_fin >= CURDATE()
                  AND (b.provincia_id IS NULL OR b.provincia_id = :provincia_id)
                  AND (b.categoria_id IS NULL OR b.categoria_id = :categoria_id)
                ORDER BY RAND()
                LIMIT $limit";

        $banners = Database::fetchAll($sql, [
            'posicion'     => $posicion,
            'provincia_id' => $provinciaId,
            'categoria_id' => $categoriaId
        ]);

        // Registrar impresiones si se encontraron
        if (!empty($banners)) {
            $ids = array_column($banners, 'id');
            $inClause = implode(',', array_map('intval', $ids));
            Database::execute("UPDATE banners_publicidad SET impresiones = impresiones + 1 WHERE id IN ($inClause)");
        }

        return $banners;
    }

    /**
     * Listar todos los banners para el panel de administración
     */
    public static function getAll(): array
    {
        $sql = "SELECT b.*, p.nombre AS provincia_nombre, c.nombre AS categoria_nombre
                FROM banners_publicidad b
                LEFT JOIN provincias p ON b.provincia_id = p.id
                LEFT JOIN categorias c ON b.categoria_id = c.id
                ORDER BY b.id DESC";

        return Database::fetchAll($sql);
    }

    /**
     * Buscar banner por ID
     */
    public static function findById(int $id): ?array
    {
        $sql = "SELECT b.*, p.nombre AS provincia_nombre, c.nombre AS categoria_nombre
                FROM banners_publicidad b
                LEFT JOIN provincias p ON b.provincia_id = p.id
                LEFT JOIN categorias c ON b.categoria_id = c.id
                WHERE b.id = :id
                LIMIT 1";

        return Database::fetch($sql, ['id' => $id]);
    }

    /**
     * Crear nuevo banner publicitario
     */
    public static function create(array $data): int
    {
        $sql = "INSERT INTO banners_publicidad (
                    anunciante_nombre, titulo, imagen_desktop, imagen_mobile,
                    enlace_url, posicion, provincia_id, municipio_id, categoria_id,
                    fecha_inicio, fecha_fin, activo
                ) VALUES (
                    :anunciante_nombre, :titulo, :imagen_desktop, :imagen_mobile,
                    :enlace_url, :posicion, :provincia_id, :municipio_id, :categoria_id,
                    :fecha_inicio, :fecha_fin, :activo
                )";

        Database::execute($sql, [
            'anunciante_nombre' => $data['anunciante_nombre'],
            'titulo'            => $data['titulo'],
            'imagen_desktop'    => $data['imagen_desktop'],
            'imagen_mobile'     => $data['imagen_mobile'] ?? null,
            'enlace_url'        => $data['enlace_url'],
            'posicion'          => $data['posicion'] ?? 'top_catalogo',
            'provincia_id'      => !empty($data['provincia_id']) ? (int)$data['provincia_id'] : null,
            'municipio_id'      => !empty($data['municipio_id']) ? (int)$data['municipio_id'] : null,
            'categoria_id'      => !empty($data['categoria_id']) ? (int)$data['categoria_id'] : null,
            'fecha_inicio'      => $data['fecha_inicio'] ?? date('Y-m-d'),
            'fecha_fin'         => $data['fecha_fin'] ?? date('Y-m-d', strtotime('+30 days')),
            'activo'            => isset($data['activo']) ? (int)$data['activo'] : 1
        ]);

        return (int)Database::lastInsertId();
    }

    /**
     * Alternar estado activo/inactivo
     */
    public static function toggle(int $id): bool
    {
        $sql = "UPDATE banners_publicidad SET activo = IF(activo = 1, 0, 1) WHERE id = :id";
        return Database::execute($sql, ['id' => $id]) > 0;
    }

    /**
     * Eliminar banner
     */
    public static function delete(int $id): bool
    {
        return Database::execute("DELETE FROM banners_publicidad WHERE id = :id", ['id' => $id]) > 0;
    }

    /**
     * Registrar click en un banner y retornar la URL de destino
     */
    public static function trackClick(int $id): ?string
    {
        $banner = self::findById($id);
        if (!$banner) {
            return null;
        }

        Database::execute("UPDATE banners_publicidad SET clicks = clicks + 1 WHERE id = :id", ['id' => $id]);
        return $banner['enlace_url'];
    }
}
