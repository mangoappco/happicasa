<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\IdeaModel;

/**
 * Controlador de Medios y Adjuntos en /storage/uploads
 */
class MediaController extends Controller
{
    private const ALLOWED_FOLDERS = [
        'avatars',
        'ideas',
        'adjuntos',
    ];

    public function serve(string $folder, string $file): void
    {
        $folder = strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', $folder));
        $file = basename($file);

        if (!in_array($folder, self::ALLOWED_FOLDERS, true)) {
            http_response_code(403);
            exit('Acceso no permitido');
        }

        if ($folder === 'adjuntos') {
            $attachment = IdeaModel::findAttachmentByFilename($file);
            if ($attachment && (int)$attachment['es_privado'] === 1) {
                $user = $this->user();
                $viewerId = (int)($user['id'] ?? 0);
                $isAdmin = ($user['rol'] ?? '') === 'admin';
                if (!IdeaModel::canViewPrivateParts((int)$attachment['idea_id'], $viewerId, $isAdmin)) {
                    http_response_code(403);
                    exit('Adjunto reservado para colaboradores aprobados');
                }
            }
        }

        $fullPath = UPLOADS_PATH . '/' . $folder . '/' . $file;
        if (!is_file($fullPath)) {
            http_response_code(404);
            exit('Archivo no encontrado');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string)$finfo->file($fullPath);
        if (!in_array($mime, ['image/webp', 'image/jpeg', 'image/png', 'image/svg+xml', 'application/pdf'], true)) {
            $mime = 'application/octet-stream';
        }

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . (string)filesize($fullPath));
        header('Cache-Control: private, max-age=3600');
        readfile($fullPath);
        exit;
    }
}
