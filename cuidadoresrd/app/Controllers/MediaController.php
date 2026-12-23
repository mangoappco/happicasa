<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * Controlador de Medios Almacenados en /storage/uploads
 */
class MediaController extends Controller
{
    private const ALLOWED_FOLDERS = [
        'avatars',
        'cedulas',
        'licencias',
        'certificados',
        'comprobantes',
        'servicios',
        'mascotas',
        'reportes',
        'paquetes'
    ];

    public function serve(string $folder, string $file): void
    {
        $folder = strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', $folder));
        $file = basename($file);

        if (!in_array($folder, self::ALLOWED_FOLDERS, true)) {
            http_response_code(403);
            exit('Acceso no permitido');
        }

        // Documentos privados (Cédula, Licencia, Certificados y Comprobantes): solo dueño, involucrado o admin
        if (in_array($folder, ['cedulas', 'licencias', 'certificados', 'comprobantes'], true)) {
            $this->requireAuth();
            $user = $this->user();
            if (($user['rol'] ?? '') !== 'admin') {
                $prov = \App\Models\ProviderModel::findByUserId((int)$user['id']);
                $allowed = [
                    basename($prov['cedula_foto_frontal'] ?? ''),
                    basename($prov['cedula_foto_reverso'] ?? ''),
                    basename($prov['licencia_clinica_foto'] ?? ''),
                    basename($prov['certificados_archivo'] ?? ''),
                ];
                if ($folder === 'comprobantes') {
                    $allowed = array_merge($allowed, \App\Models\RequestModel::getAllowedReceiptsForUser((int)$user['id']));
                }
                if (!in_array($file, $allowed, true)) {
                    http_response_code(403);
                    exit('No autorizado');
                }
            }
        }

        $privatePath = STORAGE_PATH . '/private/' . $folder . '/' . $file;
        $uploadsPath = STORAGE_PATH . '/uploads/' . $folder . '/' . $file;
        $fullPath = is_file($privatePath) ? $privatePath : $uploadsPath;

        if (!file_exists($fullPath) || !is_file($fullPath)) {
            $defaultFallback = match ($folder) {
                'avatars' => ROOT_PATH . '/public/assets/img/defaults/default_avatar.svg',
                default   => ROOT_PATH . '/public/assets/img/defaults/default_general.svg',
            };

            if (file_exists($defaultFallback)) {
                header('Content-Type: image/svg+xml; charset=utf-8');
                header('Cache-Control: public, max-age=86400');
                readfile($defaultFallback);
                exit;
            }

            http_response_code(404);
            exit('Imagen no encontrada');
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $contentType = match ($ext) {
            'webp'         => 'image/webp',
            'jpg', 'jpeg'  => 'image/jpeg',
            'png'          => 'image/png',
            'gif'          => 'image/gif',
            'pdf'          => 'application/pdf',
            default        => 'application/octet-stream'
        };

        header('Content-Type: ' . $contentType);
        header('Content-Length: ' . filesize($fullPath));
        header('Cache-Control: public, max-age=604800, immutable');
        readfile($fullPath);
        exit;
    }
}
