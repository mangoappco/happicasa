<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo de Proveedores de Cuidado Humano (Posicionamiento híbrido por paquetes)
 */
class ProviderModel extends Model
{
    public static function search(array $filters = [], int $limit = 24): array
    {
        $where = ["p.verificacion_estado = 'aprobado'", "u.estado = 'activo'", "p.categoria_nivel5 = 'ninguna'"];
        $params = [];

        if (!empty($filters['package_id'])) {
            $where[] = "EXISTS (SELECT 1 FROM proveedores_paquetes pp2 WHERE pp2.proveedor_id = p.id AND pp2.package_id = :pkg_id)";
            $params['pkg_id'] = (int)$filters['package_id'];
        }

        if (!empty($filters['provincia_id'])) {
            $where[] = "u.provincia_id = :prov_id";
            $params['prov_id'] = (int)$filters['provincia_id'];
        }

        if (!empty($filters['municipio_id'])) {
            $where[] = "u.municipio_id = :muni_id";
            $params['muni_id'] = (int)$filters['municipio_id'];
        }

        if (!empty($filters['disponible_hoy'])) {
            $where[] = "p.disponible_hoy = 1";
        }

        if (!empty($filters['q'])) {
            $where[] = "(u.nombre LIKE :q1 OR p.titulo_profesional LIKE :q2 OR p.especialidad_clinica LIKE :q3 OR u.direccion_referencia LIKE :q4)";
            $qVal = '%' . trim((string)$filters['q']) . '%';
            $params['q1'] = $qVal;
            $params['q2'] = $qVal;
            $params['q3'] = $qVal;
            $params['q4'] = $qVal;
        }

        $sql = "SELECT p.*,
                       u.nombre AS usuario_nombre, u.avatar AS usuario_avatar,
                       u.telefono AS usuario_telefono, u.direccion_referencia,
                       pr.nombre AS provincia_nombre, mu.nombre AS municipio_nombre,
                       GROUP_CONCAT(DISTINCT sp.nombre ORDER BY sp.nivel ASC SEPARATOR ' · ') AS paquetes_nombres,
                       MIN(CASE WHEN pp.usa_tarifa_sugerida = 1 THEN sp.tarifa_base_rd ELSE COALESCE(pp.tarifa_personalizada_rd, sp.tarifa_base_rd) END) AS tarifa_minima_rd
                FROM proveedores_perfil p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                INNER JOIN provincias pr ON u.provincia_id = pr.id
                INNER JOIN municipios mu ON u.municipio_id = mu.id
                LEFT JOIN proveedores_paquetes pp ON p.id = pp.proveedor_id
                LEFT JOIN service_packages sp ON pp.package_id = sp.id AND sp.visible_on_main = 1
                WHERE " . implode(' AND ', $where) . "
                GROUP BY p.id
                ORDER BY p.disponible_hoy DESC, p.calificacion_promedio DESC
                LIMIT :lim";
        $params['lim'] = $limit;

        return Database::fetchAll($sql, $params);
    }

    public static function findBySlug(string $slug): ?array
    {
        $sql = "SELECT p.*,
                       u.nombre AS usuario_nombre, u.avatar AS usuario_avatar,
                       u.telefono AS usuario_telefono, u.direccion_referencia,
                       pr.nombre AS provincia_nombre, mu.nombre AS municipio_nombre
                FROM proveedores_perfil p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                INNER JOIN provincias pr ON u.provincia_id = pr.id
                INNER JOIN municipios mu ON u.municipio_id = mu.id
                WHERE p.slug = :slug
                LIMIT 1";
        $row = Database::fetch($sql, ['slug' => $slug]);
        if (!$row) {
            return null;
        }

        $row['paquetes'] = Database::fetchAll(
            "SELECT pp.*, sp.nivel, sp.nombre, sp.slug AS package_slug, sp.tarifa_base_rd, sp.modalidad_tarifa AS modalidad_sugerida, sp.icono
             FROM proveedores_paquetes pp
             INNER JOIN service_packages sp ON pp.package_id = sp.id
             WHERE pp.proveedor_id = :pid
             ORDER BY sp.nivel ASC",
            ['pid' => (int)$row['id']]
        );

        return $row;
    }

    public static function findByUserId(int $userId): ?array
    {
        $row = Database::fetch("SELECT * FROM proveedores_perfil WHERE usuario_id = :uid LIMIT 1", ['uid' => $userId]);
        if (!$row) {
            return null;
        }
        $links = Database::fetchAll("SELECT * FROM proveedores_paquetes WHERE proveedor_id = :pid", ['pid' => (int)$row['id']]);
        $row['paquetes_map'] = [];
        foreach ($links as $l) {
            $row['paquetes_map'][(int)$l['package_id']] = $l;
        }
        $row['package_ids'] = array_keys($row['paquetes_map']);
        return $row;
    }

    public static function upsertApplication(int $userId, array $data, array $selectedPackages): int
    {
        $existing = self::findByUserId($userId);

        if ($existing) {
            $provId = (int)$existing['id'];
            Database::execute(
                "UPDATE proveedores_perfil SET
                    titulo_profesional = :titulo,
                    especialidad_clinica = :esp,
                    biografia = :bio,
                    anos_experiencia = :exp,
                    disponible_hoy = :disp,
                    disponible_24_7 = :d247,
                    categoria_nivel5 = :cat5,
                    foto_portada = COALESCE(:fp, foto_portada),
                    cedula_numero = :ced,
                    cedula_foto_frontal = COALESCE(:cf, cedula_foto_frontal),
                    cedula_foto_reverso = COALESCE(:cr, cedula_foto_reverso),
                    licencia_clinica_numero = :lic_num,
                    licencia_clinica_foto = COALESCE(:lf, licencia_clinica_foto),
                    certificados_archivo = COALESCE(:cert, certificados_archivo),
                    certificados_estado = CASE WHEN :cert_flag IS NOT NULL THEN 'pendiente' ELSE certificados_estado END,
                    certificados_motivo_rechazo = CASE WHEN :cert_flag2 IS NOT NULL THEN NULL ELSE certificados_motivo_rechazo END,
                    acepta_clausula_antipagos = :clausula,
                    verificacion_estado = 'pendiente_revision',
                    verificacion_motivo_rechazo = NULL
                 WHERE id = :id",
                [
                    'titulo'     => $data['titulo_profesional'],
                    'esp'        => $data['especialidad_clinica'],
                    'bio'        => $data['biografia'],
                    'exp'        => (int)$data['anos_experiencia'],
                    'disp'       => !empty($data['disponible_hoy']) ? 1 : 0,
                    'd247'       => !empty($data['disponible_24_7']) ? 1 : 0,
                    'cat5'       => $data['categoria_nivel5'] ?? 'ninguna',
                    'fp'         => $data['foto_portada'] ?? null,
                    'ced'        => $data['cedula_numero'],
                    'cf'         => $data['cedula_foto_frontal'] ?? null,
                    'cr'         => $data['cedula_foto_reverso'] ?? null,
                    'lic_num'    => $data['licencia_clinica_numero'] ?? null,
                    'lf'         => $data['licencia_clinica_foto'] ?? null,
                    'cert'       => $data['certificados_archivo'] ?? null,
                    'cert_flag'  => $data['certificados_archivo'] ?? null,
                    'cert_flag2' => $data['certificados_archivo'] ?? null,
                    'clausula'   => !empty($data['acepta_clausula_antipagos']) ? 1 : 0,
                    'id'         => $provId,
                ]
            );
        } else {
            $baseSlug = self::slugify((string)$data['titulo_profesional']);
            $slug = $baseSlug;
            $i = 1;
            while (Database::fetch("SELECT id FROM proveedores_perfil WHERE slug = :s", ['s' => $slug])) {
                $slug = $baseSlug . '-' . (++$i);
            }

            Database::execute(
                "INSERT INTO proveedores_perfil (
                    usuario_id, titulo_profesional, slug, especialidad_clinica, biografia,
                    anos_experiencia, disponible_hoy, disponible_24_7, categoria_nivel5, foto_portada, cedula_numero, cedula_foto_frontal,
                    cedula_foto_reverso, licencia_clinica_numero, licencia_clinica_foto,
                    certificados_archivo, certificados_estado, acepta_clausula_antipagos, verificacion_estado
                ) VALUES (
                    :uid, :titulo, :slug, :esp, :bio,
                    :exp, :disp, :d247, :cat5, :fp, :ced, :cf,
                    :cr, :lic_num, :lf,
                    :cert, :cert_est, :clausula, 'pendiente_revision'
                )",
                [
                    'uid'      => $userId,
                    'titulo'   => $data['titulo_profesional'],
                    'slug'     => $slug,
                    'esp'      => $data['especialidad_clinica'],
                    'bio'      => $data['biografia'],
                    'exp'      => (int)$data['anos_experiencia'],
                    'disp'     => !empty($data['disponible_hoy']) ? 1 : 0,
                    'd247'     => !empty($data['disponible_24_7']) ? 1 : 0,
                    'cat5'     => $data['categoria_nivel5'] ?? 'ninguna',
                    'fp'       => $data['foto_portada'] ?? null,
                    'ced'      => $data['cedula_numero'],
                    'cf'       => $data['cedula_foto_frontal'],
                    'cr'       => $data['cedula_foto_reverso'],
                    'lic_num'  => $data['licencia_clinica_numero'] ?? null,
                    'lf'       => $data['licencia_clinica_foto'] ?? null,
                    'cert'     => $data['certificados_archivo'] ?? null,
                    'cert_est' => !empty($data['certificados_archivo']) ? 'pendiente' : 'no_enviado',
                    'clausula' => !empty($data['acepta_clausula_antipagos']) ? 1 : 0,
                ]
            );
            $provId = (int)Database::lastInsertId();
        }

        Database::execute("DELETE FROM proveedores_paquetes WHERE proveedor_id = :pid", ['pid' => $provId]);
        foreach ($selectedPackages as $pkgId => $cfg) {
            Database::execute(
                "INSERT INTO proveedores_paquetes (proveedor_id, package_id, usa_tarifa_sugerida, tarifa_personalizada_rd, modalidad_personalizada, subtipo_servicio)
                 VALUES (:pid, :pkg, :usa, :tarifa, :mod, :subtipo)",
                [
                    'pid'     => $provId,
                    'pkg'     => (int)$pkgId,
                    'usa'     => !empty($cfg['usa_tarifa_sugerida']) ? 1 : 0,
                    'tarifa'  => !empty($cfg['tarifa_personalizada_rd']) ? (float)$cfg['tarifa_personalizada_rd'] : null,
                    'mod'     => $cfg['modalidad_personalizada'] ?? 'turno',
                    'subtipo' => $cfg['subtipo_servicio'] ?? null,
                ]
            );
        }

        return $provId;
    }

    public static function getVerificationsList(string $estado = 'pendiente_revision'): array
    {
        $where = ($estado !== 'todos') ? "WHERE p.verificacion_estado = :est" : "";
        $params = ($estado !== 'todos') ? ['est' => $estado] : [];

        $sql = "SELECT p.*, u.nombre AS usuario_nombre, u.telefono AS usuario_telefono,
                       pr.nombre AS provincia_nombre, mu.nombre AS municipio_nombre,
                       GROUP_CONCAT(DISTINCT sp.nombre ORDER BY sp.nivel ASC SEPARATOR ', ') AS paquetes_nombres
                FROM proveedores_perfil p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                LEFT JOIN provincias pr ON u.provincia_id = pr.id
                LEFT JOIN municipios mu ON u.municipio_id = mu.id
                LEFT JOIN proveedores_paquetes pp ON p.id = pp.proveedor_id
                LEFT JOIN service_packages sp ON pp.package_id = sp.id
                {$where}
                GROUP BY p.id
                ORDER BY p.actualizado_en DESC";
        return Database::fetchAll($sql, $params);
    }

    public static function approveVerification(int $providerId): bool
    {
        $row = Database::fetch("SELECT usuario_id FROM proveedores_perfil WHERE id = :id", ['id' => $providerId]);
        if (!$row) {
            return false;
        }
        Database::execute(
            "UPDATE proveedores_perfil SET verificacion_estado = 'aprobado', verificacion_motivo_rechazo = NULL, verificado_en = NOW() WHERE id = :id",
            ['id' => $providerId]
        );
        Database::execute(
            "UPDATE usuarios SET rol = 'proveedor' WHERE id = :uid AND rol = 'familia'",
            ['uid' => (int)$row['usuario_id']]
        );
        return true;
    }

    public static function rejectVerification(int $providerId, string $motivo): bool
    {
        return Database::execute(
            "UPDATE proveedores_perfil SET verificacion_estado = 'rechazado', verificacion_motivo_rechazo = :motivo WHERE id = :id",
            ['motivo' => $motivo, 'id' => $providerId]
        ) > 0;
    }

    public static function approveCertificates(int $providerId): bool
    {
        return Database::execute(
            "UPDATE proveedores_perfil SET certificados_estado = 'aprobado', certificados_motivo_rechazo = NULL WHERE id = :id",
            ['id' => $providerId]
        ) > 0;
    }

    public static function rejectCertificates(int $providerId, string $motivo): bool
    {
        return Database::execute(
            "UPDATE proveedores_perfil SET certificados_estado = 'rechazado', certificados_motivo_rechazo = :motivo WHERE id = :id",
            ['motivo' => $motivo, 'id' => $providerId]
        ) > 0;
    }

    private static function slugify(string $text): string
    {
        $text = mb_strtolower(trim($text), 'UTF-8');
        $text = strtr($text, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u']);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim((string)$text, '-') ?: 'cuidador';
    }
}
