<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class MediaController extends Controller
{
    public function show(string $folder, string $filename): void
    {
        $allowedFolders = ['vehiculos', 'kyc', 'avatars'];
        if (!in_array($folder, $allowedFolders, true)) {
            http_response_code(404);
            exit;
        }

        $safeName = basename($filename);
        if (!preg_match('/^[a-zA-Z0-9._-]+$/', $safeName)) {
            http_response_code(404);
            exit;
        }

        if ($folder === 'kyc' && !$this->isAuthenticated()) {
            http_response_code(403);
            exit;
        }

        $path = STORAGE_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . $safeName;
        if (!is_file($path)) {
            http_response_code(404);
            exit;
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'webp' => 'image/webp',
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'svg' => 'image/svg+xml',
            default => 'application/octet-stream',
        };

        header('Content-Type: ' . $mime);
        header('Cache-Control: public, max-age=86400');
        readfile($path);
        exit;
    }
}
