<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Abstracción de Respuestas HTTP
 */
class Response
{
    public static function json(mixed $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function redirect(string $path, int $statusCode = 302): void
    {
        http_response_code($statusCode);
        if (!str_starts_with($path, 'http://') && !str_starts_with($path, 'https://')) {
            $path = rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
        }
        header("Location: $path");
        exit;
    }

    public static function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL;
        header("Location: $referer");
        exit;
    }
}
