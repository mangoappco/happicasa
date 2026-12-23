<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo de Usuario, Identidad y KYC
 */
class UserModel extends Model
{
    public static function findById(int $id): ?array
    {
        $sql = "SELECT u.*, p.nombre AS provincia_nombre, m.nombre AS municipio_nombre
                FROM usuarios u
                LEFT JOIN provincias p ON u.provincia_id = p.id
                LEFT JOIN municipios m ON u.municipio_id = m.id
                WHERE u.id = :id
                LIMIT 1";
        return Database::fetch($sql, ['id' => $id]);
    }

    public static function findByPhone(string $phone): ?array
    {
        $sql = "SELECT u.*, p.nombre AS provincia_nombre, m.nombre AS municipio_nombre
                FROM usuarios u
                LEFT JOIN provincias p ON u.provincia_id = p.id
                LEFT JOIN municipios m ON u.municipio_id = m.id
                WHERE u.telefono = :telefono
                LIMIT 1";
        return Database::fetch($sql, ['telefono' => $phone]);
    }

    public static function createWithPhone(string $phone, string $name = 'Usuario TruequeRD'): int
    {
        Database::beginTransaction();
        try {
            $sql = "INSERT INTO usuarios (telefono, nombre, kyc_nivel, kyc_estado, reputacion_puntos, estado)
                    VALUES (:telefono, :nombre, 'nivel_1_telefono', 'no_iniciado', 100, 'activo')";
            Database::execute($sql, [
                'telefono' => $phone,
                'nombre'   => $name
            ]);
            $userId = (int)Database::lastInsertId();

            // Crear Wallet con bono de bienvenida de 50 Trukes
            self::initWallet($userId);

            Database::commit();
            return $userId;
        } catch (\Exception $e) {
            Database::rollBack();
            throw $e;
        }
    }

    public static function initWallet(int $userId): void
    {
        $existing = Database::fetch("SELECT id FROM wallets WHERE usuario_id = :uid", ['uid' => $userId]);
        if (!$existing) {
            $sqlWallet = "INSERT INTO wallets (usuario_id, saldo_trukes, saldo_bloqueado, total_ingresado_historico)
                          VALUES (:uid, 50.00, 0.00, 50.00)";
            Database::execute($sqlWallet, ['uid' => $userId]);
            $walletId = (int)Database::lastInsertId();

            // Registrar en el ledger
            $hash = hash('sha256', "WELCOME_TRUKES_BONUS_{$userId}_" . microtime(true));
            $sqlLedger = "INSERT INTO ledger_trukes (transaccion_hash, tipo_movimiento, wallet_origen_id, wallet_destino_id, monto, comision_plataforma_5pct, descripcion)
                          VALUES (:hash, 'bono_registro', NULL, :wid, 50.00, 0.00, 'Bono de bienvenida a la comunidad TruequeRD')";
            Database::execute($sqlLedger, [
                'hash' => $hash,
                'wid'  => $walletId
            ]);
        }
    }

    public static function updateProfile(int $id, array $data): bool
    {
        $fields = [];
        $params = ['id' => $id];

        $allowed = [
            'nombre', 'email', 'provincia_id', 'municipio_id', 'direccion_referencia', 'bio', 'avatar',
            'titulo_especialidad', 'credencial_archivo', 'credencial_estado', 'credencial_motivo_rechazo',
            'modalidad_servicio', 'tarifa_tipo', 'tarifa_monto', 'tarifa_moneda'
        ];
        foreach ($allowed as $col) {
            if (array_key_exists($col, $data)) {
                $fields[] = "`$col` = :$col";
                $params[$col] = $data[$col];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $sql = "UPDATE usuarios SET " . implode(', ', $fields) . ", actualizado_en = NOW() WHERE id = :id";
        return Database::execute($sql, $params) >= 0;
    }

    public static function submitKyc(
        int $id,
        string $cedulaNumero,
        string $fotoFrontal,
        string $fotoReverso,
        ?string $tituloEspecialidad = null,
        ?string $credencialArchivo = null
    ): bool {
        $sql = "UPDATE usuarios SET 
                    cedula_numero = :cedula,
                    cedula_foto_frontal = :frontal,
                    cedula_foto_reverso = :reverso,
                    kyc_estado = 'pendiente_revision',
                    kyc_motivo_rechazo = NULL,
                    titulo_especialidad = COALESCE(:titulo, titulo_especialidad),
                    credencial_archivo = COALESCE(:credencial, credencial_archivo),
                    credencial_estado = CASE WHEN :cred_flag IS NOT NULL THEN 'pendiente' ELSE credencial_estado END,
                    credencial_motivo_rechazo = CASE WHEN :cred_flag2 IS NOT NULL THEN NULL ELSE credencial_motivo_rechazo END,
                    actualizado_en = NOW()
                WHERE id = :id";
        return Database::execute($sql, [
            'id'         => $id,
            'cedula'     => $cedulaNumero,
            'frontal'    => $fotoFrontal,
            'reverso'    => $fotoReverso,
            'titulo'     => ($tituloEspecialidad !== null && $tituloEspecialidad !== '') ? $tituloEspecialidad : null,
            'credencial' => $credencialArchivo,
            'cred_flag'  => $credencialArchivo,
            'cred_flag2' => $credencialArchivo,
        ]) > 0;
    }

    public static function getWallet(int $userId): ?array
    {
        return Database::fetch("SELECT * FROM wallets WHERE usuario_id = :uid LIMIT 1", ['uid' => $userId]);
    }

    public static function updateLastLogin(int $userId): void
    {
        Database::execute("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = :id", ['id' => $userId]);
    }
}
