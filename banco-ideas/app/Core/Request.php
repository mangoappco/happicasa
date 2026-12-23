<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Abstracción de Peticiones HTTP en TruequeRD
 */
class Request
{
    private array $body;
    private array $query;
    private array $files;
    private array $server;

    public function __construct()
    {
        $this->server = $_SERVER;
        $this->query = $_GET;
        $this->files = $_FILES;

        // Soporte para JSON body y POST regular
        $contentType = $this->server['CONTENT_TYPE'] ?? '';
        if (str_contains($contentType, 'application/json')) {
            $raw = file_get_contents('php://input');
            $json = json_decode($raw, true);
            $this->body = is_array($json) ? $json : [];
        } else {
            $this->body = $_POST;
        }
    }

    public function method(): string
    {
        return strtoupper($this->server['REQUEST_METHOD'] ?? 'GET');
    }

    public function isPost(): bool
    {
        return $this->method() === 'POST';
    }

    public function isGet(): bool
    {
        return $this->method() === 'GET';
    }

    public function isAjax(): bool
    {
        return (!empty($this->server['HTTP_X_REQUESTED_WITH']) &&
                strtolower($this->server['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') ||
               str_contains($this->server['HTTP_ACCEPT'] ?? '', 'application/json');
    }

    public function path(): string
    {
        $url = $this->query['url'] ?? '';
        return '/' . trim(filter_var($url, FILTER_SANITIZE_URL), '/');
    }

    public function input(string $key, mixed $default = null): mixed
    {
        if (isset($this->body[$key])) {
            return is_string($this->body[$key]) ? trim($this->body[$key]) : $this->body[$key];
        }
        if (isset($this->query[$key])) {
            return is_string($this->query[$key]) ? trim($this->query[$key]) : $this->query[$key];
        }
        return $default;
    }

    public function all(): array
    {
        return array_merge($this->query, $this->body);
    }

    public function file(string $key): ?array
    {
        return $this->files[$key] ?? null;
    }
}
