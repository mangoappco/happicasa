<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ServiceOrderModel
{
    public const PLATFORM_FEE_RATE = 0.09;

    /**
     * Regla 9% HappiCasaRD / 91% proveedor del servicio.
     *
     * @return array{monto_bruto: float, comision_plataforma_9: float, pago_neto_proveedor_91: float}
     */
    public static function calculateSplit(float $unitPrice, float $units = 1.0): array
    {
        $qty = max(0.5, $units);
        $bruto = round($unitPrice * $qty, 2);
        $comision9 = round($bruto * self::PLATFORM_FEE_RATE, 2);
        $neto91 = round($bruto - $comision9, 2);

        return [
            'monto_bruto' => $bruto,
            'comision_plataforma_9' => $comision9,
            'pago_neto_proveedor_91' => $neto91,
        ];
    }

    public static function createOrder(array $data): int
    {
        $split = self::calculateSplit((float) $data['tarifa_monto'], (float) ($data['cantidad_unidades'] ?? 1));

        Database::execute(
            "INSERT INTO service_orders (
                provider_id, client_id, tarifa_tipo, tarifa_moneda, cantidad_unidades,
                monto_bruto, comision_plataforma_9, pago_neto_proveedor_91,
                descripcion_solicitud, estado
             ) VALUES (
                :provider_id, :client_id, :tarifa_tipo, :tarifa_moneda, :cantidad_unidades,
                :monto_bruto, :comision_9, :neto_91,
                :descripcion, 'pagado_retenido'
             )",
            [
                'provider_id' => (int) $data['provider_id'],
                'client_id' => (int) $data['client_id'],
                'tarifa_tipo' => $data['tarifa_tipo'],
                'tarifa_moneda' => $data['tarifa_moneda'],
                'cantidad_unidades' => (float) ($data['cantidad_unidades'] ?? 1),
                'monto_bruto' => $split['monto_bruto'],
                'comision_9' => $split['comision_plataforma_9'],
                'neto_91' => $split['pago_neto_proveedor_91'],
                'descripcion' => trim((string) $data['descripcion_solicitud']),
            ]
        );

        return (int) Database::lastInsertId();
    }

    public static function listByUser(int $userId): array
    {
        return Database::fetchAll(
            "SELECT o.*, p.nombre AS provider_name, c.nombre AS client_name
             FROM service_orders o
             INNER JOIN usuarios p ON p.id = o.provider_id
             INNER JOIN usuarios c ON c.id = o.client_id
             WHERE o.provider_id = :u1 OR o.client_id = :u2
             ORDER BY o.created_at DESC
             LIMIT 30",
            ['u1' => $userId, 'u2' => $userId]
        );
    }

    public static function completeAndRelease(int $orderId, int $clientId): bool
    {
        $affected = Database::execute(
            "UPDATE service_orders
             SET estado = 'completado_liberado'
             WHERE id = :id AND client_id = :cid AND estado = 'pagado_retenido'",
            ['id' => $orderId, 'cid' => $clientId]
        );
        return $affected > 0;
    }
}
