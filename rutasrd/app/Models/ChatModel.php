<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ChatModel
{
    public function listMessages(int $bookingId): array
    {
        return Database::fetchAll(
            "SELECT m.*, u.nombre AS sender_name, u.avatar AS sender_avatar
             FROM carpool_messages m
             INNER JOIN usuarios u ON u.id = m.sender_id
             WHERE m.booking_id = :bid
             ORDER BY m.created_at ASC, m.id ASC",
            ['bid' => $bookingId]
        );
    }

    public function addMessage(int $bookingId, int $senderId, string $message): int
    {
        Database::execute(
            "INSERT INTO carpool_messages (booking_id, sender_id, message) VALUES (:bid, :sid, :msg)",
            [
                'bid' => $bookingId,
                'sid' => $senderId,
                'msg' => trim($message),
            ]
        );
        return (int) Database::lastInsertId();
    }
}
