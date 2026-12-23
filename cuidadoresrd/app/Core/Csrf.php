<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Protección contra ataques CSRF (Cross-Site Request Forgery)
 */
class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    public static function getToken(): string
    {
        Session::start();
        $token = Session::get(self::SESSION_KEY);
        if (!$token || !is_string($token)) {
            $token = bin2hex(random_bytes(32));
            Session::set(self::SESSION_KEY, $token);
        }
        return $token;
    }

    public static function field(): string
    {
        $token = self::getToken();
        return '<input type="hidden" name="' . self::SESSION_KEY . '" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function validate(?string $token = null): bool
    {
        Session::start();
        $sessionToken = Session::get(self::SESSION_KEY);

        if (!$sessionToken || !is_string($sessionToken)) {
            return false;
        }

        if ($token === null) {
            $token = $_POST[self::SESSION_KEY] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        }

        if (!$token || !is_string($token)) {
            return false;
        }

        return hash_equals($sessionToken, $token);
    }
}
