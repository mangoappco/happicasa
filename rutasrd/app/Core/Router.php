<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Enrutador RESTful Ligero con Soporte de Parámetros Dinámicos
 */
class Router
{
    private array $routes = [];

    public function get(string $path, array|callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, array|callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    public function patch(string $path, array|callable $handler): void
    {
        $this->addRoute('PATCH', $path, $handler);
    }

    public function addRoute(string $method, string $path, array|callable $handler): void
    {
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', trim($path, '/'));
        $regex = '#^' . ($pattern === '' ? '' : $pattern) . '$#';

        $this->routes[] = [
            'method'  => strtoupper($method),
            'path'    => trim($path, '/'),
            'regex'   => $regex,
            'handler' => $handler
        ];
    }

    public function dispatch(string $url): void
    {
        $requestMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $cleanUrl = trim(filter_var($url, FILTER_SANITIZE_URL), '/');

        foreach ($this->routes as $route) {
            if ($route['method'] !== $requestMethod) {
                continue;
            }

            if (preg_match($route['regex'], $cleanUrl, $matches)) {
                // Filtrar solo los parámetros nombrados
                $params = array_filter($matches, function ($key) {
                    return !is_numeric($key);
                }, ARRAY_FILTER_USE_KEY);

                $handler = $route['handler'];

                if (is_callable($handler)) {
                    call_user_func_array($handler, array_values($params));
                    return;
                }

                if (is_array($handler) && count($handler) === 2) {
                    [$class, $method] = $handler;
                    if (class_exists($class)) {
                        $controller = new $class();
                        if (method_exists($controller, $method)) {
                            call_user_func_array([$controller, $method], array_values($params));
                            return;
                        }
                    }
                }
            }
        }

        // Si ninguna ruta coincide, responder 404
        $this->handleNotFound();
    }

    private function handleNotFound(): void
    {
        http_response_code(404);
        if ((!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') ||
            str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Recurso no encontrado (404)'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if (file_exists(APP_PATH . '/Views/errors/404.php')) {
            View::render('errors.404', ['title' => 'Página no encontrada - 404']);
        } else {
            echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>404 - RutasRD</title></head>';
            echo '<body style="font-family:sans-serif;text-align:center;padding:50px;background:#F3F4F6;color:#202124;">';
            echo '<h1>404 - Página no encontrada</h1>';
            echo '<p>La sección que buscas no existe o ha sido movida.</p>';
            echo '<a href="' . BASE_URL . '" style="color:#C62828;text-decoration:none;font-weight:bold;">Volver al inicio</a>';
            echo '</body></html>';
        }
        exit;
    }
}
