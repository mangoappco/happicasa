<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Motor de Vistas Ligero y Seguro para TruequeRD
 */
class View
{
    /**
     * Renderiza una vista dentro de un layout principal
     */
    public static function render(string $view, array $data = [], ?string $layout = 'layouts/main'): void
    {
        $viewFile = APP_PATH . '/Views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            throw new RuntimeException("No se encontró el archivo de vista: $viewFile");
        }

        // Extraer variables en el scope local
        extract($data, EXTR_SKIP);

        // Capturar contenido de la vista
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Si se especificó un layout, envolver el contenido en él
        if ($layout !== null) {
            $layoutFile = APP_PATH . '/Views/' . str_replace('.', '/', $layout) . '.php';
            if (!file_exists($layoutFile)) {
                throw new RuntimeException("No se encontró el archivo de layout: $layoutFile");
            }
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    /**
     * Helper para sanitizar salidas y prevenir XSS
     */
    public static function escape(mixed $value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}
