<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo Unificado de Comunidad y Rescate Animal (Fase 3):
 * Organizaciones, Brigada Vial, Alertas de Rescate y Guías de Cuidados.
 */
class CommunityModel extends Model
{
    // =========================================================================
    // 1. DIRECTORIO DE ORGANIZACIONES (/organizaciones)
    // =========================================================================
    public static function searchOrganizations(array $filters = [], int $limit = 24): array
    {
        $where = ["o.estado = 'activa'"];
        $params = [];

        if (!empty($filters['tipo_org']) && in_array($filters['tipo_org'], ['refugio', 'fundacion', 'rescatista_independiente'], true)) {
            $where[] = "o.tipo_org = :tipo";
            $params['tipo'] = $filters['tipo_org'];
        }

        if (!empty($filters['provincia_id'])) {
            $where[] = "o.provincia_id = :prov_id";
            $params['prov_id'] = (int)$filters['provincia_id'];
        }

        if (!empty($filters['municipio_id'])) {
            $where[] = "o.municipio_id = :muni_id";
            $params['muni_id'] = (int)$filters['municipio_id'];
        }

        if (!empty($filters['q'])) {
            $where[] = "(o.nombre_org LIKE :q1 OR o.descripcion LIKE :q2 OR o.direccion LIKE :q3)";
            $qVal = '%' . trim((string)$filters['q']) . '%';
            $params['q1'] = $qVal;
            $params['q2'] = $qVal;
            $params['q3'] = $qVal;
        }

        $sql = "SELECT o.*,
                       pr.nombre AS provincia_nombre,
                       mu.nombre AS municipio_nombre
                FROM organizaciones o
                INNER JOIN provincias pr ON o.provincia_id = pr.id
                INNER JOIN municipios mu ON o.municipio_id = mu.id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY o.verificada DESC, o.creado_en DESC
                LIMIT :limit";
        $params['limit'] = $limit;

        return Database::fetchAll($sql, $params);
    }

    public static function findOrganizationBySlug(string $slug): ?array
    {
        $sql = "SELECT o.*,
                       pr.nombre AS provincia_nombre,
                       mu.nombre AS municipio_nombre
                FROM organizaciones o
                INNER JOIN provincias pr ON o.provincia_id = pr.id
                INNER JOIN municipios mu ON o.municipio_id = mu.id
                WHERE o.slug = :slug AND o.estado = 'activa'
                LIMIT 1";
        return Database::fetch($sql, ['slug' => $slug]) ?: null;
    }

    public static function createOrganization(array $data): int
    {
        $baseSlug = self::slugify((string)$data['nombre_org']);
        $slug = $baseSlug;
        $i = 1;
        while (Database::fetch("SELECT id FROM organizaciones WHERE slug = :s", ['s' => $slug])) {
            $slug = $baseSlug . '-' . (++$i);
        }

        $sql = "INSERT INTO organizaciones (
                    usuario_id, nombre_org, slug, tipo_org, rnc_registro,
                    provincia_id, municipio_id, direccion, whatsapp_contacto,
                    descripcion, logo, verificada, estado
                ) VALUES (
                    :uid, :nombre, :slug, :tipo, :rnc,
                    :prov_id, :muni_id, :dir, :wa,
                    :descr, :logo, 0, 'activa'
                )";

        Database::execute($sql, [
            'uid'     => (int)$data['usuario_id'],
            'nombre'  => $data['nombre_org'],
            'slug'    => $slug,
            'tipo'    => $data['tipo_org'],
            'rnc'     => $data['rnc_registro'] ?: null,
            'prov_id' => (int)$data['provincia_id'],
            'muni_id' => (int)$data['municipio_id'],
            'dir'     => $data['direccion'],
            'wa'      => $data['whatsapp_contacto'],
            'descr'   => $data['descripcion'],
            'logo'    => $data['logo'] ?? null,
        ]);

        return (int)Database::lastInsertId();
    }

    // =========================================================================
    // 2. BRIGADA DE LEVANTAMIENTO VIAL (/brigada-vial)
    // =========================================================================
    public static function getBrigadaReports(array $filters = [], int $limit = 30): array
    {
        $where = ["1=1"];
        $params = [];

        if (!empty($filters['estado']) && in_array($filters['estado'], ['reportado', 'en_camino', 'levantado_atendido'], true)) {
            $where[] = "b.estado = :estado";
            $params['estado'] = $filters['estado'];
        }

        if (!empty($filters['provincia_id'])) {
            $where[] = "b.provincia_id = :prov_id";
            $params['prov_id'] = (int)$filters['provincia_id'];
        }

        if (!empty($filters['q'])) {
            $where[] = "(b.ubicacion_vial LIKE :q1 OR b.descripcion_situacion LIKE :q2)";
            $qVal = '%' . trim((string)$filters['q']) . '%';
            $params['q1'] = $qVal;
            $params['q2'] = $qVal;
        }

        $sql = "SELECT b.*,
                       pr.nombre AS provincia_nombre,
                       mu.nombre AS municipio_nombre,
                       o.nombre_org AS organizacion_nombre
                FROM brigada_vial_reportes b
                INNER JOIN provincias pr ON b.provincia_id = pr.id
                INNER JOIN municipios mu ON b.municipio_id = mu.id
                LEFT JOIN organizaciones o ON b.atendido_por_org_id = o.id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY (b.estado = 'reportado') DESC, b.creado_en DESC
                LIMIT :limit";
        $params['limit'] = $limit;

        return Database::fetchAll($sql, $params);
    }

    public static function createBrigadaReport(array $data): int
    {
        $sql = "INSERT INTO brigada_vial_reportes (
                    usuario_id, provincia_id, municipio_id, ubicacion_vial,
                    especie, descripcion_situacion, foto_reporte, estado
                ) VALUES (
                    :uid, :prov_id, :muni_id, :ubic,
                    :esp, :descr, :foto, 'reportado'
                )";

        Database::execute($sql, [
            'uid'     => !empty($data['usuario_id']) ? (int)$data['usuario_id'] : null,
            'prov_id' => (int)$data['provincia_id'],
            'muni_id' => (int)$data['municipio_id'],
            'ubic'    => $data['ubicacion_vial'],
            'esp'     => $data['especie'],
            'descr'   => $data['descripcion_situacion'],
            'foto'    => $data['foto_reporte'] ?? null,
        ]);

        return (int)Database::lastInsertId();
    }

    public static function updateBrigadaStatus(int $reportId, string $estado): bool
    {
        if (!in_array($estado, ['reportado', 'en_camino', 'levantado_atendido'], true)) {
            return false;
        }
        return Database::execute(
            "UPDATE brigada_vial_reportes SET estado = :est WHERE id = :id",
            ['est' => $estado, 'id' => $reportId]
        ) > 0;
    }

    // =========================================================================
    // 3. ALERTAS DE RESCATE (/alertas)
    // =========================================================================
    public static function getRescueAlerts(array $filters = [], int $limit = 30): array
    {
        $where = ["1=1"];
        $params = [];

        if (!empty($filters['tipo_alerta']) && in_array($filters['tipo_alerta'], ['rescate', 'desaparecido'], true)) {
            $where[] = "al.tipo_alerta = :tipo_alerta";
            $params['tipo_alerta'] = $filters['tipo_alerta'];
        }

        if (!empty($filters['urgencia']) && in_array($filters['urgencia'], ['alta', 'media'], true)) {
            $where[] = "al.urgencia = :urg";
            $params['urg'] = $filters['urgencia'];
        }

        if (!empty($filters['provincia_id'])) {
            $where[] = "al.provincia_id = :prov_id";
            $params['prov_id'] = (int)$filters['provincia_id'];
        }

        if (!empty($filters['q'])) {
            $where[] = "(al.titulo LIKE :q1 OR al.descripcion LIKE :q2 OR al.ubicacion_referencia LIKE :q3)";
            $qVal = '%' . trim((string)$filters['q']) . '%';
            $params['q1'] = $qVal;
            $params['q2'] = $qVal;
            $params['q3'] = $qVal;
        }

        $sql = "SELECT al.*,
                       u.nombre AS publicador_nombre,
                       pr.nombre AS provincia_nombre,
                       mu.nombre AS municipio_nombre
                FROM alertas_rescate al
                INNER JOIN usuarios u ON al.usuario_id = u.id
                INNER JOIN provincias pr ON al.provincia_id = pr.id
                INNER JOIN municipios mu ON al.municipio_id = mu.id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY (al.estado = 'activa') DESC, (al.urgencia = 'alta') DESC, al.creado_en DESC
                LIMIT :limit";
        $params['limit'] = $limit;

        return Database::fetchAll($sql, $params);
    }

    public static function createRescueAlert(array $data): int
    {
        $sql = "INSERT INTO alertas_rescate (
                    usuario_id, tipo_alerta, provincia_id, municipio_id, titulo, urgencia,
                    especie, fecha_extravio, descripcion, ubicacion_referencia, latitud, longitud,
                    telefono_contacto, foto_alerta, estado
                ) VALUES (
                    :uid, :tipo_alerta, :prov_id, :muni_id, :titulo, :urg,
                    :esp, :fecha_ext, :descr, :ubic, :lat, :lng,
                    :tel, :foto, 'activa'
                )";

        Database::execute($sql, [
            'uid'         => (int)$data['usuario_id'],
            'tipo_alerta' => $data['tipo_alerta'] ?? 'rescate',
            'prov_id'     => (int)$data['provincia_id'],
            'muni_id'     => (int)$data['municipio_id'],
            'titulo'      => $data['titulo'],
            'urg'         => $data['urgencia'],
            'esp'         => $data['especie'],
            'fecha_ext'   => !empty($data['fecha_extravio']) ? $data['fecha_extravio'] : null,
            'descr'       => $data['descripcion'],
            'ubic'        => $data['ubicacion_referencia'],
            'lat'         => !empty($data['latitud']) ? (float)$data['latitud'] : null,
            'lng'         => !empty($data['longitud']) ? (float)$data['longitud'] : null,
            'tel'         => $data['telefono_contacto'],
            'foto'        => $data['foto_alerta'] ?? null,
        ]);

        return (int)Database::lastInsertId();
    }

    public static function updateAlertStatus(int $alertId, int $userId, bool $isAdmin, string $estado): bool
    {
        if (!in_array($estado, ['activa', 'en_proceso', 'rescatado', 'encontrado'], true)) {
            return false;
        }
        if ($isAdmin) {
            return Database::execute(
                "UPDATE alertas_rescate SET estado = :est WHERE id = :id",
                ['est' => $estado, 'id' => $alertId]
            ) > 0;
        }
        return Database::execute(
            "UPDATE alertas_rescate SET estado = :est WHERE id = :id AND usuario_id = :uid",
            ['est' => $estado, 'id' => $alertId, 'uid' => $userId]
        ) > 0;
    }

    // =========================================================================
    // 4. GUÍAS EDUCATIVAS (/cuidados)
    // =========================================================================
    public static function getCareGuides(array $filters = []): array
    {
        $where = ["g.publicado = 1"];
        $params = [];

        if (!empty($filters['tema']) && in_array($filters['tema'], ['nutricion', 'primeros_auxilios', 'vacunacion', 'tenencia_responsable'], true)) {
            $where[] = "g.tema = :tema";
            $params['tema'] = $filters['tema'];
        }

        if (!empty($filters['especie']) && in_array($filters['especie'], ['perro', 'gato', 'general'], true)) {
            $where[] = "g.especie = :esp";
            $params['esp'] = $filters['especie'];
        }

        if (!empty($filters['q'])) {
            $where[] = "(g.titulo LIKE :q1 OR g.resumen LIKE :q2 OR g.contenido LIKE :q3)";
            $qVal = '%' . trim((string)$filters['q']) . '%';
            $params['q1'] = $qVal;
            $params['q2'] = $qVal;
            $params['q3'] = $qVal;
        }

        $sql = "SELECT g.*, u.nombre AS autor_nombre
                FROM guias_cuidados g
                INNER JOIN usuarios u ON g.autor_id = u.id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY g.creado_en DESC";
        return Database::fetchAll($sql, $params);
    }

    public static function findGuideBySlug(string $slug): ?array
    {
        $sql = "SELECT g.*, u.nombre AS autor_nombre
                FROM guias_cuidados g
                INNER JOIN usuarios u ON g.autor_id = u.id
                WHERE g.slug = :slug AND g.publicado = 1
                LIMIT 1";
        return Database::fetch($sql, ['slug' => $slug]) ?: null;
    }

    private static function slugify(string $text): string
    {
        $text = mb_strtolower(trim($text), 'UTF-8');
        $text = strtr($text, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u']);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim((string)$text, '-') ?: 'item';
    }
}
