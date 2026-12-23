<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo de Mensajería Interna de Negociación de Trueque
 */
class ChatModel extends Model
{
    public static function sendMessage(
        int $proposalId,
        int $senderId,
        int $receiverId,
        string $message,
        string $tipo = 'texto',
        ?int $zoneId = null
    ): int {
        $sql = "INSERT INTO chat_mensajes (
                    propuesta_id, emisor_id, receptor_id, mensaje, tipo_mensaje, zona_segura_propuesta_id, leido
                ) VALUES (
                    :propuesta_id, :emisor_id, :receptor_id, :mensaje, :tipo_mensaje, :zona_id, 0
                )";

        Database::execute($sql, [
            'propuesta_id' => $proposalId,
            'emisor_id'    => $senderId,
            'receptor_id'  => $receiverId,
            'mensaje'      => $message,
            'tipo_mensaje' => $tipo,
            'zona_id'      => $zoneId
        ]);

        return (int)Database::lastInsertId();
    }

    public static function getMessages(int $proposalId, int $afterId = 0): array
    {
        $params = ['pid' => $proposalId];
        $where = "m.propuesta_id = :pid";

        if ($afterId > 0) {
            $where .= " AND m.id > :after_id";
            $params['after_id'] = $afterId;
        }

        $sql = "SELECT m.*, 
                       u.nombre AS emisor_nombre, u.avatar AS emisor_avatar,
                       z.nombre AS zona_nombre, z.direccion AS zona_direccion
                FROM chat_mensajes m
                INNER JOIN usuarios u ON m.emisor_id = u.id
                LEFT JOIN zonas_seguras z ON m.zona_segura_propuesta_id = z.id
                WHERE $where
                ORDER BY m.id ASC";

        return Database::fetchAll($sql, $params);
    }

    public static function markAsRead(int $proposalId, int $userId): void
    {
        $sql = "UPDATE chat_mensajes SET leido = 1 
                WHERE propuesta_id = :pid AND receptor_id = :uid AND leido = 0";
        Database::execute($sql, ['pid' => $proposalId, 'uid' => $userId]);
    }
}
