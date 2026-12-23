<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo de Nivel 5 — Legado y Homenaje (Homenajes de Vida)
 * Muro conmemorativo gratuito (RD$ 0) + Evaluación previa paliativa/ceremonial.
 */
class LegacyModel extends Model
{
    public static function getPublishedMemorials(int $limit = 30): array
    {
        return Database::fetchAll(
            "SELECT h.*, pr.nombre AS provincia_nombre
             FROM homenajes_muro h
             LEFT JOIN provincias pr ON h.provincia_id = pr.id
             WHERE h.estado = 'publicado'
             ORDER BY h.creado_en DESC
             LIMIT :lim",
            ['lim' => $limit]
        );
    }

    public static function getAllMemorials(): array
    {
        return Database::fetchAll(
            "SELECT h.*, pr.nombre AS provincia_nombre
             FROM homenajes_muro h
             LEFT JOIN provincias pr ON h.provincia_id = pr.id
             ORDER BY (h.estado = 'pendiente') DESC, h.creado_en DESC"
        );
    }

    public static function createMemorial(array $data): int
    {
        Database::execute(
            "INSERT INTO homenajes_muro (usuario_id, nombre_homenajeado, fechas_vida, relacion_familiar, dedicatoria, provincia_id, estado)
             VALUES (:uid, :nombre, :fechas, :rel, :ded, :prov, 'publicado')",
            [
                'uid'    => !empty($data['usuario_id']) ? (int)$data['usuario_id'] : null,
                'nombre' => $data['nombre_homenajeado'],
                'fechas' => $data['fechas_vida'],
                'rel'    => $data['relacion_familiar'],
                'ded'    => $data['dedicatoria'],
                'prov'   => !empty($data['provincia_id']) ? (int)$data['provincia_id'] : null,
            ]
        );
        return (int)Database::lastInsertId();
    }

    public static function moderateMemorial(int $id, string $estado): bool
    {
        if (!in_array($estado, ['pendiente', 'publicado', 'rechazado'], true)) {
            return false;
        }
        return Database::execute("UPDATE homenajes_muro SET estado = :est WHERE id = :id", ['est' => $estado, 'id' => $id]) > 0;
    }

    public static function createEvaluation(array $data): int
    {
        $baseRef = 8000.00;
        $isActive = !empty($data['es_familia_activa']);
        $descuento = $isActive ? round($baseRef * 0.15, 2) : 0.00;
        $total = round($baseRef - $descuento, 2);

        Database::execute(
            "INSERT INTO homenajes_evaluaciones (
                usuario_id, nombre_solicitante, telefono_contacto, provincia_id, municipio_id,
                tipo_acompanamiento, es_familia_activa, tarifa_referencia_rd,
                descuento_preferencial_rd, total_estimado_rd, detalles_necesidad, estado
            ) VALUES (
                :uid, :nombre, :tel, :prov, :muni,
                :tipo, :act, :ref, :desc, :tot, :det, 'en_analisis'
            )",
            [
                'uid'    => !empty($data['usuario_id']) ? (int)$data['usuario_id'] : null,
                'nombre' => $data['nombre_solicitante'],
                'tel'    => $data['telefono_contacto'],
                'prov'   => (int)$data['provincia_id'],
                'muni'   => (int)$data['municipio_id'],
                'tipo'   => $data['tipo_acompanamiento'],
                'act'    => $isActive ? 1 : 0,
                'ref'    => $baseRef,
                'desc'   => $descuento,
                'tot'    => $total,
                'det'    => $data['detalles_necesidad'],
            ]
        );
        return (int)Database::lastInsertId();
    }

    public static function getEvaluations(): array
    {
        return Database::fetchAll(
            "SELECT e.*, pr.nombre AS provincia_nombre, mu.nombre AS municipio_nombre
             FROM homenajes_evaluaciones e
             INNER JOIN provincias pr ON e.provincia_id = pr.id
             INNER JOIN municipios mu ON e.municipio_id = mu.id
             ORDER BY (e.estado = 'en_analisis') DESC, e.creado_en DESC"
        );
    }

    public static function updateEvaluationStatus(int $id, string $estado): bool
    {
        if (!in_array($estado, ['en_analisis', 'aprobado_preferencial', 'cerrado'], true)) {
            return false;
        }
        return Database::execute("UPDATE homenajes_evaluaciones SET estado = :est WHERE id = :id", ['est' => $estado, 'id' => $id]) > 0;
    }

    public static function getCategories(): array
    {
        return [
            'tanatologo'        => [
                'label' => 'Tanatólogos / Preparadores',
                'short' => 'Tanatología',
                'icon'  => 'medical_services',
                'desc'  => 'Higiene, preparación estética y conservación digna en domicilio o sala.',
            ],
            'transportista'     => [
                'label' => 'Transportistas y Choferes 24/7',
                'short' => 'Transporte 24/7',
                'icon'  => 'local_shipping',
                'desc'  => 'Carrozas y furgonetas habilitadas para traslados locales e interprovinciales.',
            ],
            'gestor_legal'      => [
                'label' => 'Gestores Legales y Trámites',
                'short' => 'Gestoría Legal',
                'icon'  => 'gavel',
                'desc'  => 'Actas en Oficialía Civil, Salud Pública, cementerios y ayuntamientos.',
            ],
            'coordinador_duelo' => [
                'label' => 'Coordinadores de Ceremonia y Duelo',
                'short' => 'Ceremonia y Duelo',
                'icon'  => 'psychology',
                'desc'  => 'Maestros de ceremonia, facilitadores espirituales y psicólogos de duelo.',
            ],
            'aliado_insumos'    => [
                'label' => 'Aliados de Insumos y Velación',
                'short' => 'Insumos y Montaje',
                'icon'  => 'chair',
                'desc'  => 'Ataúdes y urnas artesanales/pintadas, floristería, sillas y carpas en hogar.',
            ],
        ];
    }

    public static function searchSpecialists(array $filters = [], int $limit = 30): array
    {
        $where = [
            "p.verificacion_estado = 'aprobado'",
            "u.estado = 'activo'",
            "p.categoria_nivel5 != 'ninguna'",
        ];
        $params = [];

        if (!empty($filters['categoria'])) {
            $where[] = "p.categoria_nivel5 = :cat";
            $params['cat'] = (string)$filters['categoria'];
        }
        if (!empty($filters['provincia_id'])) {
            $where[] = "u.provincia_id = :prov_id";
            $params['prov_id'] = (int)$filters['provincia_id'];
        }
        if (!empty($filters['disponible_24_7'])) {
            $where[] = "p.disponible_24_7 = 1";
        }

        $sql = "SELECT p.*,
                       u.nombre AS usuario_nombre, u.avatar AS usuario_avatar,
                       u.telefono AS usuario_telefono, u.direccion_referencia,
                       pr.nombre AS provincia_nombre, mu.nombre AS municipio_nombre,
                       COALESCE(pp.tarifa_personalizada_rd, 8000.00) AS tarifa_referencial_rd
                FROM proveedores_perfil p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                INNER JOIN provincias pr ON u.provincia_id = pr.id
                INNER JOIN municipios mu ON u.municipio_id = mu.id
                LEFT JOIN proveedores_paquetes pp ON p.id = pp.proveedor_id AND pp.package_id = 5
                WHERE " . implode(' AND ', $where) . "
                ORDER BY p.disponible_24_7 DESC, p.calificacion_promedio DESC
                LIMIT :lim";
        $params['lim'] = $limit;

        return Database::fetchAll($sql, $params);
    }

    public static function getInsumos(?int $provinciaId = null): array
    {
        $sql = "SELECT hi.*, pr.nombre AS provincia_nombre
                FROM homenajes_insumos hi
                LEFT JOIN provincias pr ON hi.provincia_id = pr.id
                WHERE hi.activo = 1";
        $params = [];
        if ($provinciaId !== null && $provinciaId > 0) {
            $sql .= " AND (hi.provincia_id = :pid OR hi.provincia_id IS NULL)";
            $params['pid'] = $provinciaId;
        }
        $sql .= " ORDER BY hi.entrega_inmediata DESC, hi.id ASC";
        return Database::fetchAll($sql, $params);
    }

    public static function createDesign(array $data): int
    {
        $baseRef = (float)($data['tarifa_base_rd'] ?? 8000.00);
        if ($baseRef <= 0) {
            $baseRef = 8000.00;
        }
        $isActive = !empty($data['es_familia_activa']);
        $descuento = $isActive ? round($baseRef * 0.15, 2) : 0.00;
        $total = round($baseRef - $descuento, 2);

        Database::execute(
            "INSERT INTO homenajes_disenos (
                usuario_id, nombre_solicitante, telefono_contacto, provincia_id, municipio_id,
                estilo_despedida, insumo_id, personalizacion_ataud, servicios_requeridos,
                urgencia, es_familia_activa, tarifa_base_rd, descuento_preferencial_rd,
                total_estimado_rd, detalles_adicionales, estado
            ) VALUES (
                :uid, :nombre, :tel, :prov, :muni,
                :estilo, :insumo, :pers, :servs,
                :urg, :act, :base, :desc, :tot, :det, 'en_analisis'
            )",
            [
                'uid'    => !empty($data['usuario_id']) ? (int)$data['usuario_id'] : null,
                'nombre' => $data['nombre_solicitante'],
                'tel'    => $data['telefono_contacto'],
                'prov'   => (int)$data['provincia_id'],
                'muni'   => (int)$data['municipio_id'],
                'estilo' => $data['estilo_despedida'],
                'insumo' => !empty($data['insumo_id']) ? (int)$data['insumo_id'] : null,
                'pers'   => $data['personalizacion_ataud'] ?: null,
                'servs'  => json_encode($data['servicios_requeridos'] ?? [], JSON_UNESCAPED_UNICODE),
                'urg'    => $data['urgencia'],
                'act'    => $isActive ? 1 : 0,
                'base'   => $baseRef,
                'desc'   => $descuento,
                'tot'    => $total,
                'det'    => $data['detalles_adicionales'] ?: null,
            ]
        );
        return (int)Database::lastInsertId();
    }

    public static function getDesigns(): array
    {
        return Database::fetchAll(
            "SELECT d.*, pr.nombre AS provincia_nombre, mu.nombre AS municipio_nombre,
                    hi.titulo AS insumo_titulo
             FROM homenajes_disenos d
             INNER JOIN provincias pr ON d.provincia_id = pr.id
             INNER JOIN municipios mu ON d.municipio_id = mu.id
             LEFT JOIN homenajes_insumos hi ON d.insumo_id = hi.id
             ORDER BY (d.urgencia = 'inmediata_24_7') DESC, (d.estado = 'en_analisis') DESC, d.creado_en DESC"
        );
    }

    public static function updateDesignStatus(int $id, string $estado): bool
    {
        if (!in_array($estado, ['en_analisis', 'coordinado', 'completado'], true)) {
            return false;
        }
        return Database::execute("UPDATE homenajes_disenos SET estado = :est WHERE id = :id", ['est' => $estado, 'id' => $id]) > 0;
    }

    public static function createAnniversary(array $data): int
    {
        Database::execute(
            "INSERT INTO homenajes_aniversarios (
                usuario_id, nombre_solicitante, telefono_contacto, nombre_homenajeado,
                fecha_aniversario, provincia_id, municipio_id, lugar_encuentro,
                tono_ceremonia, servicios_aniversario, canciones_detalles, es_familia_activa, estado
            ) VALUES (
                :uid, :nombre, :tel, :hom, :fecha, :prov, :muni, :lugar, :tono, :servs, :canc, :act, 'pendiente'
            )",
            [
                'uid'    => !empty($data['usuario_id']) ? (int)$data['usuario_id'] : null,
                'nombre' => $data['nombre_solicitante'],
                'tel'    => $data['telefono_contacto'],
                'hom'    => $data['nombre_homenajeado'],
                'fecha'  => $data['fecha_aniversario'],
                'prov'   => (int)$data['provincia_id'],
                'muni'   => (int)$data['municipio_id'],
                'lugar'  => $data['lugar_encuentro'],
                'tono'   => $data['tono_ceremonia'],
                'servs'  => json_encode($data['servicios_aniversario'] ?? [], JSON_UNESCAPED_UNICODE),
                'canc'   => $data['canciones_detalles'] ?: null,
                'act'    => !empty($data['es_familia_activa']) ? 1 : 0,
            ]
        );
        return (int)Database::lastInsertId();
    }

    public static function getAnniversaries(): array
    {
        return Database::fetchAll(
            "SELECT a.*, pr.nombre AS provincia_nombre, mu.nombre AS municipio_nombre
             FROM homenajes_aniversarios a
             INNER JOIN provincias pr ON a.provincia_id = pr.id
             INNER JOIN municipios mu ON a.municipio_id = mu.id
             ORDER BY (a.estado = 'pendiente') DESC, a.fecha_aniversario ASC"
        );
    }

    public static function updateAnniversaryStatus(int $id, string $estado): bool
    {
        if (!in_array($estado, ['pendiente', 'coordinado', 'completado'], true)) {
            return false;
        }
        return Database::execute("UPDATE homenajes_aniversarios SET estado = :est WHERE id = :id", ['est' => $estado, 'id' => $id]) > 0;
    }
}
