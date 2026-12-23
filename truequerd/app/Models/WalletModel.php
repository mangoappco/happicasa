<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;
use Exception;

/**
 * Modelo para Fase 3 - M5: Wallet Comunitaria "Trukes" y Libro Mayor Inmutable (Ledger)
 */
class WalletModel extends Model
{
    public const PLATFORM_FEE_RATE = 0.05; // 5% comisión comunitaria en intercambios con Trukes

    /**
     * Genera un hash SHA-256 único para la transacción en el ledger
     */
    private static function generateTxHash(string $seed): string
    {
        return hash('sha256', $seed . '|' . microtime(true) . '|' . bin2hex(random_bytes(8)));
    }

    /**
     * Obtiene o inicializa la wallet de un usuario
     */
    public static function getOrCreateWallet(int $userId): array
    {
        $wallet = Database::fetch("SELECT * FROM wallets WHERE usuario_id = :uid LIMIT 1", ['uid' => $userId]);
        if ($wallet) {
            return $wallet;
        }

        Database::execute(
            "INSERT INTO wallets (usuario_id, saldo_trukes, saldo_bloqueado, total_ingresado_historico, total_gastado_historico)
             VALUES (:uid, 50.00, 0.00, 50.00, 0.00)",
            ['uid' => $userId]
        );

        $wallet = Database::fetch("SELECT * FROM wallets WHERE usuario_id = :uid LIMIT 1", ['uid' => $userId]);

        if ($wallet) {
            Database::execute(
                "INSERT INTO ledger_trukes (transaccion_hash, tipo_movimiento, wallet_origen_id, wallet_destino_id, monto, comision_plataforma_5pct, descripcion)
                 VALUES (:hash, 'bono_registro', NULL, :wid, 50.00, 0.00, 'Bono comunitario de bienvenida TruequeRD')",
                [
                    'hash' => self::generateTxHash("BONUS_{$userId}"),
                    'wid'  => (int)$wallet['id']
                ]
            );
        }

        return $wallet ?: [];
    }

    /**
     * Historial de movimientos de una wallet (Ledger de doble partida)
     */
    public static function getLedger(int $walletId, int $limit = 40): array
    {
        $sql = "SELECT l.*,
                       uo.nombre AS origen_nombre,
                       ud.nombre AS destino_nombre
                FROM ledger_trukes l
                LEFT JOIN wallets wo ON l.wallet_origen_id = wo.id
                LEFT JOIN usuarios uo ON wo.usuario_id = uo.id
                LEFT JOIN wallets wd ON l.wallet_destino_id = wd.id
                LEFT JOIN usuarios ud ON wd.usuario_id = ud.id
                WHERE l.wallet_origen_id = :wid1 OR l.wallet_destino_id = :wid2
                ORDER BY l.id DESC
                LIMIT $limit";

        return Database::fetchAll($sql, [
            'wid1' => $walletId,
            'wid2' => $walletId
        ]);
    }

    /**
     * Bloquea Trukes en escrow al enviar una propuesta con Trukes
     */
    public static function lockEscrow(int $userId, float $amount): bool
    {
        if ($amount <= 0) {
            return false;
        }

        $pdo = Database::getInstance();
        $startedTx = !$pdo->inTransaction();
        if ($startedTx) {
            $pdo->beginTransaction();
        }

        try {
            $wallet = Database::fetch(
                "SELECT * FROM wallets WHERE usuario_id = :uid FOR UPDATE",
                ['uid' => $userId]
            );

            if (!$wallet || (int)$wallet['bloqueado'] === 1 || (float)$wallet['saldo_trukes'] < $amount) {
                if ($startedTx && $pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                return false;
            }

            Database::execute(
                "UPDATE wallets
                 SET saldo_trukes = saldo_trukes - :amt1,
                     saldo_bloqueado = saldo_bloqueado + :amt2,
                     actualizado_en = NOW()
                 WHERE id = :wid",
                [
                    'amt1' => $amount,
                    'amt2' => $amount,
                    'wid'  => (int)$wallet['id']
                ]
            );

            if ($startedTx) {
                $pdo->commit();
            }
            return true;
        } catch (Exception $e) {
            if ($startedTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }

    /**
     * Libera Trukes del escrow de vuelta al saldo disponible (rechazo o cancelación)
     */
    public static function releaseEscrow(int $userId, float $amount): bool
    {
        if ($amount <= 0) {
            return true;
        }

        $pdo = Database::getInstance();
        $startedTx = !$pdo->inTransaction();
        if ($startedTx) {
            $pdo->beginTransaction();
        }

        try {
            $wallet = Database::fetch(
                "SELECT * FROM wallets WHERE usuario_id = :uid FOR UPDATE",
                ['uid' => $userId]
            );

            if (!$wallet) {
                if ($startedTx && $pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                return false;
            }

            $releaseAmt = min($amount, (float)$wallet['saldo_bloqueado']);
            if ($releaseAmt > 0) {
                Database::execute(
                    "UPDATE wallets
                     SET saldo_trukes = saldo_trukes + :amt1,
                         saldo_bloqueado = saldo_bloqueado - :amt2,
                         actualizado_en = NOW()
                     WHERE id = :wid",
                    [
                        'amt1' => $releaseAmt,
                        'amt2' => $releaseAmt,
                        'wid'  => (int)$wallet['id']
                    ]
                );
            }

            if ($startedTx) {
                $pdo->commit();
            }
            return true;
        } catch (Exception $e) {
            if ($startedTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }

    /**
     * Liquida el escrow al validar el PIN y cerrar el trueque
     */
    public static function settleEscrow(int $fromUserId, int $toUserId, float $amount, int $proposalId, string $codigoPropuesta): bool
    {
        if ($amount <= 0) {
            return true;
        }

        $pdo = Database::getInstance();
        $startedTx = !$pdo->inTransaction();
        if ($startedTx) {
            $pdo->beginTransaction();
        }

        try {
            $wFrom = Database::fetch("SELECT * FROM wallets WHERE usuario_id = :uid FOR UPDATE", ['uid' => $fromUserId]);
            $wTo   = self::getOrCreateWallet($toUserId);

            if (!$wFrom || !$wTo || (float)$wFrom['saldo_bloqueado'] < $amount) {
                if ($startedTx && $pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                return false;
            }

            $fee = round($amount * self::PLATFORM_FEE_RATE, 2);
            $net = round($amount - $fee, 2);

            // Descontar de bloqueado en origen
            Database::execute(
                "UPDATE wallets
                 SET saldo_bloqueado = saldo_bloqueado - :amt1,
                     total_gastado_historico = total_gastado_historico + :amt2,
                     actualizado_en = NOW()
                 WHERE id = :wid",
                [
                    'amt1' => $amount,
                    'amt2' => $amount,
                    'wid'  => (int)$wFrom['id']
                ]
            );

            // Acreditar neto en destino
            Database::execute(
                "UPDATE wallets
                 SET saldo_trukes = saldo_trukes + :net1,
                     total_ingresado_historico = total_ingresado_historico + :net2,
                     actualizado_en = NOW()
                 WHERE id = :wid",
                [
                    'net1' => $net,
                    'net2' => $net,
                    'wid'  => (int)$wTo['id']
                ]
            );

            // Asiento inmutable en Ledger
            Database::execute(
                "INSERT INTO ledger_trukes (
                    transaccion_hash, tipo_movimiento, wallet_origen_id, wallet_destino_id,
                    monto, comision_plataforma_5pct, referencia_tipo, referencia_id, descripcion
                ) VALUES (
                    :hash, 'trueque_triangular', :wo, :wd,
                    :monto, :fee, 'propuesta_trueque', :ref_id, :desc
                )",
                [
                    'hash'   => self::generateTxHash("SETTLE_{$proposalId}_{$fromUserId}_{$toUserId}"),
                    'wo'     => (int)$wFrom['id'],
                    'wd'     => (int)$wTo['id'],
                    'monto'  => $amount,
                    'fee'    => $fee,
                    'ref_id' => $proposalId,
                    'desc'   => "Cierre de trueque #{$codigoPropuesta} (Neto: {$net} Coins, Comisión 5%: {$fee} Coins)"
                ]
            );

            if ($startedTx) {
                $pdo->commit();
            }
            return true;
        } catch (Exception $e) {
            if ($startedTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }

    /**
     * Transferencia directa P2P de Trukes entre miembros (Trueque Triangular)
     */
    public static function transferP2P(int $fromUserId, string $toPhone, float $amount, string $concept): array
    {
        if ($amount <= 0) {
            return ['success' => false, 'error' => 'El monto debe ser mayor que 0 Coins.'];
        }

        // Normalizar búsqueda por últimos 10 dígitos del teléfono RD
        $digits = preg_replace('/\D/', '', $toPhone);
        if (strlen($digits) === 10) {
            $normalizedPhone = '+1' . $digits;
        } elseif (strlen($digits) === 11 && str_starts_with($digits, '1')) {
            $normalizedPhone = '+' . $digits;
        } else {
            $normalizedPhone = trim($toPhone);
        }

        $destUser = Database::fetch(
            "SELECT id, nombre, telefono FROM usuarios WHERE telefono = :tel1 OR telefono = :tel2 LIMIT 1",
            ['tel1' => $normalizedPhone, 'tel2' => $digits]
        );

        if (!$destUser) {
            return ['success' => false, 'error' => 'No se encontró ningún miembro con ese número de WhatsApp en TruequeRD.'];
        }

        $toUserId = (int)$destUser['id'];
        if ($toUserId === $fromUserId) {
            return ['success' => false, 'error' => 'No puedes transferir Trukes a tu propia cuenta.'];
        }

        $pdo = Database::getInstance();
        $pdo->beginTransaction();

        try {
            $wFrom = Database::fetch("SELECT * FROM wallets WHERE usuario_id = :uid FOR UPDATE", ['uid' => $fromUserId]);
            $wTo   = self::getOrCreateWallet($toUserId);

            if (!$wFrom || (int)$wFrom['bloqueado'] === 1) {
                $pdo->rollBack();
                return ['success' => false, 'error' => 'Tu wallet no está habilitada para transferencias.'];
            }

            if ((float)$wFrom['saldo_trukes'] < $amount) {
                $pdo->rollBack();
                return ['success' => false, 'error' => 'Saldo de Coins insuficiente en tu Wallet Comunitaria.'];
            }

            $fee = round($amount * self::PLATFORM_FEE_RATE, 2);
            $net = round($amount - $fee, 2);

            Database::execute(
                "UPDATE wallets
                 SET saldo_trukes = saldo_trukes - :amt1,
                     total_gastado_historico = total_gastado_historico + :amt2,
                     actualizado_en = NOW()
                 WHERE id = :wid",
                ['amt1' => $amount, 'amt2' => $amount, 'wid' => (int)$wFrom['id']]
            );

            Database::execute(
                "UPDATE wallets
                 SET saldo_trukes = saldo_trukes + :net1,
                     total_ingresado_historico = total_ingresado_historico + :net2,
                     actualizado_en = NOW()
                 WHERE id = :wid",
                ['net1' => $net, 'net2' => $net, 'wid' => (int)$wTo['id']]
            );

            $desc = !empty($concept)
                ? "Envío a {$destUser['nombre']}: {$concept}"
                : "Transferencia triangular a {$destUser['nombre']}";

            Database::execute(
                "INSERT INTO ledger_trukes (
                    transaccion_hash, tipo_movimiento, wallet_origen_id, wallet_destino_id,
                    monto, comision_plataforma_5pct, referencia_tipo, descripcion
                ) VALUES (
                    :hash, 'trueque_triangular', :wo, :wd,
                    :monto, :fee, 'transferencia_p2p', :desc
                )",
                [
                    'hash'  => self::generateTxHash("P2P_{$fromUserId}_{$toUserId}_{$amount}"),
                    'wo'    => (int)$wFrom['id'],
                    'wd'    => (int)$wTo['id'],
                    'monto' => $amount,
                    'fee'   => $fee,
                    'desc'  => $desc
                ]
            );

            $pdo->commit();

            BarterModel::notifyUser(
                $toUserId,
                'Recibiste Coins',
                "Has recibido {$net} Coins en tu Wallet Comunitaria.",
                'wallet',
                'sistema'
            );

            return ['success' => true, 'net' => $net, 'fee' => $fee, 'dest_name' => $destUser['nombre']];
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['success' => false, 'error' => 'Error interno procesando la transferencia.'];
        }
    }

    /**
     * Ajuste administrativo de Trukes (emisión o corrección)
     */
    public static function adminAdjust(int $targetUserId, float $amount, string $motivo, int $adminId): bool
    {
        if ($amount == 0.0) {
            return false;
        }

        $wallet = self::getOrCreateWallet($targetUserId);
        if (!$wallet) {
            return false;
        }

        $pdo = Database::getInstance();
        $pdo->beginTransaction();

        try {
            if ($amount > 0) {
                Database::execute(
                    "UPDATE wallets SET saldo_trukes = saldo_trukes + :a1, total_ingresado_historico = total_ingresado_historico + :a2 WHERE id = :wid",
                    ['a1' => $amount, 'a2' => $amount, 'wid' => (int)$wallet['id']]
                );
                $wo = null;
                $wd = (int)$wallet['id'];
            } else {
                $abs = abs($amount);
                Database::execute(
                    "UPDATE wallets SET saldo_trukes = GREATEST(0, saldo_trukes - :a1), total_gastado_historico = total_gastado_historico + :a2 WHERE id = :wid",
                    ['a1' => $abs, 'a2' => $abs, 'wid' => (int)$wallet['id']]
                );
                $wo = (int)$wallet['id'];
                $wd = null;
            }

            Database::execute(
                "INSERT INTO ledger_trukes (transaccion_hash, tipo_movimiento, wallet_origen_id, wallet_destino_id, monto, comision_plataforma_5pct, referencia_tipo, referencia_id, descripcion)
                 VALUES (:hash, 'ajuste_admin', :wo, :wd, :monto, 0.00, 'admin', :aid, :desc)",
                [
                    'hash'  => self::generateTxHash("ADMIN_{$adminId}_{$targetUserId}_{$amount}"),
                    'wo'    => $wo,
                    'wd'    => $wd,
                    'monto' => abs($amount),
                    'aid'   => $adminId,
                    'desc'  => "Ajuste Admin: {$motivo}"
                ]
            );

            $pdo->commit();
            return true;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }

    /**
     * Estadísticas globales M5 para Admin
     */
    public static function getGlobalStats(): array
    {
        return Database::fetch("SELECT
            (SELECT COALESCE(SUM(saldo_trukes), 0) FROM wallets) AS circulante_disponible,
            (SELECT COALESCE(SUM(saldo_bloqueado), 0) FROM wallets) AS en_escrow,
            (SELECT COALESCE(SUM(monto), 0) FROM ledger_trukes WHERE tipo_movimiento = 'trueque_triangular') AS volumen_transado,
            (SELECT COALESCE(SUM(comision_plataforma_5pct), 0) FROM ledger_trukes) AS total_comisiones
        ") ?: [
            'circulante_disponible' => 0,
            'en_escrow'             => 0,
            'volumen_transado'      => 0,
            'total_comisiones'      => 0
        ];
    }

    /**
     * Últimos movimientos globales del Ledger para auditoría Admin
     */
    public static function getRecentGlobalLedger(int $limit = 30): array
    {
        $sql = "SELECT l.*,
                       uo.nombre AS origen_nombre,
                       ud.nombre AS destino_nombre
                FROM ledger_trukes l
                LEFT JOIN wallets wo ON l.wallet_origen_id = wo.id
                LEFT JOIN usuarios uo ON wo.usuario_id = uo.id
                LEFT JOIN wallets wd ON l.wallet_destino_id = wd.id
                LEFT JOIN usuarios ud ON wd.usuario_id = ud.id
                ORDER BY l.id DESC
                LIMIT $limit";

        return Database::fetchAll($sql);
    }
}
