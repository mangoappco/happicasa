<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * Controlador de Medios y Archivos Estáticos Almacenados en /storage/uploads
 * Garantiza la entrega fluida de WebP con cabeceras de caché en XAMPP y cualquier hosting.
 */
class MediaController extends Controller
{
    private const ALLOWED_FOLDERS = [
        'articulos',
        'avatars',
        'talentos',
        'banners',
        'comprobantes',
        'cedulas',
        'credenciales'
    ];

    public function serve(string $folder, string $file): void
    {
        // 1. Sanitizar nombres para prevenir Directory Traversal (LFI)
        $folder = strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', $folder));
        $file = basename($file);

        if (!in_array($folder, self::ALLOWED_FOLDERS, true)) {
            http_response_code(403);
            exit('Acceso no permitido');
        }

        // Documentos privados (cédulas, credenciales y comprobantes): solo dueño/involucrado o admin
        if (in_array($folder, ['cedulas', 'credenciales', 'comprobantes'], true)) {
            $this->requireAuth();
            $user = $this->user();
            if (($user['rol'] ?? '') !== 'admin') {
                $dbUser = \App\Models\UserModel::findById((int)$user['id']);
                $allowedFiles = [
                    basename($dbUser['cedula_foto_frontal'] ?? ''),
                    basename($dbUser['cedula_foto_reverso'] ?? ''),
                    basename($dbUser['credencial_archivo'] ?? ''),
                ];
                if ($folder === 'comprobantes') {
                    $allowedFiles = array_merge($allowedFiles, \App\Models\BarterModel::getAllowedReceiptsForUser((int)$user['id']));
                }
                if (!in_array($file, $allowedFiles, true)) {
                    http_response_code(403);
                    exit('No autorizado para ver este documento');
                }
            }
        }

        $privatePath = STORAGE_PATH . '/private/' . $folder . '/' . $file;
        $uploadsPath = STORAGE_PATH . '/uploads/' . $folder . '/' . $file;
        $fullPath = is_file($privatePath) ? $privatePath : $uploadsPath;

        if (!file_exists($fullPath) || !is_file($fullPath)) {
            $defaultFallback = match ($folder) {
                'articulos' => ROOT_PATH . '/public/assets/img/defaults/default_bien.svg',
                'talentos' => ROOT_PATH . '/public/assets/img/defaults/default_talento.svg',
                'avatars' => ROOT_PATH . '/public/assets/img/defaults/default_avatar.svg',
                'banners' => ROOT_PATH . '/public/assets/img/defaults/default_banner.svg',
                default => ROOT_PATH . '/public/assets/img/defaults/default_general.svg',
            };

            if (file_exists($defaultFallback)) {
                header('Content-Type: image/svg+xml; charset=utf-8');
                header('Cache-Control: public, max-age=86400');
                readfile($defaultFallback);
                exit;
            }

            http_response_code(404);
            header('Content-Type: text/plain; charset=utf-8');
            exit('Imagen no encontrada');
        }

        // Detectar tipo MIME
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $contentType = match ($ext) {
            'webp' => 'image/webp',
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream'
        };

        // Cabeceras HTTP de caché
        $lastModified = filemtime($fullPath);
        $etag = md5_file($fullPath);

        header('Content-Type: ' . $contentType);
        header('Content-Length: ' . filesize($fullPath));
        $isPrivateDoc = ($folder === 'cedulas' || $folder === 'credenciales');
        header('Cache-Control: ' . ($isPrivateDoc ? 'private, no-store' : 'public, max-age=604800, immutable'));
        header('ETag: "' . $etag . '"');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $lastModified) . ' GMT');

        if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH'], '"') === $etag) {
            http_response_code(304);
            exit;
        }

        readfile($fullPath);
        exit;
    }
}
