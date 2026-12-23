<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return View::escape($value);
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset(string $path = ''): string
    {
        return rtrim(ASSETS_URL, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('default_img')) {
    function default_img(string $type = 'bien'): string
    {
        $filename = match ($type) {
            'talento', 'servicio' => 'default_talento.svg',
            'avatar', 'usuario', 'user' => 'default_avatar.svg',
            'banner', 'publicidad' => 'default_banner.svg',
            'general' => 'default_general.svg',
            default => 'default_bien.svg',
        };
        return asset('assets/img/defaults/' . $filename);
    }
}

if (!function_exists('uploads_url')) {
    function uploads_url(?string $path = '', string $fallbackType = 'bien'): string
    {
        if (empty($path) || trim($path) === '') {
            return default_img($fallbackType);
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $path;
        }

        return rtrim(BASE_URL, '/') . '/uploads/' . ltrim($path, '/');
    }
}

if (!function_exists('avatar_url')) {
    function avatar_url(?string $avatar): string
    {
        return uploads_url($avatar, 'avatar');
    }
}

if (!function_exists('publication_img_url')) {
    function publication_img_url(mixed $pub): string
    {
        if (is_array($pub)) {
            $tipo = in_array($pub['tipo'] ?? 'bien', ['talento', 'voluntariado'], true) ? 'talento' : 'bien';
            $img = !empty($pub['imagen_principal']) ? (string)$pub['imagen_principal'] : '';
            return uploads_url($img, $tipo);
        }
        return uploads_url(is_string($pub) ? $pub : '', 'bien');
    }
}

if (!function_exists('banner_img_url')) {
    function banner_img_url(?string $img): string
    {
        return uploads_url($img, 'banner');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Csrf::getToken();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return Csrf::field();
    }
}

if (!function_exists('flash')) {
    function flash(string $type): ?string
    {
        return Session::getFlash($type);
    }
}

if (!function_exists('has_flash')) {
    function has_flash(string $type): bool
    {
        return Session::hasFlash($type);
    }
}

if (!function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return Session::get('user');
    }
}

if (!function_exists('is_authenticated')) {
    function is_authenticated(): bool
    {
        return Session::has('user') && !empty(Session::get('user')['id']);
    }
}

if (!function_exists('carpool_status_label')) {
    function carpool_status_label(string $status): string
    {
        return match ($status) {
            'pending' => 'Pendiente',
            'approved' => 'Aprobado',
            'rejected' => 'Rechazado',
            'open' => 'Abierto',
            'full' => 'Lleno',
            'in_progress' => 'En curso',
            'completed' => 'Completado',
            'cancelled' => 'Cancelado',
            'pending_approval' => 'Pendiente de aprobación',
            'confirmed' => 'Confirmada',
            'boarded' => 'Abordado',
            'cancelled_by_passenger' => 'Cancelada por pasajero',
            'cancelled_by_driver' => 'Cancelada por conductor',
            'no_show' => 'No se presentó',
            'online_card' => 'Tarjeta en línea',
            'cash' => 'Efectivo',
            'payout_pending' => 'Pago pendiente',
            'payout_released' => 'Pago liberado',
            'cash_fee_deducted' => 'Comisión efectivo (-9%)',
            'prepaid_topup' => 'Recarga prepagada',
            'cancellation_comp' => 'Compensación',
            'refund' => 'Reembolso',
            default => ucfirst(str_replace('_', ' ', $status)),
        };
    }
}
