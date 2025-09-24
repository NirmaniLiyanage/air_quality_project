<?php

namespace App\Enums;

enum WeatherStatusEnum : int
{
    case GOOD = 1;
    Case MODERATE = 2;
    case BAD = 3;
    case DANGEROUS = 4;

    public function toString(): string
    {
        return match ($this) {
            self::GOOD => 'Good',
            self::MODERATE => 'Moderate',
            self::BAD => 'Bad',
            self::DANGEROUS => 'Dangerous',
        };
    }
}
