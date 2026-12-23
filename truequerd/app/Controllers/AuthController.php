<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\OtpModel;
use App\Models\UserModel;
use App\Services\WhatsAppService;

/**
 * Controlador de Autenticación Resiliente por WhatsApp OTP
 */
class AuthController extends Controller
{
    private WhatsAppService $whatsApp;

    public function __construct()
    {
        parent::__construct();
        $this->whatsApp = new WhatsAppService();
    }

    public function login(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirect('perfil');
        }

        $this->render('auth.login', [
            'title' => 'Acceso Comunitario - TruequeRD'
        ]);
    }

    public function solicitarOtp(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }

        $rawPhone = (string)$this->request->input('telefono', '');
        $phone = WhatsAppService::normalizePhone($rawPhone);

        if (!$phone) {
            Session::setFlash('error', 'El número ingresado no es válido para República Dominicana. Debe incluir 809, 829 u 849.');
            $this->redirect('login');
        }

        // Anti-Flooding: Máximo 4 solicitudes de OTP en 10 minutos por número
        if (!OtpModel::canRequestOtp($phone, 4, 10)) {
            Session::setFlash('error', 'Has alcanzado el límite de solicitudes de código. Por favor espera unos minutos antes de reintentar.');
            $this->redirect('login');
        }

        // Generar código OTP de 6 dígitos
        $otp = OtpModel::createOtp($phone, 10);

        // Enviar vía WhatsApp
        $result = $this->whatsApp->sendOtp($phone, $otp);

        Session::set('auth_pending_phone', $phone);
        Session::setFlash('success', 'Código de seguridad enviado por WhatsApp al ' . $phone);

        $this->redirect('verificar-otp');
    }

    public function verificarOtpView(): void
    {
        $phone = Session::get('auth_pending_phone');
        if (!$phone) {
            $this->redirect('login');
        }

        $sandboxOtp = Session::get('_sandbox_otp');

        $this->render('auth.verify_otp', [
            'title'      => 'Verificar Código WhatsApp - TruequeRD',
            'phone'      => $phone,
            'sandboxOtp' => $sandboxOtp
        ]);
    }

    public function procesarOtp(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }

        $phone = Session::get('auth_pending_phone');
        if (!$phone) {
            $this->redirect('login');
        }

        $code = (string)$this->request->input('codigo', '');

        if (!OtpModel::verifyOtp($phone, $code)) {
            Session::setFlash('error', 'Código incorrecto o expirado. Por favor inténtalo de nuevo.');
            $this->redirect('verificar-otp');
        }

        // OTP Válido: buscar usuario o crearlo
        $user = UserModel::findByPhone($phone);
        $isNew = false;

        if (!$user) {
            $userId = UserModel::createWithPhone($phone, 'Miembro ' . substr($phone, -4));
            $user = UserModel::findById($userId);
            $isNew = true;
        }

        if (!$user || $user['estado'] !== 'activo') {
            Session::setFlash('error', 'Tu cuenta se encuentra suspendida o inactiva.');
            $this->redirect('login');
        }

        UserModel::updateLastLogin((int)$user['id']);

        // Iniciar sesión segura con regeneración de ID
        Session::regenerate();
        Session::set('user', [
            'id'             => (int)$user['id'],
            'nombre'         => $user['nombre'],
            'telefono'       => $user['telefono'],
            'email'          => $user['email'] ?? null,
            'rol'            => $user['rol'],
            'kyc_nivel'      => $user['kyc_nivel'],
            'kyc_estado'     => $user['kyc_estado'],
            'provincia_id'   => $user['provincia_id'] ?? null,
            'municipio_id'   => $user['municipio_id'] ?? null,
            'avatar'         => $user['avatar'] ?? null
        ]);

        Session::remove('auth_pending_phone');
        Session::remove('_sandbox_otp');

        if ($isNew || empty($user['provincia_id'])) {
            Session::setFlash('success', '¡Bienvenido a TruequeRD! Configura tu provincia para ver intercambios cercanos.');
            $this->redirect('perfil/editar');
        }

        Session::setFlash('success', '¡Sesión iniciada correctamente!');
        $this->redirect('perfil');
    }

    public function reenviarOtp(): void
    {
        $phone = Session::get('auth_pending_phone');
        if (!$phone) {
            $this->redirect('login');
        }

        // Anti-Flooding para reenvío
        if (!OtpModel::canRequestOtp($phone, 4, 10)) {
            Session::setFlash('error', 'Límite de reenvíos alcanzado. Por favor espera unos minutos antes de solicitar otro código.');
            $this->redirect('verificar-otp');
        }

        $otp = OtpModel::createOtp($phone, 10);
        $this->whatsApp->sendOtp($phone, $otp);

        Session::setFlash('info', 'Se ha generado un nuevo código OTP.');
        $this->redirect('verificar-otp');
    }

    public function logout(): void
    {
        Session::destroy();
        $this->redirect('login');
    }
}
