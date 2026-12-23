<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class RequestModel extends Model
{
    public static function create(array $data): int
    {
        $sql = "INSERT INTO solicitudes_servicio (
                    usuario_id, package_id, proveedor_id, provincia_id, municipio_id,
                    nombre_solicitante, telefono_contacto, fecha_servicio, hora_inicio,
                    cantidad_unidades, subtipo_servicio, es_familia_activa, subtotal_rd, descuento_rd,
                    pago_familia_rd, retencion_plataforma_rd, pago_proveedor_rd,
                    detalles_caso, estado, estado_pago, referencia_pago, comprobante_pago, decision_proveedor
                ) VALUES (
                    :uid, :pkg, :prov_p, :prov, :muni,
                    :nombre, :tel, :fecha, :hora,
                    :cant, :subtipo, :activa, :sub, :desc,
                    :pago_fam, :ret, :pago_prov,
                    :detalles, 'pendiente', :est_pago, :ref_pago, :comp_pago, 'pendiente'
                )";

        Database::execute($sql, [
            'uid'       => !empty($data['usuario_id']) ? (int)$data['usuario_id'] : null,
            'pkg'       => (int)$data['package_id'],
            'prov_p'    => !empty($data['proveedor_id']) ? (int)$data['proveedor_id'] : null,
            'prov'      => (int)$data['provincia_id'],
            'muni'      => (int)$data['municipio_id'],
            'nombre'    => $data['nombre_solicitante'],
            'tel'       => $data['telefono_contacto'],
            'fecha'     => !empty($data['fecha_servicio']) ? $data['fecha_servicio'] : null,
            'hora'      => !empty($data['hora_inicio']) ? $data['hora_inicio'] : null,
            'cant'      => (int)$data['cantidad_unidades'],
            'subtipo'   => $data['subtipo_servicio'] ?? null,
            'activa'    => !empty($data['es_familia_activa']) ? 1 : 0,
            'sub'       => $data['subtotal_rd'],
            'desc'      => $data['descuento_rd'],
            'pago_fam'  => $data['pago_familia_rd'],
            'ret'       => $data['retencion_plataforma_rd'],
            'pago_prov' => $data['pago_proveedor_rd'],
            'detalles'  => $data['detalles_caso'],
            'est_pago'  => $data['estado_pago'] ?? 'sin_pago',
            'ref_pago'  => $data['referencia_pago'] ?? null,
            'comp_pago' => $data['comprobante_pago'] ?? null,
        ]);

        return (int)Database::lastInsertId();
    }

    public static function getAllForAdmin(): array
    {
        $sql = "SELECT s.*,
                       sp.nombre AS package_nombre, sp.nivel AS package_nivel,
                       pr.nombre AS provincia_nombre, mu.nombre AS municipio_nombre,
                       u.nombre AS proveedor_nombre
                FROM solicitudes_servicio s
                INNER JOIN service_packages sp ON s.package_id = sp.id
                INNER JOIN provincias pr ON s.provincia_id = pr.id
                INNER JOIN municipios mu ON s.municipio_id = mu.id
                LEFT JOIN proveedores_perfil pp ON s.proveedor_id = pp.id
                LEFT JOIN usuarios u ON pp.usuario_id = u.id
                ORDER BY (s.estado = 'pendiente') DESC, s.creado_en DESC";
        return Database::fetchAll($sql);
    }

    public static function updateStatus(int $id, string $estado): bool
    {
        if (!in_array($estado, ['pendiente', 'en_revision', 'asignada', 'completada', 'cancelada'], true)) {
            return false;
        }
        return Database::execute(
            "UPDATE solicitudes_servicio SET estado = :est WHERE id = :id",
            ['est' => $estado, 'id' => $id]
        ) > 0;
    }

    public static function findDetailedById(int $id): ?array
    {
        return Database::fetch(
            "SELECT s.*,
                    sp.nombre AS package_nombre, sp.nivel AS package_nivel,
                    pr.nombre AS provincia_nombre, mu.nombre AS municipio_nombre,
                    pp.usuario_id AS proveedor_usuario_id,
                    up.nombre AS proveedor_nombre
             FROM solicitudes_servicio s
             INNER JOIN service_packages sp ON s.package_id = sp.id
             INNER JOIN provincias pr ON s.provincia_id = pr.id
             INNER JOIN municipios mu ON s.municipio_id = mu.id
             LEFT JOIN proveedores_perfil pp ON s.proveedor_id = pp.id
             LEFT JOIN usuarios up ON pp.usuario_id = up.id
             WHERE s.id = :id LIMIT 1",
            ['id' => $id]
        );
    }

    public static function listByClientUserId(int $userId): array
    {
        return Database::fetchAll(
            "SELECT s.*,
                    sp.nombre AS package_nombre, sp.nivel AS package_nivel,
                    up.nombre AS proveedor_nombre
             FROM solicitudes_servicio s
             INNER JOIN service_packages sp ON s.package_id = sp.id
             LEFT JOIN proveedores_perfil pp ON s.proveedor_id = pp.id
             LEFT JOIN usuarios up ON pp.usuario_id = up.id
             WHERE s.usuario_id = :uid
             ORDER BY s.creado_en DESC",
            ['uid' => $userId]
        );
    }

    public static function listByProviderId(int $providerId): array
    {
        return Database::fetchAll(
            "SELECT s.*, sp.nombre AS package_nombre, sp.nivel AS package_nivel,
                    pr.nombre AS provincia_nombre, mu.nombre AS municipio_nombre
             FROM solicitudes_servicio s
             INNER JOIN service_packages sp ON s.package_id = sp.id
             INNER JOIN provincias pr ON s.provincia_id = pr.id
             INNER JOIN municipios mu ON s.municipio_id = mu.id
             WHERE s.proveedor_id = :pid
             ORDER BY FIELD(s.decision_proveedor, 'pendiente', 'aprobada', 'rechazada'), s.creado_en DESC",
            ['pid' => $providerId]
        );
    }

    public static function setProviderDecision(int $id, int $providerId, string $decision): bool
    {
        if (!in_array($decision, ['aprobada', 'rechazada'], true)) {
            return false;
        }
        $newStatus = $decision === 'aprobada' ? 'asignada' : 'cancelada';
        return Database::execute(
            "UPDATE solicitudes_servicio
             SET decision_proveedor = :dec, estado = :est
             WHERE id = :id AND proveedor_id = :pid",
            ['dec' => $decision, 'est' => $newStatus, 'id' => $id, 'pid' => $providerId]
        ) > 0;
    }

    public static function confirmPayment(int $id): bool
    {
        return Database::execute(
            "UPDATE solicitudes_servicio SET estado_pago = 'pagado' WHERE id = :id",
            ['id' => $id]
        ) > 0;
    }

    public static function saveReport(int $id, int $providerId, string $reporte, string $recomendaciones): bool
    {
        return Database::execute(
            "UPDATE solicitudes_servicio
             SET reporte_cuidado = :rep,
                 recomendaciones_cuidado = :rec,
                 reporte_fecha = NOW(),
                 estado = 'completada'
             WHERE id = :id AND proveedor_id = :pid",
            ['rep' => $reporte, 'rec' => $recomendaciones, 'id' => $id, 'pid' => $providerId]
        ) > 0;
    }

    public static function listMessages(int $solicitudId): array
    {
        return Database::fetchAll(
            "SELECT m.*, u.nombre AS sender_name
             FROM solicitud_mensajes m
             INNER JOIN usuarios u ON u.id = m.sender_id
             WHERE m.solicitud_id = :sid
             ORDER BY m.creado_en ASC, m.id ASC",
            ['sid' => $solicitudId]
        );
    }

    public static function addMessage(int $solicitudId, int $senderId, string $mensaje): int
    {
        Database::execute(
            "INSERT INTO solicitud_mensajes (solicitud_id, sender_id, mensaje) VALUES (:sid, :uid, :msg)",
            ['sid' => $solicitudId, 'uid' => $senderId, 'msg' => trim($mensaje)]
        );
        return (int)Database::lastInsertId();
    }

    public static function getAllowedReceiptsForUser(int $userId): array
    {
        $rows = Database::fetchAll(
            "SELECT s.comprobante_pago
             FROM solicitudes_servicio s
             LEFT JOIN proveedores_perfil pp ON pp.id = s.proveedor_id
             WHERE s.comprobante_pago IS NOT NULL
               AND (s.usuario_id = :u1 OR pp.usuario_id = :u2)",
            ['u1' => $userId, 'u2' => $userId]
        );
        return array_values(array_filter(array_map(static fn($r) => basename((string)$r['comprobante_pago']), $rows)));
    }
}
