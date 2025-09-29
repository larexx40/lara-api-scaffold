<?php

namespace App\Enums;

use App\Enums\Traits\EnumToArray;

enum OtpReason: String
{
    use EnumToArray;

    // registration', 'password_reset', 'two_factor', 'other', 'bvn_verification
    case REGISTRATION = 'registration';
    case PASSWORD_RESET = 'password_reset';
    case TWO_FACTOR = 'two_factor';
    case OTHER = 'other';
    case BVN_VERIFICATION = 'bvn_verification';
    case PHONE_VERIFICATION = 'phone_verification';
    case INTERNAL_AUDIT = 'internal_audit'; // example: don't expose

    /**
     * Reasons safe to expose in error messages.
     */
    public static function publicValues(): array
    {
        return [
            self::REGISTRATION->value,
            self::PASSWORD_RESET->value,
            self::PHONE_VERIFICATION->value,
            // skip INTERNAL_AUDIT intentionally
        ];
    }
}
