<?php

namespace App\Enums;

enum DeviceStatus: int
{
    case Active = 1;
    case Inactive = 2;
    case Maintenance = 3;

    public function toString(): string
    {
        return match($this) {
            self::Active => 'Active',
            self::Inactive => 'Inactive',
            self::Maintenance => 'Maintenance',
        };
    }
}
