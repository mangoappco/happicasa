<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ReviewModel
{
    public function hasReviewed(int $bookingId, int $reviewerId): bool
    {
        $row = Database::fetch(
            "SELECT id FROM carpool_reviews WHERE booking_id = :bid AND reviewer_id = :rid LIMIT 1",
            ['bid' => $bookingId, 'rid' => $reviewerId]
        );
        return $row !== null;
    }

    public function create(array $data): int
    {
        Database::execute(
            "INSERT INTO carpool_reviews (booking_id, reviewer_id, reviewed_user_id, role_reviewed, rating, comment)
             VALUES (:bid, :rid, :ruid, :role, :rating, :comment)",
            [
                'bid' => $data['booking_id'],
                'rid' => $data['reviewer_id'],
                'ruid' => $data['reviewed_user_id'],
                'role' => $data['role_reviewed'],
                'rating' => max(1, min(5, (int) $data['rating'])),
                'comment' => $data['comment'] ?? null,
            ]
        );
        return (int) Database::lastInsertId();
    }

    public function listByUser(int $reviewedUserId): array
    {
        return Database::fetchAll(
            "SELECT r.*, u.nombre AS reviewer_name
             FROM carpool_reviews r
             INNER JOIN usuarios u ON u.id = r.reviewer_id
             WHERE r.reviewed_user_id = :uid
             ORDER BY r.created_at DESC
             LIMIT 30",
            ['uid' => $reviewedUserId]
        );
    }
}
