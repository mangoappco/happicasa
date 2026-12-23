<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class WalletModel
{
    public function getOrCreate(int $userId): array
    {
        $row = Database::fetch("SELECT * FROM carpool_wallets WHERE user_id = :uid LIMIT 1", ['uid' => $userId]);
        if ($row !== null) {
            return $row;
        }
        Database::execute(
            "INSERT INTO carpool_wallets (user_id, available_balance_rd, pending_release_rd, prepaid_commission_rd)
             VALUES (:uid, 0.00, 0.00, 0.00)",
            ['uid' => $userId]
        );
        return Database::fetch("SELECT * FROM carpool_wallets WHERE user_id = :uid LIMIT 1", ['uid' => $userId]) ?? [
            'user_id' => $userId,
            'available_balance_rd' => '0.00',
            'pending_release_rd' => '0.00',
            'prepaid_commission_rd' => '0.00',
        ];
    }

    public function listTransactions(int $userId, int $limit = 40): array
    {
        return Database::fetchAll(
            "SELECT * FROM carpool_wallet_tx WHERE user_id = :uid ORDER BY created_at DESC LIMIT " . (int) $limit,
            ['uid' => $userId]
        );
    }

    public function addPendingPayout(int $userId, int $bookingId, float $amount, string $description): void
    {
        $this->getOrCreate($userId);
        Database::execute(
            "UPDATE carpool_wallets SET pending_release_rd = pending_release_rd + :amt WHERE user_id = :uid",
            ['amt' => $amount, 'uid' => $userId]
        );
        $this->logTx($userId, $bookingId, 'payout_pending', $amount, $description, date('Y-m-d H:i:s', strtotime('+24 hours')));
    }

    public function releasePendingToAvailable(int $userId, int $bookingId, float $amount, string $description): void
    {
        $this->getOrCreate($userId);
        Database::execute(
            "UPDATE carpool_wallets
             SET pending_release_rd = GREATEST(0, pending_release_rd - :amt1),
                 available_balance_rd = available_balance_rd + :amt2
             WHERE user_id = :uid",
            ['amt1' => $amount, 'amt2' => $amount, 'uid' => $userId]
        );
        $this->logTx($userId, $bookingId, 'payout_released', $amount, $description);
    }

    public function deductCashCommission(int $userId, int $bookingId, float $feeAmount, string $description): void
    {
        $this->getOrCreate($userId);
        Database::execute(
            "UPDATE carpool_wallets
             SET prepaid_commission_rd = GREATEST(0, prepaid_commission_rd - :amt)
             WHERE user_id = :uid",
            ['amt' => $feeAmount, 'uid' => $userId]
        );
        $this->logTx($userId, $bookingId, 'cash_fee_deducted', -$feeAmount, $description);
    }

    public function topupPrepaid(int $userId, float $amount, string $description = 'Recarga de saldo prepagado para viajes en efectivo'): void
    {
        $this->getOrCreate($userId);
        Database::execute(
            "UPDATE carpool_wallets SET prepaid_commission_rd = prepaid_commission_rd + :amt WHERE user_id = :uid",
            ['amt' => $amount, 'uid' => $userId]
        );
        $this->logTx($userId, null, 'prepaid_topup', $amount, $description);
    }

    public function creditCompensation(int $userId, int $bookingId, float $amount, string $description): void
    {
        $this->getOrCreate($userId);
        Database::execute(
            "UPDATE carpool_wallets SET available_balance_rd = available_balance_rd + :amt WHERE user_id = :uid",
            ['amt' => $amount, 'uid' => $userId]
        );
        $this->logTx($userId, $bookingId, 'cancellation_comp', $amount, $description);
    }

    private function logTx(int $userId, ?int $bookingId, string $type, float $amount, string $description, ?string $releaseAt = null): void
    {
        Database::execute(
            "INSERT INTO carpool_wallet_tx (user_id, booking_id, tx_type, amount_rd, description, release_at)
             VALUES (:uid, :bid, :type, :amt, :desc, :rel)",
            [
                'uid' => $userId,
                'bid' => $bookingId,
                'type' => $type,
                'amt' => $amount,
                'desc' => $description,
                'rel' => $releaseAt,
            ]
        );
    }
}
