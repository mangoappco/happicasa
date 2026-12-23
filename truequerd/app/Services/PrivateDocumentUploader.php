<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Sube documentos privados de identidad o credenciales (imagen o PDF)
 * fuera de la carpeta pública (storage/private/{folder}/).
 */
final class PrivateDocumentUploader
{
    private const MAX_BYTES = 6 * 1024 * 1024; // 6 MB

    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf',
    ];

    /**
     * @return array{success: bool, path?: string, error?: string}
     */
    public static function upload(array $file, string $folder): array
    {
        if (empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'No se recibió ningún archivo válido.'];
        }

        if ((int) ($file['size'] ?? 0) > self::MAX_BYTES) {
            return ['success' => false, 'error' => 'El archivo excede el límite máximo de 6 MB.'];
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file((string) $file['tmp_name']);
        if (!isset(self::ALLOWED_MIMES[$mime])) {
            return ['success' => false, 'error' => 'Formato no permitido. Usa JPG, PNG, WebP o PDF.'];
        }

        $safeFolder = preg_replace('/[^a-z0-9_-]/i', '', $folder);
        $targetDir = STORAGE_PATH . DIRECTORY_SEPARATOR . 'private' . DIRECTORY_SEPARATOR . $safeFolder;
        if (!is_dir($targetDir) && !@mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            return ['success' => false, 'error' => 'No se pudo preparar el almacenamiento privado.'];
        }

        $ext = self::ALLOWED_MIMES[$mime];
        $filename = bin2hex(random_bytes(16)) . '.' . $ext;
        $destPath = $targetDir . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file((string) $file['tmp_name'], $destPath)) {
            return ['success' => false, 'error' => 'No se pudo guardar el archivo en almacenamiento privado.'];
        }

        return ['success' => true, 'path' => $safeFolder . '/' . $filename];
    }
}
