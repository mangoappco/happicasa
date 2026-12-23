<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo de Negociación, Propuestas de Trueque, Validación PIN/QR y Reputación
 */
class BarterModel extends Model
{
    /**
     * Crea una propuesta de trueque (directo o mixto)
     */
    public static function createProposal(array $data, array $offeredItemIds = []): int
    {
        Database::beginTransaction();
        try {
            // Generar código único de propuesta
            $code = 'TRQ-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));

            // Generar PIN de cierre de 6 dígitos numéricos
            $pin = (string)random_int(100000, 999999);
            $qrToken = bin2hex(random_bytes(32));

            $montoTrukes = !empty($data['monto_trukes']) ? (float)$data['monto_trukes'] : 0.00;
            if ($montoTrukes > 0) {
                $locked = WalletModel::lockEscrow((int)$data['usuario_proponente_id'], $montoTrukes);
                if (!$locked) {
                    throw new \RuntimeException('Saldo de Coins insuficiente para respaldar esta propuesta.');
                }
            }

            $montoRd = !empty($data['monto_diferencia_rd']) ? (float)$data['monto_diferencia_rd'] : 0.00;
            $fee9 = round($montoRd * 0.09, 2);
            $neto91 = round($montoRd - $fee9, 2);

            $sql = "INSERT INTO propuestas_trueque (
                        codigo_propuesta, publicacion_objetivo_id, usuario_proponente_id,
                        usuario_receptor_id, tipo_propuesta, monto_diferencia_rd, monto_trukes,
                        quien_paga_diferencia, estado_pago, referencia_pago, comprobante_pago,
                        retencion_plataforma_9_rd, pago_neto_91_rd,
                        mensaje_inicial, estado, pin_cierre, qr_token
                    ) VALUES (
                        :codigo, :pub_id, :proponente_id, :receptor_id, :tipo,
                        :monto, :monto_trukes, :quien_paga, :est_pago, :ref_pago, :comp_pago,
                        :fee9, :neto91,
                        :mensaje, 'pendiente', :pin, :qr
                    )";

            Database::execute($sql, [
                'codigo'        => $code,
                'pub_id'        => $data['publicacion_objetivo_id'],
                'proponente_id' => $data['usuario_proponente_id'],
                'receptor_id'   => $data['usuario_receptor_id'],
                'tipo'          => $data['tipo_propuesta'] ?? '100_trueque',
                'monto'         => $montoRd,
                'monto_trukes'  => $montoTrukes,
                'quien_paga'    => $data['quien_paga_diferencia'] ?? 'ninguno',
                'est_pago'      => $data['estado_pago'] ?? 'no_aplica',
                'ref_pago'      => $data['referencia_pago'] ?? null,
                'comp_pago'     => $data['comprobante_pago'] ?? null,
                'fee9'          => $fee9,
                'neto91'        => $neto91,
                'mensaje'       => $data['mensaje_inicial'],
                'pin'           => $pin,
                'qr'            => $qrToken
            ]);

            $proposalId = (int)Database::lastInsertId();

            // Vincular ítems ofrecidos a cambio
            foreach ($offeredItemIds as $offeredId) {
                if ((int)$offeredId > 0) {
                    Database::execute(
                        "INSERT INTO propuestas_items (propuesta_id, publicacion_ofrecida_id) VALUES (:pid, :item_id)",
                        ['pid' => $proposalId, 'item_id' => (int)$offeredId]
                    );
                }
            }

            // Crear primer mensaje en el chat
            ChatModel::sendMessage(
                $proposalId,
                $data['usuario_proponente_id'],
                $data['usuario_receptor_id'],
                $data['mensaje_inicial'],
                'texto'
            );

            // Crear notificación para el receptor
            self::notifyUser(
                $data['usuario_receptor_id'],
                'Nueva propuesta de trueque recibida',
                'Has recibido una oferta de trueque para tu publicación.',
                'trueque/chat/' . $proposalId,
                'propuesta'
            );

            Database::commit();
            return $proposalId;
        } catch (\Throwable $e) {
            Database::rollBack();
            throw $e;
        }
    }

    /**
     * Obtiene una propuesta completa con datos de publicación objetivo e ítems ofrecidos
     */
    public static function getProposalById(int $id): ?array
    {
        $sql = "SELECT pt.*,
                       po.titulo AS target_titulo, po.slug AS target_slug, po.tipo AS target_tipo,
                       po.imagen_principal AS target_imagen, po.valor_estimado_rd AS target_valor,
                       po.provincia_id AS target_provincia_id,
                       u_prop.nombre AS proponente_nombre, u_prop.telefono AS proponente_telefono, 
                       u_prop.avatar AS proponente_avatar, u_prop.kyc_nivel AS proponente_kyc_nivel,
                       u_prop.kyc_estado AS proponente_kyc_estado, u_prop.reputacion_puntos AS proponente_reputacion,
                       u_rec.nombre AS receptor_nombre, u_rec.telefono AS receptor_telefono,
                       u_rec.avatar AS receptor_avatar, u_rec.kyc_nivel AS receptor_kyc_nivel,
                       u_rec.kyc_estado AS receptor_kyc_estado, u_rec.reputacion_puntos AS receptor_reputacion,
                       zs.nombre AS zona_nombre, zs.direccion AS zona_direccion, zs.horario_recomendado AS zona_horario
                FROM propuestas_trueque pt
                INNER JOIN publicaciones po ON pt.publicacion_objetivo_id = po.id
                INNER JOIN usuarios u_prop ON pt.usuario_proponente_id = u_prop.id
                INNER JOIN usuarios u_rec ON pt.usuario_receptor_id = u_rec.id
                LEFT JOIN zonas_seguras zs ON pt.zona_segura_id = zs.id
                WHERE pt.id = :id
                LIMIT 1";

        $proposal = Database::fetch($sql, ['id' => $id]);
        if (!$proposal) {
            return null;
        }

        // Obtener los ítems ofrecidos por el proponente
        $sqlItems = "SELECT pi.*, p.titulo, p.slug, p.tipo, p.imagen_principal, p.valor_estimado_rd, p.estado_bien
                     FROM propuestas_items pi
                     INNER JOIN publicaciones p ON pi.publicacion_ofrecida_id = p.id
                     WHERE pi.propuesta_id = :pid";
        $proposal['items_ofrecidos'] = Database::fetchAll($sqlItems, ['pid' => $id]);

        return $proposal;
    }

    /**
     * Lista propuestas del usuario (enviadas y recibidas)
     */
    public static function getUserProposals(int $userId): array
    {
        $sql = "SELECT pt.*,
                       po.titulo AS target_titulo, po.imagen_principal AS target_imagen,
                       u_prop.nombre AS proponente_nombre, u_rec.nombre AS receptor_nombre,
                       zs.nombre AS zona_nombre
                FROM propuestas_trueque pt
                INNER JOIN publicaciones po ON pt.publicacion_objetivo_id = po.id
                INNER JOIN usuarios u_prop ON pt.usuario_proponente_id = u_prop.id
                INNER JOIN usuarios u_rec ON pt.usuario_receptor_id = u_rec.id
                LEFT JOIN zonas_seguras zs ON pt.zona_segura_id = zs.id
                WHERE pt.usuario_proponente_id = :uid1 OR pt.usuario_receptor_id = :uid2
                ORDER BY pt.id DESC";

        return Database::fetchAll($sql, ['uid1' => $userId, 'uid2' => $userId]);
    }

    /**
     * Acepta una propuesta de trueque
     */
    public static function acceptProposal(int $proposalId, int $userId): bool
    {
        $proposal = self::getProposalById($proposalId);
        if (!$proposal || (int)$proposal['usuario_receptor_id'] !== $userId) {
            return false;
        }

        Database::execute(
            "UPDATE propuestas_trueque
             SET estado = 'aceptada',
                 estado_pago = CASE WHEN tipo_propuesta = 'mixto' THEN 'confirmado' ELSE estado_pago END,
                 actualizado_en = NOW()
             WHERE id = :id",
            ['id' => $proposalId]
        );

        // Notificar en el chat
        ChatModel::sendMessage(
            $proposalId,
            $userId,
            (int)$proposal['usuario_proponente_id'],
            '🎉 ¡Propuesta de trueque aceptada! Acordemos el punto de encuentro seguro y valida con tu PIN al recibir.',
            'sistema'
        );

        self::notifyUser(
            (int)$proposal['usuario_proponente_id'],
            '¡Tu propuesta de trueque fue aceptada!',
            'El propietario aceptó el trueque. Coordina la entrega en una Zona Segura.',
            'trueque/chat/' . $proposalId,
            'propuesta'
        );

        return true;
    }

    /**
     * Rechaza una propuesta de trueque
     */
    public static function rejectProposal(int $proposalId, int $userId): bool
    {
        $proposal = self::getProposalById($proposalId);
        if (!$proposal || (int)$proposal['usuario_receptor_id'] !== $userId) {
            return false;
        }

        Database::execute(
            "UPDATE propuestas_trueque
             SET estado = 'rechazada',
                 estado_pago = CASE WHEN tipo_propuesta = 'mixto' THEN 'rechazado' ELSE estado_pago END,
                 actualizado_en = NOW()
             WHERE id = :id",
            ['id' => $proposalId]
        );

        // Liberar Trukes en escrow si había monto retenido
        if (!empty($proposal['monto_trukes']) && (float)$proposal['monto_trukes'] > 0) {
            WalletModel::releaseEscrow((int)$proposal['usuario_proponente_id'], (float)$proposal['monto_trukes']);
        }

        ChatModel::sendMessage(
            $proposalId,
            $userId,
            (int)$proposal['usuario_proponente_id'],
            'La propuesta fue rechazada por el propietario.',
            'sistema'
        );

        return true;
    }

    /**
     * Asigna un Punto Seguro de Trueque en RD
     */
    public static function setSafeZone(int $proposalId, int $zoneId, int $userId): bool
    {
        $proposal = self::getProposalById($proposalId);
        if (!$proposal) {
            return false;
        }

        $partnerId = ((int)$proposal['usuario_proponente_id'] === $userId) 
            ? (int)$proposal['usuario_receptor_id'] 
            : (int)$proposal['usuario_proponente_id'];

        Database::execute(
            "UPDATE propuestas_trueque SET zona_segura_id = :zid, actualizado_en = NOW() WHERE id = :id",
            ['zid' => $zoneId, 'id' => $proposalId]
        );

        $zona = Database::fetch("SELECT nombre, direccion FROM zonas_seguras WHERE id = :id", ['id' => $zoneId]);
        $nombreZona = $zona ? $zona['nombre'] . ' (' . $zona['direccion'] . ')' : 'Zona Segura';

        ChatModel::sendMessage(
            $proposalId,
            $userId,
            $partnerId,
            "📍 Punto de Encuentro Seguro acordado: *{$nombreZona}*",
            'proposicion_zona_segura',
            $zoneId
        );

        return true;
    }

    /**
     * Valida el PIN de 6 dígitos presencialmente y CIERRA el trueque
     */
    public static function validatePin(int $proposalId, string $pin, int $userId): array
    {
        $proposal = self::getProposalById($proposalId);
        if (!$proposal) {
            return ['success' => false, 'error' => 'Propuesta no encontrada'];
        }

        if ($proposal['estado'] === 'completada') {
            return ['success' => false, 'error' => 'Este trueque ya fue completado previamente.'];
        }

        if ($proposal['estado'] !== 'aceptada') {
            return ['success' => false, 'error' => 'La propuesta debe estar aceptada antes de validar el PIN presencial.'];
        }

        // Comparar PIN numérico de 6 dígitos
        if (!hash_equals((string)$proposal['pin_cierre'], trim($pin))) {
            return ['success' => false, 'error' => 'El código PIN ingresado es incorrecto. Verifica el número en la app del otro miembro.'];
        }

        Database::beginTransaction();
        try {
            // 1. Marcar propuesta como completada
            Database::execute(
                "UPDATE propuestas_trueque SET estado = 'completada', pin_validado_en = NOW(), actualizado_en = NOW() WHERE id = :id",
                ['id' => $proposalId]
            );

            // 2. Marcar publicación objetivo como finalizada
            Database::execute(
                "UPDATE publicaciones SET estado = 'completada' WHERE id = :id",
                ['id' => $proposal['publicacion_objetivo_id']]
            );

            // 3. Marcar publicaciones ofrecidas como finalizadas
            foreach ($proposal['items_ofrecidos'] as $item) {
                Database::execute(
                    "UPDATE publicaciones SET estado = 'completada' WHERE id = :id",
                    ['id' => $item['publicacion_ofrecida_id']]
                );
            }

            // 4. Liquidar Trukes en escrow si el trueque incluye Trukes (M5)
            if (!empty($proposal['monto_trukes']) && (float)$proposal['monto_trukes'] > 0) {
                $settled = WalletModel::settleEscrow(
                    (int)$proposal['usuario_proponente_id'],
                    (int)$proposal['usuario_receptor_id'],
                    (float)$proposal['monto_trukes'],
                    $proposalId,
                    (string)$proposal['codigo_propuesta']
                );
                if (!$settled) {
                    throw new \RuntimeException('No se pudo liquidar el saldo de Coins retenido en escrow.');
                }
            }

            // 5. Incrementar contador de trueques e impacto ecológico para ambos
            Database::execute(
                "UPDATE usuarios SET 
                    total_trueques_completados = total_trueques_completados + 1,
                    impacto_articulos_reutilizados = impacto_articulos_reutilizados + 1,
                    reputacion_puntos = reputacion_puntos + 15
                 WHERE id IN (:u1, :u2)",
                ['u1' => $proposal['usuario_proponente_id'], 'u2' => $proposal['usuario_receptor_id']]
            );

            // 5. Mensaje de cierre en el chat
            ChatModel::sendMessage(
                $proposalId,
                $userId,
                ((int)$proposal['usuario_proponente_id'] === $userId) ? (int)$proposal['usuario_receptor_id'] : (int)$proposal['usuario_proponente_id'],
                '🏆 ¡TRUEQUE COMPLETADO EXITOSAMENTE! El PIN presencial fue validado con éxito. Ambos usuarios han sumado +15 Puntos de Confianza.',
                'sistema'
            );

            Database::commit();
            return ['success' => true, 'message' => '¡PIN validado exitosamente! El trueque ha concluido.'];
        } catch (\Throwable $e) {
            Database::rollBack();
            return ['success' => false, 'error' => 'Error al cerrar el trueque: ' . $e->getMessage()];
        }
    }

    /**
     * Califica y retroalimenta la reputación tras el cierre
     */
    public static function submitReview(array $data): bool
    {
        $existing = Database::fetch(
            "SELECT id FROM calificaciones_reputacion WHERE propuesta_id = :pid AND calificador_id = :uid",
            ['pid' => $data['propuesta_id'], 'uid' => $data['calificador_id']]
        );

        if ($existing) {
            return false;
        }

        $puntosSumar = (int)$data['puntuacion'] * 5; // Ej: 5 estrellas = +25 puntos

        $sql = "INSERT INTO calificaciones_reputacion (
                    propuesta_id, calificador_id, calificado_id, puntuacion,
                    puntualidad, veracidad_producto, talento_validado, comentario,
                    puntos_confianza_sumados
                ) VALUES (
                    :pid, :calificador_id, :calificado_id, :puntuacion,
                    :puntualidad, :veracidad, :talento, :comentario, :puntos
                )";

        Database::execute($sql, [
            'pid'            => $data['propuesta_id'],
            'calificador_id' => $data['calificador_id'],
            'calificado_id'  => $data['calificado_id'],
            'puntuacion'     => $data['puntuacion'],
            'puntualidad'    => $data['puntualidad'] ?? 5,
            'veracidad'      => $data['veracidad_producto'] ?? 5,
            'talento'        => !empty($data['talento_validado']) ? 1 : 0,
            'comentario'     => $data['comentario'] ?? null,
            'puntos'         => $puntosSumar
        ]);

        // Recalcular promedio de estrellas del calificado
        $avg = Database::fetchColumn(
            "SELECT AVG(puntuacion) FROM calificaciones_reputacion WHERE calificado_id = :uid",
            ['uid' => $data['calificado_id']]
        );

        Database::execute(
            "UPDATE usuarios SET 
                calificacion_promedio = :avg, 
                total_calificaciones = total_calificaciones + 1,
                reputacion_puntos = reputacion_puntos + :puntos
             WHERE id = :uid",
            ['avg' => round((float)$avg, 2), 'puntos' => $puntosSumar, 'uid' => $data['calificado_id']]
        );

        return true;
    }

    public static function hasUserReviewed(int $proposalId, int $userId): bool
    {
        $row = Database::fetch(
            "SELECT id FROM calificaciones_reputacion WHERE propuesta_id = :pid AND calificador_id = :uid",
            ['pid' => $proposalId, 'uid' => $userId]
        );
        return $row !== null;
    }

    /**
     * Obtiene las calificaciones y opiniones escritas recibidas por un usuario
     */
    public static function getUserReviews(int $userId, int $limit = 10): array
    {
        $sql = "SELECT c.id, c.puntuacion, c.puntualidad, c.veracidad_producto,
                       c.talento_validado, c.comentario, c.creado_en,
                       u.nombre AS calificador_nombre, u.avatar AS calificador_avatar
                FROM calificaciones_reputacion c
                INNER JOIN usuarios u ON c.calificador_id = u.id
                WHERE c.calificado_id = :uid
                ORDER BY c.id DESC
                LIMIT $limit";

        return Database::fetchAll($sql, ['uid' => $userId]);
    }

    public static function notifyUser(int $userId, string $title, string $message, string $link, string $type = 'sistema'): void
    {
        Database::execute(
            "INSERT INTO notificaciones (usuario_id, titulo, mensaje, enlace, tipo) VALUES (:uid, :titulo, :msg, :link, :tipo)",
            ['uid' => $userId, 'titulo' => $title, 'msg' => $message, 'link' => $link, 'tipo' => $type]
        );
    }

    public static function isChatUnlocked(array $proposal): bool
    {
        if (($proposal['tipo_propuesta'] ?? '100_trueque') !== 'mixto') {
            return true;
        }
        return in_array($proposal['estado_pago'] ?? 'no_aplica', ['prepagado_pendiente_confirmacion', 'confirmado'], true);
    }

    public static function getAllowedReceiptsForUser(int $userId): array
    {
        $rows = Database::fetchAll(
            "SELECT comprobante_pago
             FROM propuestas_trueque
             WHERE comprobante_pago IS NOT NULL
               AND (usuario_proponente_id = :u1 OR usuario_receptor_id = :u2)",
            ['u1' => $userId, 'u2' => $userId]
        );
        return array_values(array_filter(array_map(static fn($r) => basename((string)$r['comprobante_pago']), $rows)));
    }
}
