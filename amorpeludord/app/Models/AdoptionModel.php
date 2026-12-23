<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo para Catálogo de Adopción y Solicitudes Estructuradas (Fase 2)
 */
class AdoptionModel extends Model
{
    public static function search(array $filters = [], int $limit = 24, int $offset = 0): array
    {
        [$whereSql, $params] = self::buildFilterQuery($filters);

        $sql = "SELECT a.*,
                       u.nombre AS publicador_nombre,
                       u.avatar AS publicador_avatar,
                       u.telefono AS publicador_telefono,
                       pr.nombre AS provincia_nombre,
                       mu.nombre AS municipio_nombre
                FROM adopciones_publicaciones a
                INNER JOIN usuarios u ON a.usuario_id = u.id
                INNER JOIN provincias pr ON a.provincia_id = pr.id
                INNER JOIN municipios mu ON a.municipio_id = mu.id
                {$whereSql}
                ORDER BY (a.estado = 'disponible') DESC, a.creado_en DESC
                LIMIT :limit OFFSET :offset";

        $params['limit'] = $limit;
        $params['offset'] = $offset;

        return Database::fetchAll($sql, $params);
    }

    public static function countSearch(array $filters = []): int
    {
        [$whereSql, $params] = self::buildFilterQuery($filters);
        $sql = "SELECT COUNT(*) AS total
                FROM adopciones_publicaciones a
                INNER JOIN usuarios u ON a.usuario_id = u.id
                {$whereSql}";
        $row = Database::fetch($sql, $params);
        return (int)($row['total'] ?? 0);
    }

    private static function buildFilterQuery(array $filters): array
    {
        $where = ["a.estado IN ('disponible', 'en_proceso')"];
        $params = [];

        if (!empty($filters['especie']) && in_array($filters['especie'], ['perro', 'gato', 'otro'], true)) {
            $where[] = "a.especie = :especie";
            $params['especie'] = $filters['especie'];
        }

        if (!empty($filters['tamano']) && in_array($filters['tamano'], ['pequeno', 'mediano', 'grande'], true)) {
            $where[] = "a.tamano = :tamano";
            $params['tamano'] = $filters['tamano'];
        }

        if (!empty($filters['sexo']) && in_array($filters['sexo'], ['macho', 'hembra'], true)) {
            $where[] = "a.sexo = :sexo";
            $params['sexo'] = $filters['sexo'];
        }

        if (!empty($filters['provincia_id'])) {
            $where[] = "a.provincia_id = :prov_id";
            $params['prov_id'] = (int)$filters['provincia_id'];
        }

        if (!empty($filters['municipio_id'])) {
            $where[] = "a.municipio_id = :muni_id";
            $params['muni_id'] = (int)$filters['municipio_id'];
        }

        if (!empty($filters['vacunado'])) {
            $where[] = "a.vacunado = 1";
        }

        if (!empty($filters['esterilizado'])) {
            $where[] = "a.esterilizado = 1";
        }

        if (!empty($filters['q'])) {
            $where[] = "(a.nombre_peludo LIKE :q1 OR a.raza LIKE :q2 OR a.descripcion LIKE :q3)";
            $qVal = '%' . trim((string)$filters['q']) . '%';
            $params['q1'] = $qVal;
            $params['q2'] = $qVal;
            $params['q3'] = $qVal;
        }

        return ['WHERE ' . implode(' AND ', $where), $params];
    }

    public static function findBySlug(string $slug): ?array
    {
        $sql = "SELECT a.*,
                       u.nombre AS publicador_nombre,
                       u.avatar AS publicador_avatar,
                       u.telefono AS publicador_telefono,
                       pr.nombre AS provincia_nombre,
                       mu.nombre AS municipio_nombre
                FROM adopciones_publicaciones a
                INNER JOIN usuarios u ON a.usuario_id = u.id
                INNER JOIN provincias pr ON a.provincia_id = pr.id
                INNER JOIN municipios mu ON a.municipio_id = mu.id
                WHERE a.slug = :slug
                LIMIT 1";
        return Database::fetch($sql, ['slug' => $slug]) ?: null;
    }

    public static function createPublication(array $data): int
    {
        $baseSlug = self::slugify((string)$data['nombre_peludo'] . '-' . ($data['raza'] ?: $data['especie']));
        $slug = $baseSlug;
        $i = 1;
        while (Database::fetch("SELECT id FROM adopciones_publicaciones WHERE slug = :s", ['s' => $slug])) {
            $slug = $baseSlug . '-' . (++$i);
        }

        $sql = "INSERT INTO adopciones_publicaciones (
                    usuario_id, nombre_peludo, slug, especie, raza, tamano, sexo, edad_aprox,
                    provincia_id, municipio_id, descripcion, vacunado, desparasitado, esterilizado,
                    foto_principal, estado
                ) VALUES (
                    :uid, :nombre, :slug, :especie, :raza, :tamano, :sexo, :edad,
                    :prov_id, :muni_id, :descr, :vac, :desp, :est,
                    :foto, 'disponible'
                )";

        Database::execute($sql, [
            'uid'     => (int)$data['usuario_id'],
            'nombre'  => $data['nombre_peludo'],
            'slug'    => $slug,
            'especie' => $data['especie'],
            'raza'    => $data['raza'] ?: null,
            'tamano'  => $data['tamano'],
            'sexo'    => $data['sexo'],
            'edad'    => $data['edad_aprox'],
            'prov_id' => (int)$data['provincia_id'],
            'muni_id' => (int)$data['municipio_id'],
            'descr'   => $data['descripcion'],
            'vac'     => !empty($data['vacunado']) ? 1 : 0,
            'desp'    => !empty($data['desparasitado']) ? 1 : 0,
            'est'     => !empty($data['esterilizado']) ? 1 : 0,
            'foto'    => $data['foto_principal'] ?? null
        ]);

        return (int)Database::lastInsertId();
    }

    public static function hasPendingRequest(int $publicacionId, int $solicitanteId): bool
    {
        $row = Database::fetch(
            "SELECT id FROM adopciones_solicitudes
             WHERE publicacion_id = :pid AND solicitante_id = :uid AND estado IN ('pendiente', 'en_revision')
             LIMIT 1",
            ['pid' => $publicacionId, 'uid' => $solicitanteId]
        );
        return $row !== null;
    }

    public static function createRequest(array $data): int
    {
        $sql = "INSERT INTO adopciones_solicitudes (
                    publicacion_id, solicitante_id, tipo_vivienda, tiene_patio_cerrado,
                    otros_animales, experiencia_previa, motivo_adopcion, estado
                ) VALUES (
                    :pid, :uid, :vivienda, :patio, :otros, :exp, :motivo, 'pendiente'
                )";

        Database::execute($sql, [
            'pid'      => (int)$data['publicacion_id'],
            'uid'      => (int)$data['solicitante_id'],
            'vivienda' => $data['tipo_vivienda'],
            'patio'    => !empty($data['tiene_patio_cerrado']) ? 1 : 0,
            'otros'    => $data['otros_animales'] ?: null,
            'exp'      => $data['experiencia_previa'],
            'motivo'   => $data['motivo_adopcion']
        ]);

        return (int)Database::lastInsertId();
    }

    public static function getSentRequestsByUser(int $userId): array
    {
        $sql = "SELECT s.*,
                       a.nombre_peludo, a.slug AS publicacion_slug, a.especie, a.foto_principal, a.estado AS publicacion_estado,
                       u.nombre AS publicador_nombre, u.telefono AS publicador_telefono
                FROM adopciones_solicitudes s
                INNER JOIN adopciones_publicaciones a ON s.publicacion_id = a.id
                INNER JOIN usuarios u ON a.usuario_id = u.id
                WHERE s.solicitante_id = :uid
                ORDER BY s.creado_en DESC";
        return Database::fetchAll($sql, ['uid' => $userId]);
    }

    public static function getReceivedRequestsByOwner(int $ownerId): array
    {
        $sql = "SELECT s.*,
                       a.nombre_peludo, a.slug AS publicacion_slug, a.especie, a.foto_principal, a.estado AS publicacion_estado,
                       u.nombre AS solicitante_nombre, u.telefono AS solicitante_telefono,
                       pr.nombre AS solicitante_provincia, mu.nombre AS solicitante_municipio
                FROM adopciones_solicitudes s
                INNER JOIN adopciones_publicaciones a ON s.publicacion_id = a.id
                INNER JOIN usuarios u ON s.solicitante_id = u.id
                LEFT JOIN provincias pr ON u.provincia_id = pr.id
                LEFT JOIN municipios mu ON u.municipio_id = mu.id
                WHERE a.usuario_id = :uid
                ORDER BY (s.estado = 'pendiente') DESC, s.creado_en DESC";
        return Database::fetchAll($sql, ['uid' => $ownerId]);
    }

    public static function updateRequestStatusByOwner(int $solicitudId, int $ownerId, string $nuevoEstado, ?string $notas = null): bool
    {
        if (!in_array($nuevoEstado, ['en_revision', 'aprobada', 'rechazada'], true)) {
            return false;
        }

        $row = Database::fetch(
            "SELECT s.id, s.publicacion_id
             FROM adopciones_solicitudes s
             INNER JOIN adopciones_publicaciones a ON s.publicacion_id = a.id
             WHERE s.id = :sid AND a.usuario_id = :uid
             LIMIT 1",
            ['sid' => $solicitudId, 'uid' => $ownerId]
        );

        if (!$row) {
            return false;
        }

        Database::execute(
            "UPDATE adopciones_solicitudes SET estado = :est, notas_evaluador = :notas WHERE id = :sid",
            ['est' => $nuevoEstado, 'notas' => $notas ?: null, 'sid' => $solicitudId]
        );

        if ($nuevoEstado === 'aprobada') {
            Database::execute(
                "UPDATE adopciones_publicaciones SET estado = 'adoptado' WHERE id = :pid",
                ['pid' => (int)$row['publicacion_id']]
            );
        } elseif ($nuevoEstado === 'en_revision') {
            Database::execute(
                "UPDATE adopciones_publicaciones SET estado = 'en_proceso' WHERE id = :pid AND estado = 'disponible'",
                ['pid' => (int)$row['publicacion_id']]
            );
        }

        return true;
    }

    private static function slugify(string $text): string
    {
        $text = mb_strtolower(trim($text), 'UTF-8');
        $text = strtr($text, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u']);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim((string)$text, '-') ?: 'mascota';
    }
}
