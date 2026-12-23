<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Session;

/**
 * Servicio de Envío de Mensajes y Códigos OTP vía WhatsApp
 * Soporta Modo Sandbox (desarrollo local en XAMPP), Evolution API y WhatsApp Cloud API oficial.
 */
class WhatsAppService
{
    private string $driver;

    public function __construct()
    {
        $this->driver = defined('WHATSAPP_DRIVER') ? WHATSAPP_DRIVER : 'sandbox';
    }

    /**
     * Normaliza y valida números telefónicos de República Dominicana
     * Formatos válidos: +1809XXXXXXX, +1829XXXXXXX, +1849XXXXXXX
     */
    public static function normalizePhone(string $rawPhone): ?string
    {
        // Eliminar espacios, guiones, paréntesis y puntos
        $clean = preg_replace('/[^0-9+]/', '', trim($rawPhone));

        // Si empieza con 1 (ej. 18095550101) pero sin +, agregar el +
        if (preg_match('/^1(809|829|849)\d{7}$/', $clean)) {
            $clean = '+' . $clean;
        }

        // Si se ingresó solo a 10 dígitos (ej. 8095550101)
        if (preg_match('/^(809|829|849)\d{7}$/', $clean)) {
            $clean = '+1' . $clean;
        }

        // Validar regex oficial de RD (+1 809/829/849 seguido de 7 dígitos)
        if (preg_match('/^\+1(809|829|849)\d{7}$/', $clean)) {
            return $clean;
        }

        return null;
    }

    /**
     * Envía el código OTP de 6 dígitos
     */
    public function sendOtp(string $phone, string $code): array
    {
        $normalizedPhone = self::normalizePhone($phone);
        if (!$normalizedPhone) {
            return [
                'success' => false,
                'message' => 'Número de teléfono de RD no válido. Debe comenzar con 809, 829 u 849.'
            ];
        }

        $message = "Tu código de acceso a *Banco de Ideas RD* es: *{$code}*\n\nVálido por 10 minutos. Por tu seguridad, nunca compartas este código con nadie.";

        if ($this->driver === 'sandbox') {
            return $this->sendSandbox($normalizedPhone, $code, $message);
        }

        if ($this->driver === 'evolution_api') {
            return $this->sendEvolutionApi($normalizedPhone, $message);
        }

        if ($this->driver === 'cloud_api') {
            return $this->sendCloudApi($normalizedPhone, $code);
        }

        // Fallback a sandbox
        return $this->sendSandbox($normalizedPhone, $code, $message);
    }

    /**
     * Modo Sandbox: almacena el OTP en sesión y en log local para pruebas fluidas en XAMPP
     */
    private function sendSandbox(string $phone, string $code, string $message): array
    {
        // Guardar en sesión para visualización inmediata en la pantalla de verificación
        Session::set('_sandbox_otp', [
            'phone'     => $phone,
            'code'      => $code,
            'timestamp' => time()
        ]);

        // Registrar en log local
        $logFile = STORAGE_PATH . '/logs/whatsapp_otp.log';
        $logLine = sprintf(
            "[%s] OTP SANDBOX para %s: CÓDIGO=[%s]\n",
            date('Y-m-d H:i:s'),
            $phone,
            $code
        );
        @file_put_contents($logFile, $logLine, FILE_APPEND);

        return [
            'success'   => true,
            'driver'    => 'sandbox',
            'phone'     => $phone,
            'code'      => $code,
            'message'   => "Código OTP generado en Modo Sandbox: $code"
        ];
    }

    /**
     * Integración con Evolution API (VPS o servidor WhatsApp dedicado)
     */
    private function sendEvolutionApi(string $phone, string $message): array
    {
        $apiUrl = rtrim(WHATSAPP_API_URL, '/');
        $instance = WHATSAPP_INSTANCE_ID;
        $token = WHATSAPP_API_TOKEN;

        if (empty($apiUrl) || empty($instance) || empty($token)) {
            return $this->sendSandbox($phone, '000000', $message);
        }

        // Quitar el '+' para la API de Evolution
        $cleanNumber = ltrim($phone, '+');
        $endpoint = "{$apiUrl}/message/sendText/{$instance}";

        $payload = json_encode([
            'number'  => $cleanNumber,
            'options' => ['delay' => 1200, 'presence' => 'composing'],
            'textMessage' => ['text' => $message]
        ]);

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                "apikey: {$token}"
            ],
            CURLOPT_TIMEOUT        => 8
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $success = ($httpCode >= 200 && $httpCode < 300);
        return [
            'success' => $success,
            'driver'  => 'evolution_api',
            'http_code' => $httpCode,
            'response'  => $response
        ];
    }

    /**
     * Integración con WhatsApp Cloud API Oficial (Meta)
     */
    private function sendCloudApi(string $phone, string $code): array
    {
        $apiUrl = rtrim(WHATSAPP_API_URL, '/');
        $token = WHATSAPP_API_TOKEN;
        $cleanNumber = ltrim($phone, '+');

        $payload = json_encode([
            'messaging_product' => 'whatsapp',
            'to'                => $cleanNumber,
            'type'              => 'template',
            'template'          => [
                'name'     => 'auth_otp_code',
                'language' => ['code' => 'es'],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => [
                            ['type' => 'text', 'text' => $code]
                        ]
                    ],
                    [
                        'type' => 'button',
                        'sub_type' => 'url',
                        'index' => '0',
                        'parameters' => [
                            ['type' => 'text', 'text' => $code]
                        ]
                    ]
                ]
            ]
        ]);

        $ch = curl_init($apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                "Authorization: Bearer {$token}"
            ],
            CURLOPT_TIMEOUT        => 8
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'success' => ($httpCode >= 200 && $httpCode < 300),
            'driver'  => 'cloud_api',
            'response' => $response
        ];
    }
}
