<?php

namespace App\Support;

class FormatHelper
{
    public static function rupiah(float|int|string|null $value, bool $compact = false): string
    {
        $num = (float) ($value ?? 0);
        if ($compact) {
            if ($num >= 1_000_000_000) {
                return 'Rp ' . number_format($num / 1_000_000_000, 2, ',', '.') . ' M';
            }
            if ($num >= 1_000_000) {
                return 'Rp ' . number_format($num / 1_000_000, 1, ',', '.') . ' Jt';
            }
        }

        return 'Rp ' . number_format($num, 0, ',', '.');
    }
}
