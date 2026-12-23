<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo para Métricas Administrativas, Aprobación KYC y Moderación
 */
class AdminModel extends Model
{
    /**
     * Resumen de métricas operativas del ecosistema TruequeRD
     */
    public static function getDashboardStats(): array
    {
        $stats = [];

        // 1. Usuarios
        $users = Database::fetch("SELECT 
            COUNT(*) AS total_usuarios,
            COALESCE(SUM(CASE WHEN kyc_nivel = 'nivel_2_identidad' AND kyc_estado = 'aprobado' THEN 1 ELSE 0 END), 0) AS kyc_verificados,
            COALESCE(SUM(CASE WHEN kyc_estado = 'pendiente_revision' THEN 1 ELSE 0 END), 0) AS kyc_pendientes,
            COALESCE(SUM(CASE WHEN estado = 'activo' THEN 1 ELSE 0 END), 0) AS usuarios_activos
            FROM usuarios") ?: [];
        $stats = array_merge($stats, $users);

        // 2. Publicaciones
        $pubs = Database::fetch("SELECT 
            COUNT(*) AS total_publicaciones,
            COALESCE(SUM(CASE WHEN estado = 'activa' THEN 1 ELSE 0 END), 0) AS publicaciones_activas,
            COALESCE(SUM(CASE WHEN disponible_hoy = 1 OR destacada_hasta >= NOW() THEN 1 ELSE 0 END), 0) AS publicaciones_destacadas,
            COALESCE(SUM(CASE WHEN tipo = 'bien' THEN 1 ELSE 0 END), 0) AS total_bienes,
            COALESCE(SUM(CASE WHEN tipo = 'talento' THEN 1 ELSE 0 END), 0) AS total_talentos
            FROM publicaciones") ?: [];
        $stats = array_merge($stats, $pubs);

        // 3. Propuestas y Trueques
        $barters = Database::fetch("SELECT 
            COUNT(*) AS total_propuestas,
            COALESCE(SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END), 0) AS trueques_completados,
            COALESCE(SUM(CASE WHEN estado IN ('propuesta', 'en_negociacion', 'aceptada') THEN 1 ELSE 0 END), 0) AS trueques_en_curso
            FROM propuestas_trueque") ?: [];
        $stats = array_merge($stats, $barters);

        // 4. M2 Impulsores / Destacados Pendientes
        $boosts = Database::fetch("SELECT 
            COUNT(*) AS total_solicitudes_boost,
            COALESCE(SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END), 0) AS boosts_pendientes
            FROM solicitudes_destacados") ?: [];
        $stats = array_merge($stats, $boosts);

        // 5. M3 Banners Publicitarios Activos
        $banners = Database::fetch("SELECT 
            COUNT(*) AS total_banners,
            COALESCE(SUM(CASE WHEN activo = 1 AND fecha_inicio <= CURDATE() AND fecha_fin >= CURDATE() THEN 1 ELSE 0 END), 0) AS banners_activos
            FROM banners_publicidad") ?: [];
        $stats = array_merge($stats, $banners);

        // 6. Wallets y Trukes en circulación
        $wallets = Database::fetch("SELECT 
            COALESCE(SUM(saldo_trukes), 0) AS total_trukes_circulacion
            FROM wallets") ?: ['total_trukes_circulacion' => 0];
        $stats = array_merge($stats, $wallets);

        return $stats;
    }

    /**
     * Obtener listado de solicitudes KYC para revisión
     */
    public static function getKycList(?string $estado = null, int $limit = 50): array
    {
        $params = [];
        $sql = "SELECT u.id, u.nombre, u.telefono, u.email, u.cedula_numero,
                       u.cedula_foto_frontal, u.cedula_foto_reverso,
                       u.kyc_nivel, u.kyc_estado, u.kyc_motivo_rechazo, u.kyc_aprobado_en,
                       u.titulo_especialidad, u.credencial_archivo, u.credencial_estado, u.credencial_motivo_rechazo,
                       u.modalidad_servicio, u.tarifa_tipo, u.tarifa_monto, u.tarifa_moneda,
                       u.reputacion_puntos, u.creado_en, u.actualizado_en,
                       p.nombre AS provincia_nombre, m.nombre AS municipio_nombre
                FROM usuarios u
                LEFT JOIN provincias p ON u.provincia_id = p.id
                LEFT JOIN municipios m ON u.municipio_id = m.id";

        if ($estado !== null && $estado !== 'todos') {
            $sql .= " WHERE (u.kyc_estado = :estado OR u.credencial_estado = :estado2)";
            $params['estado'] = $estado;
            $params['estado2'] = $estado === 'pendiente_revision' ? 'pendiente' : $estado;
        } else {
            $sql .= " WHERE (u.kyc_estado IN ('pendiente_revision', 'aprobado', 'rechazado')
                          OR u.credencial_estado IN ('pendiente', 'aprobado', 'rechazado'))";
        }

        $sql .= " ORDER BY CASE WHEN u.kyc_estado = 'pendiente_revision' OR u.credencial_estado = 'pendiente' THEN 1 ELSE 2 END, u.actualizado_en DESC LIMIT $limit";

        return Database::fetchAll($sql, $params);
    }

    public static function approveCredential(int $userId): bool
    {
        return Database::execute(
            "UPDATE usuarios
             SET credencial_estado = 'aprobado',
                 credencial_motivo_rechazo = NULL,
                 actualizado_en = NOW()
             WHERE id = :id",
            ['id' => $userId]
        ) > 0;
    }

    public static function rejectCredential(int $userId, string $motivo): bool
    {
        return Database::execute(
            "UPDATE usuarios
             SET credencial_estado = 'rechazado',
                 credencial_motivo_rechazo = :motivo,
                 actualizado_en = NOW()
             WHERE id = :id",
            ['id' => $userId, 'motivo' => $motivo]
        ) > 0;
    }

    /**
     * Aprobar verificación de identidad KYC
     */
    public static function approveKyc(int $userId, int $adminId): bool
    {
        $sql = "UPDATE usuarios SET 
                    kyc_nivel = 'nivel_2_identidad',
                    kyc_estado = 'aprobado',
                    kyc_motivo_rechazo = NULL,
                    kyc_aprobado_en = NOW(),
                    reputacion_puntos = reputacion_puntos + 50,
                    actualizado_en = NOW()
                WHERE id = :id";
        return Database::execute($sql, ['id' => $userId]) > 0;
    }

    /**
     * Rechazar verificación de identidad KYC
     */
    public static function rejectKyc(int $userId, string $motivo, int $adminId): bool
    {
        $sql = "UPDATE usuarios SET 
                    kyc_estado = 'rechazado',
                    kyc_motivo_rechazo = :motivo,
                    actualizado_en = NOW()
                WHERE id = :id";
        return Database::execute($sql, [
            'id'     => $userId,
            'motivo' => $motivo
        ]) > 0;
    }

    /**
     * Listado de usuarios para moderación
     */
    public static function getUsers(string $search = '', string $estado = '', int $limit = 50, int $offset = 0): array
    {
        $where = ["1=1"];
        $params = [];

        if (!empty($search)) {
            $term = '%' . trim($search) . '%';
            $where[] = "(u.nombre LIKE :q1 OR u.telefono LIKE :q2 OR u.email LIKE :q3 OR u.cedula_numero LIKE :q4)";
            $params['q1'] = $term;
            $params['q2'] = $term;
            $params['q3'] = $term;
            $params['q4'] = $term;
        }

        if (!empty($estado)) {
            $where[] = "u.estado = :estado";
            $params['estado'] = $estado;
        }

        $sql = "SELECT u.id, u.nombre, u.telefono, u.email, u.rol, u.estado,
                       u.kyc_nivel, u.kyc_estado, u.reputacion_puntos, u.calificacion_promedio,
                       u.total_trueques_completados, u.creado_en, u.ultimo_acceso,
                       p.nombre AS provincia_nombre
                FROM usuarios u
                LEFT JOIN provincias p ON u.provincia_id = p.id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY u.id DESC
                LIMIT $limit OFFSET $offset";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Actualizar estado o rol de usuario (suspensión / bloqueo / reactivación)
     */
    public static function updateUserStatus(int $userId, string $estado, ?string $rol = null): bool
    {
        $params = ['id' => $userId, 'estado' => $estado];
        $sql = "UPDATE usuarios SET estado = :estado";
        if ($rol !== null) {
            $sql .= ", rol = :rol";
            $params['rol'] = $rol;
        }
        $sql .= " WHERE id = :id";
        return Database::execute($sql, $params) >= 0;
    }

    /**
     * Listado de publicaciones para moderación
     */
    public static function getPublications(string $search = '', string $estado = '', int $limit = 50, int $offset = 0): array
    {
        $where = ["1=1"];
        $params = [];

        if (!empty($search)) {
            $term = '%' . trim($search) . '%';
            $where[] = "(p.titulo LIKE :q1 OR p.descripcion LIKE :q2 OR u.nombre LIKE :q3)";
            $params['q1'] = $term;
            $params['q2'] = $term;
            $params['q3'] = $term;
        }

        if (!empty($estado)) {
            $where[] = "p.estado = :estado";
            $params['estado'] = $estado;
        }

        $sql = "SELECT p.id, p.titulo, p.slug, p.tipo, p.estado, p.disponible_hoy, p.destacada_hasta,
                       p.imagen_principal, p.valor_estimado_rd, p.creado_en,
                       u.id AS autor_id, u.nombre AS autor_nombre, u.telefono AS autor_telefono,
                       c.nombre AS categoria_nombre, pr.nombre AS provincia_nombre
                FROM publicaciones p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                INNER JOIN provincias pr ON p.provincia_id = pr.id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY p.id DESC
                LIMIT $limit OFFSET $offset";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Actualizar estado de publicación
     */
    public static function updatePublicationStatus(int $pubId, string $estado): bool
    {
        $sql = "UPDATE publicaciones SET estado = :estado, actualizado_en = NOW() WHERE id = :id";
        return Database::execute($sql, ['id' => $pubId, 'estado' => $estado]) >= 0;
    }
}
