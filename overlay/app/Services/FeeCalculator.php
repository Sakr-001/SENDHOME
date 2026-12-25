<?php

namespace App\Services;

use App\Models\Setting;

class FeeCalculator
{
    /** All results are whole piasters. */
    public function calculate(int $usdCents, Setting $setting): array
    {
        $gross = intdiv($usdCents * $setting->exchange_rate_piasters, 100);
        $platform = intdiv($gross * $setting->platform_fee_bps, 10000);
        $cashier = intdiv($gross * $setting->cashier_fee_bps, 10000);

        return [
            'rate_piasters' => (int) $setting->exchange_rate_piasters,
            'egp_gross' => $gross,
            'platform_fee' => $platform,
            'cashier_fee' => $cashier,
            'egp_net' => $gross - $platform - $cashier,
        ];
    }

    public static function format(int|string $minor): string
    {
        return number_format(((int) $minor) / 100, 2);
    }
}
