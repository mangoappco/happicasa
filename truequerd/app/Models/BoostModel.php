<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo para M2: Impulsor / Publicaciones Destacadas ("Disponible Hoy")
 */
class BoostModel extends Model
{
    /**
     * Crear una nueva solicitud de destacado
     */
    public static function createRequest(array $data): int
    {
        $sql = "INSERT INTO solicitudes_destacados (
                    publicacion_id, usuario_id, dias_duracion, monto_rd,
                    metodo_pago, comprobante_imagen, referencia_pago, estado
                ) VALUES (
                    :publicacion_id, :usuario_id, :dias_duracion, :monto_rd,
                    :metodo_pago, :comprobante_imagen, :referencia_pago, 'pendiente'
                )";

        Database::execute($sql, [
            'publicacion_id'     => $data['publicacion_id'],
            'usuario_id'         => $data['usuario_id'],
            'dias_duracion'      => $data['dias_duracion'] ?? 3,
            'monto_rd'           => $data['monto_rd'] ?? 150.00,
            'metodo_pago'        => $data['metodo_pago'] ?? 'transferencia_bancaria',
            'comprobante_imagen' => $data['comprobante_imagen'] ?? null,
            'referencia_pago'    => $data['referencia_pago'] ?? null
        ]);

        return (int)Database::lastInsertId();
    }

    /**
     * Obtener listado de solicitudes de destacado para panel de administración
     */
    public static function getRequests(?string $estado = null, int $limit = 50): array
    {
        $params = [];
        $sql = "SELECT sd.*, 
                       p.titulo AS publicacion_titulo, p.slug AS publicacion_slug, 
                       p.imagen_principal AS publicacion_imagen, p.tipo AS publicacion_tipo,
                       p.disponible_hoy, p.destacada_hasta,
                       u.nombre AS usuario_nombre, u.telefono AS usuario_telefono,
                       adm.nombre AS admin_nombre
                FROM solicitudes_destacados sd
                INNER JOIN publicaciones p ON sd.publicacion_id = p.id
                INNER JOIN usuarios u ON sd.usuario_id = u.id
                LEFT JOIN usuarios adm ON sd.aprobado_por = adm.id";

        if ($estado !== null && $estado !== 'todos') {
            $sql .= " WHERE sd.estado = :estado";
            $params['estado'] = $estado;
        }

        $sql .= " ORDER BY CASE WHEN sd.estado = 'pendiente' THEN 1 ELSE 2 END, sd.id DESC LIMIT $limit";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Obtener detalle de una solicitud
     */
    public static function findById(int $id): ?array
    {
        $sql = "SELECT sd.*, 
                       p.titulo AS publicacion_titulo, p.slug AS publicacion_slug, 
                       p.imagen_principal AS publicacion_imagen,
                       u.nombre AS usuario_nombre, u.telefono AS usuario_telefono
                FROM solicitudes_destacados sd
                INNER JOIN publicaciones p ON sd.publicacion_id = p.id
                INNER JOIN usuarios u ON sd.usuario_id = u.id
                WHERE sd.id = :id
                LIMIT 1";

        return Database::fetch($sql, ['id' => $id]);
    }

    /**
     * Aprobar solicitud y activar el destacado en la publicación
     */
    public static function approve(int $requestId, int $adminId, ?string $notas = null): bool
    {
        $request = self::findById($requestId);
        if (!$request || $request['estado'] === 'aprobado') {
            return false;
        }

        Database::beginTransaction();
        try {
            $dias = (int)$request['dias_duracion'];

            // 1. Actualizar solicitud
            $sqlReq = "UPDATE solicitudes_destacados SET 
                        estado = 'aprobado',
                        aprobado_por = :admin_id,
                        notas_admin = :notas,
                        activado_en = NOW(),
                        vence_en = DATE_ADD(NOW(), INTERVAL :dias DAY)
                       WHERE id = :id";
            Database::execute($sqlReq, [
                'id'       => $requestId,
                'admin_id' => $adminId,
                'notas'    => $notas,
                'dias'     => $dias
            ]);

            // 2. Activar en la publicación
            $sqlPub = "UPDATE publicaciones SET 
                        disponible_hoy = 1,
                        destacada_hasta = DATE_ADD(NOW(), INTERVAL :dias DAY),
                        actualizado_en = NOW()
                       WHERE id = :pub_id";
            Database::execute($sqlPub, [
                'pub_id' => $request['publicacion_id'],
                'dias'   => $dias
            ]);

            Database::commit();
            return true;
        } catch (\Exception $e) {
            Database::rollBack();
            return false;
        }
    }

    /**
     * Rechazar solicitud de destacado
     */
    public static function reject(int $requestId, int $adminId, string $notas): bool
    {
        $sql = "UPDATE solicitudes_destacados SET 
                    estado = 'rechazado',
                    aprobado_por = :admin_id,
                    notas_admin = :notas
                WHERE id = :id";
        return Database::execute($sql, [
            'id'       => $requestId,
            'admin_id' => $adminId,
            'notas'    => $notas
        ]) > 0;
    }

    /**
     * Expira solicitudes de destacado M2 vencidas y desactiva la insignia en publicaciones
     */
    public static function expireOverdue(): int
    {
        // 1. Marcar solicitudes aprobadas vencidas
        Database::execute("UPDATE solicitudes_destacados SET estado = 'expirado' WHERE estado = 'aprobado' AND vence_en <= NOW()");

        // 2. Apagar 'disponible_hoy' en publicaciones cuya fecha de destacado haya concluido
        return Database::execute(
            "UPDATE publicaciones SET disponible_hoy = 0 WHERE disponible_hoy = 1 AND destacada_hasta IS NOT NULL AND destacada_hasta <= NOW()"
        );
    }
}
