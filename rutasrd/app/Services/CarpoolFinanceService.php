<?php
declare(strict_types=1);

namespace App\Services;

final class CarpoolFinanceService
{
    public const PASSENGER_FEE_RATE = 0.045;
    public const DRIVER_FEE_RATE = 0.045;
    public const TOTAL_PLATFORM_RATE = 0.09;
    public const FREE_CANCEL_HOURS = 4;
    public const DRIVER_PENALTY_HOURS = 6;

    /**
     * Calcula el desglose financiero equitativo (4.5% pasajero + 4.5% conductor = 9% plataforma).
     *
     * @return array{
     *     seats_booked: int,
     *     base_price_per_seat: float,
     *     base_subtotal: float,
     *     passenger_fee: float,
     *     driver_fee: float,
     *     platform_total_fee: float,
     *     passenger_total_paid: float,
     *     driver_net_payout: float
     * }
     */
    public static function calculateBreakdown(float $basePricePerSeat, int $seatsBooked = 1): array
    {
        $seats = max(1, min(4, $seatsBooked));
        $base = round($basePricePerSeat * $seats, 2);
        $passengerFee = round($base * self::PASSENGER_FEE_RATE, 2);
        $driverFee = round($base * self::DRIVER_FEE_RATE, 2);
        $platformTotal = round($passengerFee + $driverFee, 2);
        $passengerTotalPaid = round($base + $passengerFee, 2);
        $driverNetPayout = round($base - $driverFee, 2);

        return [
            'seats_booked' => $seats,
            'base_price_per_seat' => round($basePricePerSeat, 2),
            'base_subtotal' => $base,
            'passenger_fee' => $passengerFee,
            'driver_fee' => $driverFee,
            'platform_total_fee' => $platformTotal,
            'passenger_total_paid' => $passengerTotalPaid,
            'driver_net_payout' => $driverNetPayout,
        ];
    }

    /**
     * Calcula la liquidacion por cancelacion del pasajero segun las horas restantes para la salida.
     * - >= 4h: Reembolso 100% del aporte base (la tarifa de servicio 4.5% queda como credito en plataforma).
     * - < 4h o no_show: Se compensa al conductor con 50% del asiento base (menos 4.5% proporcional) y plataforma retiene 9% proporcional.
     *
     * @return array{
     *     is_late: bool,
     *     passenger_refund: float,
     *     passenger_credit: float,
     *     driver_compensation: float,
     *     platform_retained: float
     * }
     */
    public static function calculatePassengerCancellation(
        float $baseSubtotal,
        float $passengerFee,
        string $departureDatetime,
        bool $isNoShow = false
    ): array {
        $hoursUntil = (strtotime($departureDatetime) - time()) / 3600;
        $isLate = $isNoShow || $hoursUntil < self::FREE_CANCEL_HOURS;

        if (!$isLate) {
            return [
                'is_late' => false,
                'passenger_refund' => round($baseSubtotal, 2),
                'passenger_credit' => round($passengerFee, 2),
                'driver_compensation' => 0.00,
                'platform_retained' => 0.00,
            ];
        }

        $halfBase = round($baseSubtotal * 0.50, 2);
        $platformHalf = round($halfBase * self::TOTAL_PLATFORM_RATE, 2);
        $driverComp = round($halfBase - round($halfBase * self::DRIVER_FEE_RATE, 2), 2);
        $passengerRefund = round($baseSubtotal - $halfBase, 2);

        return [
            'is_late' => true,
            'passenger_refund' => $passengerRefund,
            'passenger_credit' => 0.00,
            'driver_compensation' => $driverComp,
            'platform_retained' => $platformHalf,
        ];
    }

    /**
     * Verifica si cancelar el conductor genera advertencia (< 6 horas de antelacion).
     */
    public static function isLateDriverCancellation(string $departureDatetime): bool
    {
        $hoursUntil = (strtotime($departureDatetime) - time()) / 3600;
        return $hoursUntil < self::DRIVER_PENALTY_HOURS;
    }

    /**
     * Genera un PIN unico de 4 digitos para confirmacion de abordaje.
     */
    public static function generateBoardingPin(): string
    {
        return str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
    }
}
