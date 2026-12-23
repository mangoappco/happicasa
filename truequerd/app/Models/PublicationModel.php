<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo de Publicaciones (Bienes y Talentos de TruequeRD)
 */
class PublicationModel extends Model
{
    public static function create(array $data): int
    {
        $slug = !empty($data['slug']) ? $data['slug'] : self::generateUniqueSlug($data['titulo']);

        $sql = "INSERT INTO publicaciones (
                    usuario_id, tipo, intencion, categoria_id, provincia_id, municipio_id,
                    titulo, slug, descripcion, que_busco_a_cambio, estado_bien,
                    valor_estimado_rd, valor_estimado_trukes, peso_estimado_kg,
                    imagen_principal, imagenes_galeria, permite_trueque_mixto,
                    disponible_hoy, estado
                ) VALUES (
                    :usuario_id, :tipo, :intencion, :categoria_id, :provincia_id, :municipio_id,
                    :titulo, :slug, :descripcion, :que_busco_a_cambio, :estado_bien,
                    :valor_estimado_rd, :valor_estimado_trukes, :peso_estimado_kg,
                    :imagen_principal, :imagenes_galeria, :permite_trueque_mixto,
                    :disponible_hoy, 'activa'
                )";

        Database::execute($sql, [
            'usuario_id'            => $data['usuario_id'],
            'tipo'                  => $data['tipo'],
            'intencion'             => $data['intencion'] ?? 'ofrecer',
            'categoria_id'          => $data['categoria_id'],
            'provincia_id'          => $data['provincia_id'],
            'municipio_id'          => $data['municipio_id'],
            'titulo'                => $data['titulo'],
            'slug'                  => $slug,
            'descripcion'           => $data['descripcion'],
            'que_busco_a_cambio'    => $data['que_busco_a_cambio'],
            'estado_bien'           => $data['estado_bien'] ?? 'buen_estado',
            'valor_estimado_rd'     => !empty($data['valor_estimado_rd']) ? (float)$data['valor_estimado_rd'] : null,
            'valor_estimado_trukes' => !empty($data['valor_estimado_trukes']) ? (float)$data['valor_estimado_trukes'] : null,
            'peso_estimado_kg'      => !empty($data['peso_estimado_kg']) ? (float)$data['peso_estimado_kg'] : 1.0,
            'imagen_principal'      => $data['imagen_principal'],
            'imagenes_galeria'      => !empty($data['imagenes_galeria']) ? json_encode($data['imagenes_galeria']) : null,
            'permite_trueque_mixto' => isset($data['permite_trueque_mixto']) ? (int)$data['permite_trueque_mixto'] : 1,
            'disponible_hoy'        => !empty($data['disponible_hoy']) ? 1 : 0
        ]);

        return (int)Database::lastInsertId();
    }

    public static function findById(int $id): ?array
    {
        $sql = "SELECT p.*, 
                       u.nombre AS autor_nombre, u.telefono AS autor_telefono, u.avatar AS autor_avatar,
                       u.kyc_nivel AS autor_kyc_nivel, u.kyc_estado AS autor_kyc_estado,
                       u.reputacion_puntos AS autor_reputacion, u.calificacion_promedio AS autor_calificacion,
                       u.total_trueques_completados AS autor_trueques,
                       u.es_comercio_b2b AS autor_es_b2b, u.nombre_comercio AS autor_nombre_comercio, u.b2b_slug AS autor_b2b_slug,
                       pr.nombre AS provincia_nombre, pr.region AS provincia_region,
                       m.nombre AS municipio_nombre,
                       c.nombre AS categoria_nombre, c.icono AS categoria_icono
                FROM publicaciones p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                INNER JOIN provincias pr ON p.provincia_id = pr.id
                INNER JOIN municipios m ON p.municipio_id = m.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.id = :id
                LIMIT 1";

        return Database::fetch($sql, ['id' => $id]);
    }

    public static function findBySlug(string $slug): ?array
    {
        $sql = "SELECT p.*, 
                       u.nombre AS autor_nombre, u.telefono AS autor_telefono, u.avatar AS autor_avatar,
                       u.kyc_nivel AS autor_kyc_nivel, u.kyc_estado AS autor_kyc_estado,
                       u.reputacion_puntos AS autor_reputacion, u.calificacion_promedio AS autor_calificacion,
                       u.total_trueques_completados AS autor_trueques,
                       u.es_comercio_b2b AS autor_es_b2b, u.nombre_comercio AS autor_nombre_comercio, u.b2b_slug AS autor_b2b_slug,
                       pr.nombre AS provincia_nombre, pr.region AS provincia_region,
                       m.nombre AS municipio_nombre,
                       c.nombre AS categoria_nombre, c.icono AS categoria_icono
                FROM publicaciones p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                INNER JOIN provincias pr ON p.provincia_id = pr.id
                INNER JOIN municipios m ON p.municipio_id = m.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.slug = :slug
                LIMIT 1";

        return Database::fetch($sql, ['slug' => $slug]);
    }

    /**
     * Construye las condiciones WHERE y parámetros preparados para búsqueda y conteo
     */
    private static function buildSearchWhere(array $filters): array
    {
        $conditions = ["p.estado = 'activa'"];
        $params = [];

        if (!empty($filters['provincia_id'])) {
            $conditions[] = "p.provincia_id = :provincia_id";
            $params['provincia_id'] = (int)$filters['provincia_id'];
        }

        if (!empty($filters['municipio_id'])) {
            $conditions[] = "p.municipio_id = :municipio_id";
            $params['municipio_id'] = (int)$filters['municipio_id'];
        }

        if (!empty($filters['tipo']) && in_array($filters['tipo'], ['bien', 'talento', 'donacion', 'voluntariado'], true)) {
            $conditions[] = "p.tipo = :tipo";
            $params['tipo'] = $filters['tipo'];
        }

        if (!empty($filters['intencion']) && in_array($filters['intencion'], ['ofrecer', 'necesito'], true)) {
            $conditions[] = "p.intencion = :intencion";
            $params['intencion'] = $filters['intencion'];
        }

        if (!empty($filters['categoria_id'])) {
            $conditions[] = "p.categoria_id = :categoria_id";
            $params['categoria_id'] = (int)$filters['categoria_id'];
        }

        if (!empty($filters['disponible_hoy'])) {
            $conditions[] = "p.disponible_hoy = 1";
        }

        if (!empty($filters['b2b'])) {
            $conditions[] = "u.es_comercio_b2b = 1";
        }

        if (!empty($filters['rango_precio'])) {
            $rangeCond = match ($filters['rango_precio']) {
                'gratis'     => "(p.valor_estimado_rd IS NULL OR p.valor_estimado_rd = 0 OR p.tipo IN ('donacion', 'voluntariado'))",
                '0-1000'     => "(p.valor_estimado_rd > 0 AND p.valor_estimado_rd <= 1000)",
                '1000-5000'  => "(p.valor_estimado_rd > 1000 AND p.valor_estimado_rd <= 5000)",
                '5000-15000' => "(p.valor_estimado_rd > 5000 AND p.valor_estimado_rd <= 15000)",
                '15000+'     => "(p.valor_estimado_rd > 15000)",
                default      => null
            };
            if ($rangeCond !== null) {
                $conditions[] = $rangeCond;
            }
        }

        if (!empty($filters['q'])) {
            $term = '%' . trim($filters['q']) . '%';
            $conditions[] = "(p.titulo LIKE :q1 OR p.descripcion LIKE :q2 OR p.que_busco_a_cambio LIKE :q3)";
            $params['q1'] = $term;
            $params['q2'] = $term;
            $params['q3'] = $term;
        }

        return [implode(' AND ', $conditions), $params];
    }

    public static function search(array $filters = [], int $limit = 24, int $offset = 0): array
    {
        [$where, $params] = self::buildSearchWhere($filters);

        $sql = "SELECT p.*, 
                       u.nombre AS autor_nombre, u.avatar AS autor_avatar,
                       u.kyc_nivel AS autor_kyc_nivel, u.kyc_estado AS autor_kyc_estado,
                       u.reputacion_puntos AS autor_reputacion,
                       u.es_comercio_b2b AS autor_es_b2b, u.nombre_comercio AS autor_nombre_comercio, u.b2b_slug AS autor_b2b_slug,
                       pr.nombre AS provincia_nombre,
                       m.nombre AS municipio_nombre,
                       c.nombre AS categoria_nombre, c.icono AS categoria_icono
                FROM publicaciones p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                INNER JOIN provincias pr ON p.provincia_id = pr.id
                INNER JOIN municipios m ON p.municipio_id = m.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE $where
                ORDER BY p.disponible_hoy DESC, p.destacada_hasta DESC, p.id DESC
                LIMIT $limit OFFSET $offset";

        return Database::fetchAll($sql, $params);
    }

    public static function countSearch(array $filters = []): int
    {
        [$where, $params] = self::buildSearchWhere($filters);
        $sql = "SELECT COUNT(*) FROM publicaciones p INNER JOIN usuarios u ON p.usuario_id = u.id WHERE $where";

        return (int)Database::fetchColumn($sql, $params);
    }

    public static function getUserPublications(int $userId): array
    {
        $sql = "SELECT p.*, pr.nombre AS provincia_nombre, m.nombre AS municipio_nombre, c.nombre AS categoria_nombre
                FROM publicaciones p
                INNER JOIN provincias pr ON p.provincia_id = pr.id
                INNER JOIN municipios m ON p.municipio_id = m.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.usuario_id = :uid AND p.estado != 'eliminada'
                ORDER BY p.id DESC";

        return Database::fetchAll($sql, ['uid' => $userId]);
    }

    public static function incrementViews(int $id): void
    {
        Database::execute("UPDATE publicaciones SET visualizaciones = visualizaciones + 1 WHERE id = :id", ['id' => $id]);
    }

    public static function generateUniqueSlug(string $title): string
    {
        // Convertir a minúsculas y caracteres amigables
        $slug = mb_strtolower(trim($title), 'UTF-8');
        $slug = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $slug);
        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
        $slug = trim($slug, '-');

        if (empty($slug)) {
            $slug = 'publicacion';
        }

        // Asegurar que sea único
        $base = $slug;
        $counter = 1;
        while (true) {
            $exists = Database::fetch("SELECT id FROM publicaciones WHERE slug = :s LIMIT 1", ['s' => $slug]);
            if (!$exists) {
                break;
            }
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
