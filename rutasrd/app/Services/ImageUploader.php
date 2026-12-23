<?php
declare(strict_types=1);

namespace App\Services;

use RuntimeException;

/**
 * Servicio de Validación, Redimensionamiento y Optimización WebP para Imágenes
 * Utiliza la extensión GD nativa de PHP para compatibilidad total con XAMPP y hosting compartido.
 */
class ImageUploader
{
    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    private const MAX_RAW_SIZE_BYTES = 10 * 1024 * 1024; // 10 MB

    public static function uploadAsWebp(
        array $file,
        string $folder = 'ideas',
        int $maxDimension = 1200,
        int $quality = 82
    ): ?string {
        $result = self::uploadAndConvertToWebP($file, $folder, $maxDimension, $quality);
        if (!empty($result['success']) && !empty($result['path'])) {
            return (string)$result['path'];
        }
        return null;
    }

    /**
     * Procesa un archivo subido, lo convierte a WebP y lo guarda optimizado
     *
     * @param array $file Array proveniente de $_FILES['nombre_campo']
     * @param string $folder Subcarpeta destino dentro de storage/uploads (ej. 'articulos', 'cedulas', 'avatars')
     * @param int $maxDimension Dimensión máxima en píxeles (ancho o alto)
     * @param int $quality Calidad de compresión WebP (1 a 100)
     * @return array [success => bool, path => string, filename => string, url => string, error => ?string]
     */
    public static function uploadAndConvertToWebP(
        array $file,
        string $folder = 'articulos',
        int $maxDimension = 1200,
        int $quality = 82
    ): array {
        // 1. Validar errores de subida PHP
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['success' => false, 'error' => 'Parámetros de subida inválidos.'];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errorMsg = match ($file['error']) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'La imagen excede el tamaño máximo permitido por el servidor.',
                UPLOAD_ERR_PARTIAL => 'La imagen se subió parcialmente. Intente nuevamente.',
                UPLOAD_ERR_NO_FILE => 'No se seleccionó ningún archivo.',
                default => 'Error del sistema al procesar el archivo subido.'
            };
            return ['success' => false, 'error' => $errorMsg];
        }

        // 2. Validar tamaño en bytes
        if ($file['size'] > self::MAX_RAW_SIZE_BYTES) {
            return ['success' => false, 'error' => 'La imagen es demasiado pesada. El límite es de 10 MB.'];
        }

        $tmpPath = $file['tmp_name'];

        // 3. Validar tipo MIME real con finfo
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpPath);

        if (!array_key_exists($mime, self::ALLOWED_MIMES)) {
            return [
                'success' => false,
                'error'   => 'Formato no compatible. Solo se permiten imágenes JPEG, PNG o WebP.'
            ];
        }

        // 4. Validar que sea una imagen gráfica real
        $imageInfo = @getimagesize($tmpPath);
        if ($imageInfo === false) {
            return ['success' => false, 'error' => 'El archivo no es una imagen válida o está dañado.'];
        }

        [$origWidth, $origHeight] = $imageInfo;

        // 5. Cargar imagen en GD según su tipo original
        $srcImage = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($tmpPath),
            'image/png'  => @imagecreatefrompng($tmpPath),
            'image/webp' => @imagecreatefromwebp($tmpPath),
            default      => false
        };

        if ($srcImage === false) {
            return ['success' => false, 'error' => 'No se pudo decodificar la imagen enviada.'];
        }

        // 6. Corregir orientación EXIF si es JPEG (frecuente en fotos de teléfonos)
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($tmpPath);
            if (!empty($exif['Orientation'])) {
                $srcImage = match ((int)$exif['Orientation']) {
                    3 => imagerotate($srcImage, 180, 0),
                    6 => imagerotate($srcImage, -90, 0),
                    8 => imagerotate($srcImage, 90, 0),
                    default => $srcImage
                };
                if (in_array((int)$exif['Orientation'], [6, 8], true)) {
                    // Intercambiar ancho y alto
                    $tmp = $origWidth;
                    $origWidth = $origHeight;
                    $origHeight = $tmp;
                }
            }
        }

        // 7. Calcular dimensiones escaladas proporcionales
        $newWidth = $origWidth;
        $newHeight = $origHeight;

        if ($origWidth > $maxDimension || $origHeight > $maxDimension) {
            $ratio = $origWidth / $origHeight;
            if ($ratio > 1) {
                // Horizontal
                $newWidth = $maxDimension;
                $newHeight = (int)round($maxDimension / $ratio);
            } else {
                // Vertical o cuadrada
                $newHeight = $maxDimension;
                $newWidth = (int)round($maxDimension * $ratio);
            }
        }

        // 8. Crear lienzo destino y redimensionar con alta calidad
        $dstImage = imagecreatetruecolor($newWidth, $newHeight);

        // Mantener canal alfa si venía de PNG o WebP
        imagealphablending($dstImage, false);
        imagesavealpha($dstImage, true);
        $transparent = imagecolorallocatealpha($dstImage, 255, 255, 255, 127);
        imagefilledrectangle($dstImage, 0, 0, $newWidth, $newHeight, $transparent);

        imagecopyresampled(
            $dstImage,
            $srcImage,
            0, 0, 0, 0,
            $newWidth,
            $newHeight,
            $origWidth,
            $origHeight
        );

        // 9. Preparar carpeta de destino (Sanitización estricta contra Path Traversal)
        $cleanFolder = preg_replace('/[^a-zA-Z0-9_\-]/', '', $folder);
        if (empty($cleanFolder)) {
            $cleanFolder = 'articulos';
        }
        $targetDir = UPLOADS_PATH . '/' . $cleanFolder;
        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0755, true);
        }

        // 10. Generar nombre único .webp
        $filename = 'img_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.webp';
        $destinationPath = $targetDir . '/' . $filename;

        // Guardar como WebP optimizado
        $saved = imagewebp($dstImage, $destinationPath, $quality);

        // Liberar memoria GD
        imagedestroy($srcImage);
        imagedestroy($dstImage);

        if (!$saved || !file_exists($destinationPath)) {
            return ['success' => false, 'error' => 'Fallo al comprimir y guardar la imagen en disco.'];
        }

        $relativePath = $cleanFolder . '/' . $filename;
        $publicUrl = rtrim(UPLOADS_URL, '/') . '/' . $relativePath;

        return [
            'success'   => true,
            'path'      => $relativePath,
            'filename'  => $filename,
            'url'       => $publicUrl,
            'width'     => $newWidth,
            'height'    => $newHeight,
            'size'      => filesize($destinationPath)
        ];
    }
}
