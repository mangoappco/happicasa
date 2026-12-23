<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\OtpModel;
use App\Models\UserModel;
use App\Services\WhatsAppService;

/**
 * Controlador de Autenticación OTP vía WhatsApp para RutasRD
 */
class AuthController extends Controller
{
    public function login(): void
    {
        $this->requireGuest();
        $this->render('auth.login', [
            'title' => 'Ingresar con WhatsApp - RutasRD'
        ]);
    }

    public function solicitarOtp(): void
    {
        $this->requireGuest();
        if (!$this->validateCsrf()) {
            return;
        }

        $rawPhone = (string)$this->request->input('telefono', '');
        $phone = WhatsAppService::normalizePhone($rawPhone);

        if (!$phone) {
            Session::setFlash('error', 'Ingresa un número de WhatsApp válido de República Dominicana (809, 829 u 849).');
            $this->redirect('login');
            return;
        }

        if (!OtpModel::canRequestOtp($phone)) {
            Session::setFlash('error', 'Has alcanzado el límite de solicitudes. Espera unos minutos antes de intentar de nuevo.');
            $this->redirect('login');
            return;
        }

        $code = OtpModel::createOtp($phone);
        $wa = new WhatsAppService();
        $wa->sendOtp($phone, $code);

        Session::set('auth_pending_phone', $phone);
        Session::setFlash('success', 'Código de verificación enviado por WhatsApp.');
        $this->redirect('verificar-otp');
    }

    public function verificarOtpView(): void
    {
        $this->requireGuest();
        $phone = Session::get('auth_pending_phone');
        if (empty($phone)) {
            $this->redirect('login');
            return;
        }

        $this->render('auth.verify_otp', [
            'title'      => 'Verificar Código - RutasRD',
            'phone'      => $phone,
            'sandboxOtp' => (WHATSAPP_DRIVER === 'sandbox') ? Session::get('_sandbox_otp') : null
        ]);
    }

    public function procesarOtp(): void
    {
        $this->requireGuest();
        if (!$this->validateCsrf()) {
            return;
        }

        $phone = Session::get('auth_pending_phone');
        $code = trim((string)$this->request->input('codigo_otp', ''));

        if (empty($phone) || empty($code)) {
            Session::setFlash('error', 'Ingresa el código de 6 dígitos recibido.');
            $this->redirect('verificar-otp');
            return;
        }

        $isValid = OtpModel::verifyOtp($phone, $code);
        if (!$isValid) {
            Session::setFlash('error', 'Código inválido o expirado. Verifica e intenta de nuevo.');
            $this->redirect('verificar-otp');
            return;
        }

        $user = UserModel::findByPhone($phone);
        if (!$user) {
            $userId = UserModel::createWithPhone($phone);
            $user = UserModel::findById($userId);
            Session::setFlash('success', '¡Bienvenido a RutasRD! Tu cuenta ha sido creada.');
        } else {
            UserModel::touchLastLogin((int)$user['id']);
            Session::setFlash('success', '¡Bienvenido de nuevo a RutasRD!');
        }

        if ($user['estado'] !== 'activo') {
            Session::setFlash('error', 'Tu cuenta se encuentra suspendida o bloqueada.');
            $this->redirect('login');
            return;
        }

        Session::remove('auth_pending_phone');
        Session::remove('_sandbox_otp');
        Session::regenerate();

        Session::set('user', [
            'id'           => (int)$user['id'],
            'nombre'       => $user['nombre'],
            'telefono'     => $user['telefono'],
            'email'        => $user['email'] ?? null,
            'rol'          => $user['rol'],
            'verificado_kyc' => (int)($user['verificado_kyc'] ?? 0),
            'provincia_id' => $user['provincia_id'] ?? null,
            'municipio_id' => $user['municipio_id'] ?? null,
            'avatar'       => $user['avatar'] ?? null
        ]);

        $this->redirect('viajes');
    }

    public function reenviarOtp(): void
    {
        $this->requireGuest();
        if (!$this->validateCsrf()) {
            return;
        }

        $phone = Session::get('auth_pending_phone');
        if (empty($phone)) {
            $this->redirect('login');
            return;
        }

        if (!OtpModel::canRequestOtp($phone)) {
            Session::setFlash('error', 'Por seguridad, espera unos minutos antes de reenviar.');
            $this->redirect('verificar-otp');
            return;
        }

        $code = OtpModel::createOtp($phone);
        $wa = new WhatsAppService();
        $wa->sendOtp($phone, $code);

        Session::setFlash('success', 'Nuevo código enviado.');
        $this->redirect('verificar-otp');
    }

    public function logout(): void
    {
        Session::destroy();
        Session::start();
        Session::setFlash('info', 'Has cerrado sesión correctamente.');
        $this->redirect('viajes');
    }
}
