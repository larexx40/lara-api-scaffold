<?php

namespace App\Enums;

use App\Enums\Traits\EnumToArray;

enum BankProvider: int
{
    use EnumToArray;
    
    case MONNIFY = 1;
    case KORA = 2;
    case BANI = 3;
    case SAFEHEAVEN = 4;
    case PALMPAY = 5;

    public static function getName(int $value): string
    {
        return match ($value) {
            self::MONNIFY->value => 'Monnify',
            self::KORA->value => 'Kora',
            self::BANI->value => 'Boni',
            self::SAFEHEAVEN->value => 'SH',
            self::PALMPAY->value => 'Palmpay',
            default => 'Monnify',
        };
    }
}
