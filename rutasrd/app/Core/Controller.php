<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Controlador Base para TruequeRD
 */
abstract class Controller
{
    protected Request $request;

    public function __construct()
    {
        $this->request = new Request();
    }

    protected function render(string $view, array $data = [], ?string $layout = 'layouts/main'): void
    {
        // Inyectar datos comunes si están disponibles
        $data['currentUser'] = $this->user();
        View::render($view, $data, $layout);
    }

    protected function json(mixed $data, int $status = 200): void
    {
        Response::json($data, $status);
    }

    protected function redirect(string $path, int $status = 302): void
    {
        Response::redirect($path, $status);
    }

    protected function validateCsrf(): bool
    {
        if (!Csrf::validate($this->request->input(CSRF_TOKEN_KEY))) {
            if ($this->request->isAjax()) {
                $this->json(['error' => 'Token CSRF inválido o expirado. Recargue la página.'], 403);
            }
            Session::setFlash('error', 'Sesión o token de seguridad expirado. Por favor intente nuevamente.');
            Response::back();
            return false;
        }
        return true;
    }

    protected function user(): ?array
    {
        return Session::get('user');
    }

    protected function userId(): ?int
    {
        $user = $this->user();
        return $user ? (int)$user['id'] : null;
    }

    protected function isAuthenticated(): bool
    {
        return Session::has('user') && !empty($this->userId());
    }

    protected function requireAuth(): void
    {
        if (!$this->isAuthenticated()) {
            Session::setFlash('info', 'Debes iniciar sesión para realizar esta acción.');
            $this->redirect('login');
        }
    }

    protected function requireGuest(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirect('perfil');
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireAuth();
        $user = $this->user();
        if (($user['rol'] ?? '') !== 'admin') {
            Session::setFlash('error', 'Acceso denegado. Se requieren permisos administrativos.');
            $this->redirect('perfil');
        }
    }
}
