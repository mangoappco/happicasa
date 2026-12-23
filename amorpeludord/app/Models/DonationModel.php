<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Modelo de Donaciones Estructuradas para Centros Veterinarios Regionales y Organizaciones (Fase 4)
 * Diseño estricto sin campos de texto libre, comentarios ni ruido social.
 */
class DonationModel extends Model
{
    public const INSUMOS_CATALOGO = [
        'vacunas'            => 'Vacunas (lote)',
        'gasas_suturas'      => 'Gasas y suturas médicas',
        'alimento_kg'        => 'Alimento balanceado (kg)',
        'mobiliario_clinico' => 'Mobiliario clínico',
        'equipo_quirurgico'  => 'Equipo quirúrgico',
    ];

    public const REGIONES = [
        'norte' => 'Centro Norte · Costa Norte y Cibao',
        'sur'   => 'Centro Sur · Región Sur',
        'este'  => 'Centro Este · Región Este',
        'oeste' => 'Centro Oeste · Región fronteriza y suroeste',
    ];

    /**
     * Mapeo referencial de provincias por macro-región para filtrar organizaciones por región.
     */
    private const PROVINCIAS_POR_REGION = [
        'norte' => [3, 5, 6, 8, 11, 16, 17, 18, 22, 24, 25, 29, 31, 32], // Santiago, La Vega, Puerto Plata, Duarte, Espaillat, etc.
        'sur'   => [4, 14, 15, 20, 21, 28, 30, 32],                       // San Cristóbal, Barahona, Azua, Peravia, Pedernales, etc.
        'este'  => [1, 2, 7, 9, 12, 13, 26, 27],                          // DN, Santo Domingo, SPM, La Romana, La Altagracia, El Seibo, Hato Mayor
        'oeste' => [10, 19, 23, 29, 30, 31],                              // San Juan, Elías Piña, Valverde, Independencia, Baoruco, etc.
    ];

    public static function getCenters(array $filters = []): array
    {
        $where = ["1=1"];
        $params = [];

        if (!empty($filters['estado']) && in_array($filters['estado'], ['recaudando', 'en_construccion', 'operativo'], true)) {
            $where[] = "c.estado = :est";
            $params['est'] = $filters['estado'];
        }

        if (!empty($filters['region']) && array_key_exists((string)$filters['region'], self::REGIONES)) {
            $where[] = "c.region = :reg";
            $params['reg'] = (string)$filters['region'];
        }

        if (!empty($filters['provincia_id'])) {
            $where[] = "c.provincia_id = :prov";
            $params['prov'] = (int)$filters['provincia_id'];
        }

        if (!empty($filters['q'])) {
            $where[] = "(c.nombre_centro LIKE :q1 OR c.cobertura_regional LIKE :q2 OR pr.nombre LIKE :q3 OR mu.nombre LIKE :q4)";
            $qVal = '%' . trim((string)$filters['q']) . '%';
            $params['q1'] = $qVal;
            $params['q2'] = $qVal;
            $params['q3'] = $qVal;
            $params['q4'] = $qVal;
        }

        $sql = "SELECT c.*,
                       pr.nombre AS provincia_nombre,
                       mu.nombre AS municipio_nombre
                FROM centros_veterinarios_metas c
                INNER JOIN provincias pr ON c.provincia_id = pr.id
                INNER JOIN municipios mu ON c.municipio_id = mu.id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY c.es_piloto DESC, (c.estado = 'recaudando') DESC, c.id ASC";

        return Database::fetchAll($sql, $params);
    }

    public static function getOrganizations(array $filters = []): array
    {
        $where = ["o.estado = 'activa'"];
        $params = [];

        if (!empty($filters['region']) && isset(self::PROVINCIAS_POR_REGION[$filters['region']])) {
            $ids = implode(',', array_map('intval', self::PROVINCIAS_POR_REGION[$filters['region']]));
            $where[] = "o.provincia_id IN ($ids)";
        }

        if (!empty($filters['provincia_id'])) {
            $where[] = "o.provincia_id = :prov";
            $params['prov'] = (int)$filters['provincia_id'];
        }

        if (!empty($filters['q'])) {
            $where[] = "(o.nombre_org LIKE :q1 OR o.descripcion LIKE :q2 OR pr.nombre LIKE :q3 OR mu.nombre LIKE :q4)";
            $qVal = '%' . trim((string)$filters['q']) . '%';
            $params['q1'] = $qVal;
            $params['q2'] = $qVal;
            $params['q3'] = $qVal;
            $params['q4'] = $qVal;
        }

        $sql = "SELECT o.*,
                       pr.nombre AS provincia_nombre,
                       mu.nombre AS municipio_nombre
                FROM organizaciones o
                INNER JOIN provincias pr ON o.provincia_id = pr.id
                INNER JOIN municipios mu ON o.municipio_id = mu.id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY o.verificada DESC, o.id ASC";

        return Database::fetchAll($sql, $params);
    }

    public static function findCenterById(int $centroId): ?array
    {
        $sql = "SELECT c.*, pr.nombre AS provincia_nombre, mu.nombre AS municipio_nombre
                FROM centros_veterinarios_metas c
                INNER JOIN provincias pr ON c.provincia_id = pr.id
                INNER JOIN municipios mu ON c.municipio_id = mu.id
                WHERE c.id = :id
                LIMIT 1";
        return Database::fetch($sql, ['id' => $centroId]) ?: null;
    }

    public static function findOrganizationById(int $orgId): ?array
    {
        $sql = "SELECT o.*, pr.nombre AS provincia_nombre, mu.nombre AS municipio_nombre
                FROM organizaciones o
                INNER JOIN provincias pr ON o.provincia_id = pr.id
                INNER JOIN municipios mu ON o.municipio_id = mu.id
                WHERE o.id = :id AND o.estado = 'activa'
                LIMIT 1";
        return Database::fetch($sql, ['id' => $orgId]) ?: null;
    }

    public static function getRecentDonations(int $limit = 15): array
    {
        $sql = "SELECT d.id, d.destino_tipo, d.centro_id, d.organizacion_id,
                       d.nombre_donante_publico, d.tipo_aporte,
                       d.monto, d.moneda, d.insumo_estructurado, d.cantidad_insumo,
                       d.estado, d.creado_en,
                       COALESCE(c.nombre_centro, o.nombre_org) AS destino_nombre,
                       mu.nombre AS municipio_nombre
                FROM donaciones_centros d
                LEFT JOIN centros_veterinarios_metas c ON d.centro_id = c.id
                LEFT JOIN organizaciones o ON d.organizacion_id = o.id
                INNER JOIN municipios mu ON d.municipio_destino_id = mu.id
                ORDER BY d.creado_en DESC, d.id DESC
                LIMIT :lim";
        return Database::fetchAll($sql, ['lim' => $limit]);
    }

    public static function registerDonation(array $data): int
    {
        $destinoTipo = ($data['destino_tipo'] ?? 'centro') === 'organizacion' ? 'organizacion' : 'centro';
        $centroId = $destinoTipo === 'centro' ? (int)$data['centro_id'] : null;
        $orgId = $destinoTipo === 'organizacion' ? (int)$data['organizacion_id'] : null;

        $tipo = $data['tipo_aporte'];
        $moneda = $data['moneda'];
        $monto = (float)$data['monto'];
        $insumo = $data['insumo_estructurado'];
        $cantidad = (int)$data['cantidad_insumo'];
        $municipioId = (int)$data['municipio_destino_id'];
        $nombrePublico = trim((string)($data['nombre_donante_publico'] ?? ''));
        if ($nombrePublico === '') {
            $nombrePublico = 'Anónimo';
        }

        $pdo = Database::getInstance();
        $pdo->beginTransaction();

        try {
            $sql = "INSERT INTO donaciones_centros (
                        destino_tipo, centro_id, organizacion_id, usuario_id,
                        nombre_donante_publico, tipo_aporte,
                        monto, moneda, insumo_estructurado, cantidad_insumo,
                        municipio_destino_id, estado
                    ) VALUES (
                        :dtipo, :cid, :oid, :uid,
                        :nombre, :tipo,
                        :monto, :moneda, :insumo, :cant,
                        :muni, 'registrado'
                    )";

            Database::execute($sql, [
                'dtipo'  => $destinoTipo,
                'cid'    => $centroId,
                'oid'    => $orgId,
                'uid'    => !empty($data['usuario_id']) ? (int)$data['usuario_id'] : null,
                'nombre' => mb_substr($nombrePublico, 0, 120, 'UTF-8'),
                'tipo'   => $tipo,
                'monto'  => $tipo === 'dinero' ? $monto : 0.00,
                'moneda' => $tipo === 'dinero' ? $moneda : 'RD$',
                'insumo' => $tipo === 'insumo' ? $insumo : 'ninguno',
                'cant'   => $tipo === 'insumo' ? $cantidad : 0,
                'muni'   => $municipioId,
            ]);

            $donationId = (int)Database::lastInsertId();
            $targetTable = ($destinoTipo === 'organizacion') ? 'organizaciones' : 'centros_veterinarios_metas';
            $targetId = ($destinoTipo === 'organizacion') ? $orgId : $centroId;

            if ($tipo === 'dinero') {
                $montoRd = ($moneda === 'USD') ? ($monto * 60.00) : $monto;
                Database::execute(
                    "UPDATE {$targetTable} SET recaudado_rd = recaudado_rd + :m WHERE id = :id",
                    ['m' => $montoRd, 'id' => $targetId]
                );
            } else {
                Database::execute(
                    "UPDATE {$targetTable} SET insumos_recibidos = insumos_recibidos + :c WHERE id = :id",
                    ['c' => $cantidad, 'id' => $targetId]
                );
            }

            $pdo->commit();
            return $donationId;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
