<?php

namespace App\Enums;

use App\Enums\Traits\EnumToArray;

enum KycType: String
{
    use EnumToArray;
    case BVN = 'bvn';
    case NIN = 'nin';
}
