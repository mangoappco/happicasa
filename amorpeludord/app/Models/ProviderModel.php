<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo de Proveedores de Servicios Animales y Verificación Escalonada (Fase 1)
 */
class ProviderModel extends Model
{
    public static function getCategories(): array
    {
        return Database::fetchAll("SELECT * FROM categorias_servicios WHERE activo = 1 ORDER BY orden ASC");
    }

    public static function generateUniqueSlug(string $title, int $excludeProviderId = 0): string
    {
        $slug = mb_strtolower(trim($title), 'UTF-8');
        $slug = strtr($slug, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'ü' => 'u', 'ñ' => 'n', 'à' => 'a', 'è' => 'e', 'ì' => 'i',
            'ò' => 'o', 'ù' => 'u'
        ]);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        if (empty($slug)) {
            $slug = 'proveedor';
        }

        $base = $slug;
        $i = 1;
        while (true) {
            $exists = Database::fetch(
                "SELECT id FROM proveedores_perfil WHERE slug = :slug AND id != :pid",
                ['slug' => $slug, 'pid' => $excludeProviderId]
            );
            if (!$exists) {
                break;
            }
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    private static function buildSearchWhere(array $filters): array
    {
        $conditions = ["pp.verificacion_estado = 'aprobado'", "u.estado = 'activo'"];
        $params = [];

        if (!empty($filters['provincia_id'])) {
            $conditions[] = "u.provincia_id = :prov_id";
            $params['prov_id'] = (int)$filters['provincia_id'];
        }

        if (!empty($filters['municipio_id'])) {
            $conditions[] = "u.municipio_id = :muni_id";
            $params['muni_id'] = (int)$filters['municipio_id'];
        }

        if (!empty($filters['categoria_id'])) {
            $conditions[] = "EXISTS (SELECT 1 FROM proveedores_servicios ps WHERE ps.proveedor_id = pp.id AND ps.categoria_id = :cat_id)";
            $params['cat_id'] = (int)$filters['categoria_id'];
        }

        if (!empty($filters['especie'])) {
            if ($filters['especie'] === 'perros') {
                $conditions[] = "pp.acepta_perros = 1";
            } elseif ($filters['especie'] === 'gatos') {
                $conditions[] = "pp.acepta_gatos = 1";
            } elseif ($filters['especie'] === 'otros') {
                $conditions[] = "pp.acepta_otros = 1";
            }
        }

        if (!empty($filters['disponible_hoy'])) {
            $conditions[] = "pp.disponible_hoy = 1";
        }

        if (!empty($filters['q'])) {
            $term = '%' . trim($filters['q']) . '%';
            $conditions[] = "(pp.titulo_profesional LIKE :q1 OR pp.descripcion_servicio LIKE :q2 OR u.nombre LIKE :q3)";
            $params['q1'] = $term;
            $params['q2'] = $term;
            $params['q3'] = $term;
        }

        return [implode(' AND ', $conditions), $params];
    }

    public static function search(array $filters = [], int $limit = 24, int $offset = 0): array
    {
        [$where, $params] = self::buildSearchWhere($filters);

        $sql = "SELECT pp.*,
                       u.nombre AS usuario_nombre, u.avatar AS usuario_avatar, u.telefono AS usuario_telefono,
                       pr.nombre AS provincia_nombre, m.nombre AS municipio_nombre,
                       (SELECT GROUP_CONCAT(cs.nombre SEPARATOR ' · ')
                        FROM proveedores_servicios ps
                        INNER JOIN categorias_servicios cs ON ps.categoria_id = cs.id
                        WHERE ps.proveedor_id = pp.id) AS servicios_nombres
                FROM proveedores_perfil pp
                INNER JOIN usuarios u ON pp.usuario_id = u.id
                LEFT JOIN provincias pr ON u.provincia_id = pr.id
                LEFT JOIN municipios m ON u.municipio_id = m.id
                WHERE $where
                ORDER BY pp.es_veterinario DESC, pp.disponible_hoy DESC, pp.calificacion_promedio DESC, pp.id DESC
                LIMIT $limit OFFSET $offset";

        return Database::fetchAll($sql, $params);
    }

    public static function countSearch(array $filters = []): int
    {
        [$where, $params] = self::buildSearchWhere($filters);
        $sql = "SELECT COUNT(*)
                FROM proveedores_perfil pp
                INNER JOIN usuarios u ON pp.usuario_id = u.id
                WHERE $where";

        return (int)Database::fetchColumn($sql, $params);
    }

    public static function findBySlug(string $slug): ?array
    {
        $sql = "SELECT pp.*,
                       u.nombre AS usuario_nombre, u.avatar AS usuario_avatar,
                       u.telefono AS usuario_telefono, u.bio AS usuario_bio,
                       u.direccion_referencia,
                       pr.nombre AS provincia_nombre, m.nombre AS municipio_nombre
                FROM proveedores_perfil pp
                INNER JOIN usuarios u ON pp.usuario_id = u.id
                LEFT JOIN provincias pr ON u.provincia_id = pr.id
                LEFT JOIN municipios m ON u.municipio_id = m.id
                WHERE pp.slug = :slug
                LIMIT 1";

        $provider = Database::fetch($sql, ['slug' => $slug]);
        if ($provider) {
            $provider['servicios'] = Database::fetchAll(
                "SELECT cs.* FROM categorias_servicios cs
                 INNER JOIN proveedores_servicios ps ON cs.id = ps.categoria_id
                 WHERE ps.proveedor_id = :pid ORDER BY cs.orden ASC",
                ['pid' => (int)$provider['id']]
            );
        }
        return $provider;
    }

    public static function findByUserId(int $userId): ?array
    {
        $provider = Database::fetch(
            "SELECT * FROM proveedores_perfil WHERE usuario_id = :uid LIMIT 1",
            ['uid' => $userId]
        );
        if ($provider) {
            $rows = Database::fetchAll(
                "SELECT categoria_id FROM proveedores_servicios WHERE proveedor_id = :pid",
                ['pid' => (int)$provider['id']]
            );
            $provider['categoria_ids'] = array_map(fn($r) => (int)$r['categoria_id'], $rows);
        }
        return $provider;
    }

    public static function upsertApplication(int $userId, array $data, array $categoryIds): int
    {
        $existing = self::findByUserId($userId);
        $existingId = $existing ? (int)$existing['id'] : 0;
        $slug = self::generateUniqueSlug($data['titulo_profesional'], $existingId);

        Database::beginTransaction();
        try {
            if ($existing) {
                $sql = "UPDATE proveedores_perfil SET
                            titulo_profesional = :titulo,
                            slug = :slug,
                            descripcion_servicio = :desc,
                            tarifa_desde_rd = :tarifa,
                            modalidad_tarifa = :modalidad,
                            anos_experiencia = :exp,
                            acepta_perros = :perros,
                            acepta_gatos = :gatos,
                            acepta_otros = :otros,
                            disponible_hoy = :disp,
                            foto_portada = COALESCE(:portada, foto_portada),
                            cedula_numero = :cedula_num,
                            cedula_foto_frontal = COALESCE(:ced_front, cedula_foto_frontal),
                            cedula_foto_reverso = COALESCE(:ced_back, cedula_foto_reverso),
                            es_veterinario = :es_vet,
                            licencia_vet_numero = :lic_num,
                            licencia_vet_foto = COALESCE(:lic_foto, licencia_vet_foto),
                            certificados_archivo = COALESCE(:cert, certificados_archivo),
                            certificados_estado = CASE WHEN :cert_flag IS NOT NULL THEN 'pendiente' ELSE certificados_estado END,
                            certificados_motivo_rechazo = CASE WHEN :cert_flag2 IS NOT NULL THEN NULL ELSE certificados_motivo_rechazo END,
                            verificacion_estado = 'pendiente_revision',
                            verificacion_motivo_rechazo = NULL,
                            actualizado_en = NOW()
                        WHERE id = :id";

                Database::execute($sql, [
                    'id'         => $existingId,
                    'titulo'     => $data['titulo_profesional'],
                    'slug'       => $slug,
                    'desc'       => $data['descripcion_servicio'],
                    'tarifa'     => (float)$data['tarifa_desde_rd'],
                    'modalidad'  => $data['modalidad_tarifa'],
                    'exp'        => (int)$data['anos_experiencia'],
                    'perros'     => (int)$data['acepta_perros'],
                    'gatos'      => (int)$data['acepta_gatos'],
                    'otros'      => (int)$data['acepta_otros'],
                    'disp'       => (int)$data['disponible_hoy'],
                    'portada'    => $data['foto_portada'] ?? null,
                    'cedula_num' => $data['cedula_numero'],
                    'ced_front'  => $data['cedula_foto_frontal'] ?? null,
                    'ced_back'   => $data['cedula_foto_reverso'] ?? null,
                    'es_vet'     => (int)$data['es_veterinario'],
                    'lic_num'    => $data['licencia_vet_numero'] ?? null,
                    'lic_foto'   => $data['licencia_vet_foto'] ?? null,
                    'cert'       => $data['certificados_archivo'] ?? null,
                    'cert_flag'  => $data['certificados_archivo'] ?? null,
                    'cert_flag2' => $data['certificados_archivo'] ?? null,
                ]);
                $providerId = $existingId;
            } else {
                $sql = "INSERT INTO proveedores_perfil (
                            usuario_id, titulo_profesional, slug, descripcion_servicio,
                            tarifa_desde_rd, modalidad_tarifa, anos_experiencia,
                            acepta_perros, acepta_gatos, acepta_otros, disponible_hoy,
                            foto_portada, cedula_numero, cedula_foto_frontal, cedula_foto_reverso,
                            es_veterinario, licencia_vet_numero, licencia_vet_foto,
                            certificados_archivo, certificados_estado, verificacion_estado
                        ) VALUES (
                            :uid, :titulo, :slug, :desc,
                            :tarifa, :modalidad, :exp,
                            :perros, :gatos, :otros, :disp,
                            :portada, :cedula_num, :ced_front, :ced_back,
                            :es_vet, :lic_num, :lic_foto,
                            :cert, :cert_est, 'pendiente_revision'
                        )";

                Database::execute($sql, [
                    'uid'        => $userId,
                    'titulo'     => $data['titulo_profesional'],
                    'slug'       => $slug,
                    'desc'       => $data['descripcion_servicio'],
                    'tarifa'     => (float)$data['tarifa_desde_rd'],
                    'modalidad'  => $data['modalidad_tarifa'],
                    'exp'        => (int)$data['anos_experiencia'],
                    'perros'     => (int)$data['acepta_perros'],
                    'gatos'      => (int)$data['acepta_gatos'],
                    'otros'      => (int)$data['acepta_otros'],
                    'disp'       => (int)$data['disponible_hoy'],
                    'portada'    => $data['foto_portada'] ?? null,
                    'cedula_num' => $data['cedula_numero'],
                    'ced_front'  => $data['cedula_foto_frontal'],
                    'ced_back'   => $data['cedula_foto_reverso'],
                    'es_vet'     => (int)$data['es_veterinario'],
                    'lic_num'    => $data['licencia_vet_numero'] ?? null,
                    'lic_foto'   => $data['licencia_vet_foto'] ?? null,
                    'cert'       => $data['certificados_archivo'] ?? null,
                    'cert_est'   => !empty($data['certificados_archivo']) ? 'pendiente' : 'no_enviado',
                ]);
                $providerId = (int)Database::lastInsertId();
            }

            // Sincronizar servicios ofrecidos
            Database::execute("DELETE FROM proveedores_servicios WHERE proveedor_id = :pid", ['pid' => $providerId]);
            foreach ($categoryIds as $catId) {
                if ((int)$catId > 0) {
                    Database::execute(
                        "INSERT INTO proveedores_servicios (proveedor_id, categoria_id) VALUES (:pid, :cid)",
                        ['pid' => $providerId, 'cid' => (int)$catId]
                    );
                }
            }

            Database::commit();
            return $providerId;
        } catch (\Throwable $e) {
            Database::rollBack();
            throw $e;
        }
    }

    public static function getVerificationsList(?string $estado = null): array
    {
        $params = [];
        $sql = "SELECT pp.*,
                       u.nombre AS usuario_nombre, u.telefono AS usuario_telefono,
                       pr.nombre AS provincia_nombre, m.nombre AS municipio_nombre,
                       (SELECT GROUP_CONCAT(cs.nombre SEPARATOR ', ')
                        FROM proveedores_servicios ps
                        INNER JOIN categorias_servicios cs ON ps.categoria_id = cs.id
                        WHERE ps.proveedor_id = pp.id) AS servicios_nombres
                FROM proveedores_perfil pp
                INNER JOIN usuarios u ON pp.usuario_id = u.id
                LEFT JOIN provincias pr ON u.provincia_id = pr.id
                LEFT JOIN municipios m ON u.municipio_id = m.id";

        if ($estado !== null && $estado !== 'todos') {
            $sql .= " WHERE pp.verificacion_estado = :estado";
            $params['estado'] = $estado;
        } else {
            $sql .= " WHERE pp.verificacion_estado IN ('pendiente_revision', 'aprobado', 'rechazado')";
        }

        $sql .= " ORDER BY CASE WHEN pp.verificacion_estado = 'pendiente_revision' THEN 1 ELSE 2 END, pp.actualizado_en DESC";

        return Database::fetchAll($sql, $params);
    }

    public static function approveVerification(int $providerId): bool
    {
        $provider = Database::fetch("SELECT id, usuario_id FROM proveedores_perfil WHERE id = :id LIMIT 1", ['id' => $providerId]);
        if (!$provider) {
            return false;
        }

        Database::execute(
            "UPDATE proveedores_perfil SET verificacion_estado = 'aprobado', verificacion_motivo_rechazo = NULL, verificado_en = NOW() WHERE id = :id",
            ['id' => $providerId]
        );

        $user = UserModel::findById((int)$provider['usuario_id']);
        if ($user && $user['rol'] !== 'admin') {
            Database::execute("UPDATE usuarios SET rol = 'proveedor' WHERE id = :uid", ['uid' => (int)$provider['usuario_id']]);
        }

        return true;
    }

    public static function rejectVerification(int $providerId, string $motivo): bool
    {
        return Database::execute(
            "UPDATE proveedores_perfil SET verificacion_estado = 'rechazado', verificacion_motivo_rechazo = :motivo WHERE id = :id",
            ['id' => $providerId, 'motivo' => $motivo]
        ) >= 0;
    }

    public static function approveCertificates(int $providerId): bool
    {
        return Database::execute(
            "UPDATE proveedores_perfil SET certificados_estado = 'aprobado', certificados_motivo_rechazo = NULL WHERE id = :id",
            ['id' => $providerId]
        ) > 0;
    }
}
