<?php

namespace App\Enums;

enum UserType: string
{
    case ADMIN = 'admin';
    case USER = 'user';
    case MERCHANT = 'merchant';
}

enum Role: string
{
    case READ_ONLY = 'read_only';
    case READ_WRITE = 'read_write';
}
enum Status: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
}
