<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Servicio de Liquidación Financiera Transparente (9% Plataforma / 91% Proveedor)
 * La familia paga exactamente el valor bruto menos su descuento (sin cargos extra).
 */
class SettlementService
{
    public const PLATFORM_FEE_RATE = 0.09;
    public const PROVIDER_NET_RATE = 0.91;
    public const ACTIVE_FAMILY_DISCOUNT_RATE = 0.10;
    public const LEGACY_FAMILY_DISCOUNT_RATE = 0.15;

    public static function calculate(
        float $unitRate,
        int $units = 1,
        bool $isActiveFamily = false,
        float $discountRate = self::ACTIVE_FAMILY_DISCOUNT_RATE
    ): array {
        $units = max(1, $units);
        $unitRate = max(0.0, $unitRate);
        $subtotal = round($unitRate * $units, 2);
        $descuento = $isActiveFamily ? round($subtotal * $discountRate, 2) : 0.00;
        $pagoFamilia = round(max(0.0, $subtotal - $descuento), 2);
        $retencionPlataforma = round($pagoFamilia * self::PLATFORM_FEE_RATE, 2);
        $pagoProveedor = round($pagoFamilia * self::PROVIDER_NET_RATE, 2);

        return [
            'subtotal_rd'             => $subtotal,
            'descuento_rd'            => $descuento,
            'pago_familia_rd'         => $pagoFamilia,
            'retencion_plataforma_rd' => $retencionPlataforma,
            'pago_proveedor_rd'       => $pagoProveedor,
        ];
    }
}
