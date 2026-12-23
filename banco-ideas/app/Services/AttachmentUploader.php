<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Carga Segura de Documentos Adjuntos (.pdf) e Imágenes (.webp) para Ideas
 */
class AttachmentUploader
{
    public static function uploadAttachment(array $file): ?array
    {
        if (empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }

        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            return null;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string)$finfo->file($file['tmp_name']);
        $original = basename((string)($file['name'] ?? 'adjunto'));

        if ($mime === 'application/pdf') {
            $targetDir = UPLOADS_PATH . '/adjuntos';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $filename = 'idea_' . bin2hex(random_bytes(8)) . '.pdf';
            $dest = $targetDir . '/' . $filename;
            if (!move_uploaded_file($file['tmp_name'], $dest)) {
                return null;
            }
            return [
                'nombre_original' => $original,
                'archivo_ruta'    => 'adjuntos/' . $filename,
                'tipo_mime'       => 'application/pdf',
            ];
        }

        $allowedImg = ['image/jpeg', 'image/png', 'image/webp'];
        if (in_array($mime, $allowedImg, true)) {
            $rel = ImageUploader::uploadAsWebp($file, 'adjuntos', 1200, 82);
            if ($rel) {
                return [
                    'nombre_original' => $original,
                    'archivo_ruta'    => $rel,
                    'tipo_mime'       => 'image/webp',
                ];
            }
        }

        return null;
    }
}
