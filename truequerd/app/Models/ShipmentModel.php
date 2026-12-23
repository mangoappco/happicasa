<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo para Logística y Envíos Interprovinciales en RD (Fase 2 - M4)
 */
class ShipmentModel extends Model
{
    public const EMPRESAS_RD = [
        'caribe_tours' => 'Caribe Tours Express',
        'metro_pac'    => 'Metro Pac',
        'vimenpaq'     => 'Vimenpaq',
        'bm_cargo'     => 'BM Cargo',
        'aptpra'       => 'APTPRA / Transporte Regional',
        'otro'         => 'Otro / Transporte Acordado'
    ];

    public const ESTADOS_ENVIO = [
        'guia_registrada'       => 'Guía Registrada',
        'en_transito'           => 'En Tránsito',
        'disponible_sucursal'   => 'Disponible en Terminal',
        'recibido_y_verificado' => 'Recibido y Verificado'
    ];

    public static function getEmpresasRD(): array
    {
        return self::EMPRESAS_RD;
    }

    public static function getEstadoLabel(string $estado): string
    {
        return self::ESTADOS_ENVIO[$estado] ?? $estado;
    }

    public static function getEmpresaLabel(string $empresa): string
    {
        return self::EMPRESAS_RD[$empresa] ?? $empresa;
    }

    /**
     * Crea un registro de envío interprovincial para una propuesta de trueque
     */
    public static function create(array $data): int
    {
        $sql = "INSERT INTO envios_interprovinciales (
                    propuesta_id, empresa_transporte, numero_guia,
                    sucursal_origen, sucursal_destino, remitente_id, destinatario_id,
                    costo_envio_rd, quien_paga_envio, foto_comprobante_guia,
                    estado_envio, observaciones
                ) VALUES (
                    :propuesta_id, :empresa_transporte, :numero_guia,
                    :sucursal_origen, :sucursal_destino, :remitente_id, :destinatario_id,
                    :costo_envio_rd, :quien_paga_envio, :foto_comprobante_guia,
                    'guia_registrada', :observaciones
                )";

        Database::execute($sql, [
            'propuesta_id'          => (int)$data['propuesta_id'],
            'empresa_transporte'    => $data['empresa_transporte'],
            'numero_guia'           => $data['numero_guia'],
            'sucursal_origen'       => $data['sucursal_origen'],
            'sucursal_destino'      => $data['sucursal_destino'],
            'remitente_id'          => (int)$data['remitente_id'],
            'destinatario_id'       => (int)$data['destinatario_id'],
            'costo_envio_rd'        => !empty($data['costo_envio_rd']) ? (float)$data['costo_envio_rd'] : null,
            'quien_paga_envio'      => $data['quien_paga_envio'] ?? 'destinatario',
            'foto_comprobante_guia' => $data['foto_comprobante_guia'] ?? null,
            'observaciones'         => $data['observaciones'] ?? null
        ]);

        return (int)Database::lastInsertId();
    }

    /**
     * Obtiene todos los envíos asociados a una propuesta de trueque
     */
    public static function getByProposalId(int $proposalId): array
    {
        $sql = "SELECT e.*,
                       rem.nombre AS remitente_nombre,
                       dest.nombre AS destinatario_nombre
                FROM envios_interprovinciales e
                INNER JOIN usuarios rem ON e.remitente_id = rem.id
                INNER JOIN usuarios dest ON e.destinatario_id = dest.id
                WHERE e.propuesta_id = :pid
                ORDER BY e.id DESC";

        return Database::fetchAll($sql, ['pid' => $proposalId]);
    }

    /**
     * Busca un envío por ID
     */
    public static function findById(int $id): ?array
    {
        $sql = "SELECT e.*,
                       rem.nombre AS remitente_nombre,
                       dest.nombre AS destinatario_nombre
                FROM envios_interprovinciales e
                INNER JOIN usuarios rem ON e.remitente_id = rem.id
                INNER JOIN usuarios dest ON e.destinatario_id = dest.id
                WHERE e.id = :id
                LIMIT 1";

        return Database::fetch($sql, ['id' => $id]);
    }

    /**
     * Actualiza el estado del envío validando permisos de remitente o destinatario
     */
    public static function updateStatus(int $shipmentId, string $nuevoEstado, int $actorUserId): bool
    {
        $shipment = self::findById($shipmentId);
        if (!$shipment) {
            return false;
        }

        if (!array_key_exists($nuevoEstado, self::ESTADOS_ENVIO)) {
            return false;
        }

        $isSender = ((int)$shipment['remitente_id'] === $actorUserId);
        $isReceiver = ((int)$shipment['destinatario_id'] === $actorUserId);

        if (!$isSender && !$isReceiver) {
            return false;
        }

        // Solo el destinatario puede confirmar recepción final
        if ($nuevoEstado === 'recibido_y_verificado' && !$isReceiver) {
            return false;
        }

        // Solo el remitente puede marcar en tránsito o disponible en sucursal
        if (in_array($nuevoEstado, ['en_transito', 'disponible_sucursal'], true) && !$isSender) {
            return false;
        }

        $sql = "UPDATE envios_interprovinciales
                SET estado_envio = :estado, actualizado_en = NOW()
                WHERE id = :id";

        return Database::execute($sql, [
            'estado' => $nuevoEstado,
            'id'     => $shipmentId
        ]) >= 0;
    }
}
