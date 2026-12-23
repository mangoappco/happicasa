<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo para Comercios B2B / Negocios Locales Verificados (Fase 2 - M1)
 */
class B2BModel extends Model
{
    /**
     * Genera un slug URL-amigable único para el comercio
     */
    public static function generateUniqueSlug(string $nombreComercio, int $excludeUserId = 0): string
    {
        $slug = mb_strtolower(trim($nombreComercio), 'UTF-8');
        $slug = strtr($slug, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'ü' => 'u', 'ñ' => 'n', 'à' => 'a', 'è' => 'e', 'ì' => 'i',
            'ò' => 'o', 'ù' => 'u'
        ]);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        if (empty($slug)) {
            $slug = 'comercio';
        }

        $baseSlug = $slug;
        $counter = 1;
        while (true) {
            $existing = Database::fetch(
                "SELECT id FROM usuarios WHERE b2b_slug = :slug AND id != :uid",
                ['slug' => $slug, 'uid' => $excludeUserId]
            );
            if (!$existing) {
                break;
            }
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Envía o actualiza la solicitud de registro como Comercio Local B2B
     */
    public static function submitApplication(int $userId, array $data): bool
    {
        $slug = self::generateUniqueSlug($data['nombre_comercio'], $userId);

        $sql = "UPDATE usuarios SET
                    nombre_comercio = :nombre_comercio,
                    rnc_comercio = :rnc_comercio,
                    b2b_slug = :b2b_slug,
                    b2b_categoria = :b2b_categoria,
                    b2b_horario = :b2b_horario,
                    b2b_whatsapp = :b2b_whatsapp,
                    b2b_estado = 'pendiente_revision',
                    b2b_motivo_rechazo = NULL,
                    actualizado_en = NOW()
                WHERE id = :id";

        return Database::execute($sql, [
            'id'              => $userId,
            'nombre_comercio' => $data['nombre_comercio'],
            'rnc_comercio'    => $data['rnc_comercio'],
            'b2b_slug'        => $slug,
            'b2b_categoria'   => $data['b2b_categoria'],
            'b2b_horario'     => $data['b2b_horario'],
            'b2b_whatsapp'    => $data['b2b_whatsapp']
        ]) >= 0;
    }

    /**
     * Lista solicitudes B2B para revisión administrativa
     */
    public static function getApplicationsList(?string $estado = null): array
    {
        $params = [];
        $sql = "SELECT u.id, u.nombre, u.telefono, u.avatar, u.rol,
                       u.es_comercio_b2b, u.nombre_comercio, u.rnc_comercio,
                       u.b2b_slug, u.b2b_categoria, u.b2b_horario, u.b2b_whatsapp,
                       u.b2b_estado, u.b2b_motivo_rechazo, u.b2b_aprobado_en,
                       u.actualizado_en, p.nombre AS provincia_nombre, m.nombre AS municipio_nombre
                FROM usuarios u
                LEFT JOIN provincias p ON u.provincia_id = p.id
                LEFT JOIN municipios m ON u.municipio_id = m.id";

        if ($estado !== null && $estado !== 'todos') {
            $sql .= " WHERE u.b2b_estado = :estado";
            $params['estado'] = $estado;
        } else {
            $sql .= " WHERE u.b2b_estado IN ('pendiente_revision', 'aprobado', 'rechazado')";
        }

        $sql .= " ORDER BY CASE WHEN u.b2b_estado = 'pendiente_revision' THEN 1 ELSE 2 END, u.actualizado_en DESC";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Aprueba la cuenta de Comercio B2B
     */
    public static function approve(int $userId): bool
    {
        $user = UserModel::findById($userId);
        if (!$user) {
            return false;
        }

        // Mantener rol 'admin' si ya lo es; si no, asignar 'comercio_b2b'
        $newRol = ($user['rol'] === 'admin') ? 'admin' : 'comercio_b2b';

        $sql = "UPDATE usuarios SET
                    es_comercio_b2b = 1,
                    rol = :rol,
                    b2b_estado = 'aprobado',
                    b2b_motivo_rechazo = NULL,
                    b2b_aprobado_en = NOW(),
                    reputacion_puntos = reputacion_puntos + 50,
                    actualizado_en = NOW()
                WHERE id = :id";

        return Database::execute($sql, [
            'id'  => $userId,
            'rol' => $newRol
        ]) > 0;
    }

    /**
     * Rechaza la solicitud B2B con un motivo explicativo
     */
    public static function reject(int $userId, string $motivo): bool
    {
        $sql = "UPDATE usuarios SET
                    es_comercio_b2b = 0,
                    b2b_estado = 'rechazado',
                    b2b_motivo_rechazo = :motivo,
                    actualizado_en = NOW()
                WHERE id = :id";

        return Database::execute($sql, [
            'id'     => $userId,
            'motivo' => $motivo
        ]) >= 0;
    }

    /**
     * Obtiene la vitrina pública de un comercio B2B por su slug
     */
    public static function findStoreBySlug(string $slug): ?array
    {
        $sql = "SELECT u.id, u.nombre, u.avatar, u.bio, u.direccion_referencia,
                       u.kyc_nivel, u.kyc_estado, u.reputacion_puntos, u.calificacion_promedio,
                       u.total_calificaciones, u.total_trueques_completados,
                       u.es_comercio_b2b, u.nombre_comercio, u.rnc_comercio,
                       u.b2b_slug, u.b2b_categoria, u.b2b_horario, u.b2b_whatsapp,
                       u.b2b_aprobado_en,
                       p.nombre AS provincia_nombre, m.nombre AS municipio_nombre
                FROM usuarios u
                LEFT JOIN provincias p ON u.provincia_id = p.id
                LEFT JOIN municipios m ON u.municipio_id = m.id
                WHERE u.b2b_slug = :slug
                  AND u.es_comercio_b2b = 1
                  AND u.estado = 'activo'
                LIMIT 1";

        return Database::fetch($sql, ['slug' => $slug]);
    }

    /**
     * Obtiene publicaciones activas pertenecientes a un comercio B2B
     */
    public static function getStorePublications(int $userId): array
    {
        $sql = "SELECT p.*,
                       pr.nombre AS provincia_nombre,
                       m.nombre AS municipio_nombre,
                       c.nombre AS categoria_nombre
                FROM publicaciones p
                INNER JOIN provincias pr ON p.provincia_id = pr.id
                INNER JOIN municipios m ON p.municipio_id = m.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.usuario_id = :uid AND p.estado = 'activa'
                ORDER BY p.disponible_hoy DESC, p.id DESC";

        return Database::fetchAll($sql, ['uid' => $userId]);
    }

    /**
     * Lista todos los comercios B2B verificados activos (para directorio público)
     */
    public static function getAllActiveStores(?int $provinciaId = null, ?string $q = null): array
    {
        $conditions = ["u.es_comercio_b2b = 1", "u.estado = 'activo'"];
        $params = [];

        if (!empty($provinciaId)) {
            $conditions[] = "u.provincia_id = :prov_id";
            $params['prov_id'] = $provinciaId;
        }

        if (!empty($q)) {
            $term = '%' . trim($q) . '%';
            $conditions[] = "(u.nombre_comercio LIKE :q1 OR u.b2b_categoria LIKE :q2 OR u.bio LIKE :q3)";
            $params['q1'] = $term;
            $params['q2'] = $term;
            $params['q3'] = $term;
        }

        $where = implode(' AND ', $conditions);

        $sql = "SELECT u.id, u.nombre, u.avatar, u.bio,
                       u.es_comercio_b2b, u.nombre_comercio, u.rnc_comercio,
                       u.b2b_slug, u.b2b_categoria, u.b2b_horario,
                       u.reputacion_puntos, u.calificacion_promedio,
                       u.total_trueques_completados,
                       p.nombre AS provincia_nombre, m.nombre AS municipio_nombre,
                       (SELECT COUNT(*) FROM publicaciones pub WHERE pub.usuario_id = u.id AND pub.estado = 'activa') AS total_ofertas
                FROM usuarios u
                LEFT JOIN provincias p ON u.provincia_id = p.id
                LEFT JOIN municipios m ON u.municipio_id = m.id
                WHERE $where
                ORDER BY u.reputacion_puntos DESC, total_ofertas DESC";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Estadísticas de Comercios B2B para el Dashboard Admin
     */
    public static function getAdminStats(): array
    {
        return Database::fetch("SELECT
            COALESCE(SUM(CASE WHEN es_comercio_b2b = 1 THEN 1 ELSE 0 END), 0) AS comercios_activos,
            COALESCE(SUM(CASE WHEN b2b_estado = 'pendiente_revision' THEN 1 ELSE 0 END), 0) AS comercios_pendientes
            FROM usuarios") ?: ['comercios_activos' => 0, 'comercios_pendientes' => 0];
    }
}
