<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class ServiceRequestModel extends Model
{
    public static function create(array $data): int
    {
        $bruto = round((float)$data['monto_bruto_rd'], 2);
        $fee9 = round($bruto * 0.09, 2);
        $neto91 = round($bruto - $fee9, 2);

        Database::execute(
            "INSERT INTO solicitudes_servicios (
                usuario_id, proveedor_id, nombre_mascota, especie_mascota,
                servicio_solicitado, fecha_cita, detalles_caso,
                monto_bruto_rd, retencion_plataforma_9_rd, pago_proveedor_91_rd,
                estado_pago, referencia_pago, comprobante_pago, decision_proveedor, estado
             ) VALUES (
                :uid, :pid, :mascota, :especie,
                :srv, :fecha, :detalles,
                :bruto, :fee9, :neto91,
                'prepagado', :ref, :comp, 'pendiente', 'pendiente'
             )",
            [
                'uid'      => (int)$data['usuario_id'],
                'pid'      => (int)$data['proveedor_id'],
                'mascota'  => trim((string)$data['nombre_mascota']),
                'especie'  => trim((string)($data['especie_mascota'] ?? 'Perro')),
                'srv'      => trim((string)$data['servicio_solicitado']),
                'fecha'    => !empty($data['fecha_cita']) ? $data['fecha_cita'] : null,
                'detalles' => trim((string)$data['detalles_caso']),
                'bruto'    => $bruto,
                'fee9'     => $fee9,
                'neto91'   => $neto91,
                'ref'      => !empty($data['referencia_pago']) ? trim((string)$data['referencia_pago']) : null,
                'comp'     => $data['comprobante_pago'] ?? null,
            ]
        );

        return (int)Database::lastInsertId();
    }

    public static function listByClientUserId(int $userId): array
    {
        return Database::fetchAll(
            "SELECT s.*, p.titulo_profesional, u.nombre AS proveedor_nombre
             FROM solicitudes_servicios s
             INNER JOIN proveedores_perfil p ON p.id = s.proveedor_id
             INNER JOIN usuarios u ON u.id = p.usuario_id
             WHERE s.usuario_id = :uid
             ORDER BY s.creado_en DESC",
            ['uid' => $userId]
        );
    }

    public static function listByProviderId(int $providerId): array
    {
        return Database::fetchAll(
            "SELECT s.*, u.nombre AS cliente_nombre, u.telefono AS cliente_telefono
             FROM solicitudes_servicios s
             INNER JOIN usuarios u ON u.id = s.usuario_id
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
        $est = $decision === 'aprobada' ? 'asignada' : 'cancelada';
        return Database::execute(
            "UPDATE solicitudes_servicios
             SET decision_proveedor = :dec, estado = :est
             WHERE id = :id AND proveedor_id = :pid",
            ['dec' => $decision, 'est' => $est, 'id' => $id, 'pid' => $providerId]
        ) > 0;
    }

    public static function saveReport(int $id, int $providerId, string $reporte, string $recomendaciones): bool
    {
        return Database::execute(
            "UPDATE solicitudes_servicios
             SET reporte_veterinario = :rep,
                 recomendaciones_veterinario = :rec,
                 reporte_fecha = NOW(),
                 estado = 'completada'
             WHERE id = :id AND proveedor_id = :pid",
            ['rep' => $reporte, 'rec' => $recomendaciones, 'id' => $id, 'pid' => $providerId]
        ) > 0;
    }

    public static function getAllowedReceiptsForUser(int $userId): array
    {
        $rows = Database::fetchAll(
            "SELECT s.comprobante_pago
             FROM solicitudes_servicios s
             INNER JOIN proveedores_perfil pp ON pp.id = s.proveedor_id
             WHERE s.comprobante_pago IS NOT NULL
               AND (s.usuario_id = :u1 OR pp.usuario_id = :u2)",
            ['u1' => $userId, 'u2' => $userId]
        );
        return array_values(array_filter(array_map(static fn($r) => basename((string)$r['comprobante_pago']), $rows)));
    }
}
