<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo para Códigos OTP de Autenticación vía WhatsApp
 */
class OtpModel extends Model
{
    private const MAX_ATTEMPTS = 5;

    public static function createOtp(string $phone, int $validMinutes = 10): string
    {
        // 1. Invalidar códigos anteriores no utilizados
        Database::execute(
            "UPDATE usuarios_otp SET usado = 1 WHERE telefono = :tel AND usado = 0",
            ['tel' => $phone]
        );

        // 2. Generar código de 6 dígitos seguro
        $code = (string)random_int(100000, 999999);

        // 3. Insertar con fecha de expiración
        $sql = "INSERT INTO usuarios_otp (telefono, codigo_otp, intentos, expira_en, usado)
                VALUES (:tel, :code, 0, DATE_ADD(NOW(), INTERVAL :min MINUTE), 0)";
        Database::execute($sql, [
            'tel'  => $phone,
            'code' => $code,
            'min'  => $validMinutes
        ]);

        return $code;
    }

    public static function verifyOtp(string $phone, string $code): bool
    {
        $sql = "SELECT id, codigo_otp, intentos, expira_en
                FROM usuarios_otp
                WHERE telefono = :tel AND usado = 0 AND expira_en > NOW()
                ORDER BY id DESC
                LIMIT 1";
        $row = Database::fetch($sql, ['tel' => $phone]);

        if (!$row) {
            return false;
        }

        // Si excedió los intentos máximos, bloquear este OTP
        if ((int)$row['intentos'] >= self::MAX_ATTEMPTS) {
            Database::execute("UPDATE usuarios_otp SET usado = 1 WHERE id = :id", ['id' => $row['id']]);
            return false;
        }

        // Comparar código de forma segura contra timing attacks
        if (hash_equals((string)$row['codigo_otp'], trim($code))) {
            Database::execute("UPDATE usuarios_otp SET usado = 1 WHERE id = :id", ['id' => $row['id']]);
            return true;
        }

        // Incrementar intentos fallidos
        Database::execute("UPDATE usuarios_otp SET intentos = intentos + 1 WHERE id = :id", ['id' => $row['id']]);
        return false;
    }

    /**
     * Verifica si el número ha excedido el límite de solicitudes de OTP (Anti-Flooding)
     */
    public static function canRequestOtp(string $phone, int $maxRequests = 4, int $windowMinutes = 10): bool
    {
        $sql = "SELECT COUNT(*) as total FROM usuarios_otp 
                WHERE telefono = :tel AND creado_en > DATE_SUB(NOW(), INTERVAL :min MINUTE)";
        $row = Database::fetch($sql, [
            'tel' => $phone,
            'min' => $windowMinutes
        ]);
        return ((int)($row['total'] ?? 0)) < $maxRequests;
    }

    /**
     * Purga códigos expirados y antiguos de la base de datos (Para ejecuciones cron)
     */
    public static function cleanExpired(int $olderThanHours = 24): int
    {
        return Database::execute(
            "DELETE FROM usuarios_otp WHERE expira_en < DATE_SUB(NOW(), INTERVAL :h1 HOUR) OR (usado = 1 AND creado_en < DATE_SUB(NOW(), INTERVAL :h2 HOUR))",
            ['h1' => $olderThanHours, 'h2' => $olderThanHours]
        );
    }
}
