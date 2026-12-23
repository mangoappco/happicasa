<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Sello de Autoría Técnica (SHA-256 + Timestamp) para Banco de Ideas RD
 */
class IdeaHashService
{
    public static function generate(
        int $userId,
        string $title,
        string $problem,
        string $solution,
        string $timestamp
    ): string {
        $payload = implode('|', [
            (string)$userId,
            trim($title),
            trim($problem),
            trim($solution),
            $timestamp,
            APP_SECRET
        ]);

        return hash('sha256', $payload);
    }
}
