<?php

namespace App\Enums;

use App\Enums\Traits\EnumToArray;

enum UserType: string
{
    use EnumToArray;
    
    case ADMIN = 'admin';
    case USER = 'user';
    case MERCHANT = 'merchant';
}
