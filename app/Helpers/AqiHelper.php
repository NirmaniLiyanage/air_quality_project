<?php

namespace App\Helpers;

use App\Enums\WeatherStatusEnum;

class AqiHelper
{
    public static function calculateCoAqi(float $co): int
    {

        $breakpoints = [
            [0.0, 2.576, 0, 50],
            [2.5761, 5.152, 51, 100],
            [5.1521, 10.305, 101, 150],
            [10.3051, 17.175, 151, 200],
            [17.1751, 34.350, 201, 300],
            [34.3501, 57.250, 301, 500],
        ];

        foreach ($breakpoints as [$Clow, $Chigh, $Ilow, $Ihigh]) {
            if ($co >= $Clow && $co <= $Chigh) {
                
                return (int) round((($Ihigh - $Ilow) / ($Chigh - $Clow)) * ($co - $Clow) + $Ilow);
            }
        }

        // For concentrations above 57.25 mg/m³ (≈50 000 ppb), cap the AQI at 500
        return 500;
    }

    public static function calculatePm25Aqi(float $pm25): int
    {
        // Sri Lanka AQI breakpoints for PM2.5 (µg/m³ → AQI)
        $breakpoints = [
            [0.0, 25.24, 0, 50],
            [25.25, 50.24, 51, 100],
            [50.25, 75.74, 101, 150],
            [75.75, 150.49, 151, 200],
            [150.50, 250.37, 201, 300],
            [250.38, 400.37, 301, 500],
        ];

        foreach ($breakpoints as [$Clow, $Chigh, $Ilow, $Ihigh]) {
            if ($pm25 >= $Clow && $pm25 <= $Chigh) {
                return (int) round((($Ihigh - $Ilow) / ($Chigh - $Clow)) * ($pm25 - $Clow) + $Ilow);
            }
        }

        return 500;
    }

    public static function temperatureStatus(float $temperature): string
    {
        if ($temperature < 18 || $temperature > 32) {
            return WeatherStatusEnum::BAD->value;
        }

        if ($temperature >= 18 && $temperature <= 30) {
            return WeatherStatusEnum::GOOD->value;
        }

        return WeatherStatusEnum::MODERATE->value;
    }

    public static function humidityStatus(float $humidity): string
    {
        if ($humidity >= 30 && $humidity <= 60) {
            return WeatherStatusEnum::GOOD->value;
        }

        if (($humidity >= 20 && $humidity < 30) || ($humidity > 60 && $humidity <= 70)) {
            return WeatherStatusEnum::MODERATE->value;
        }

        return WeatherStatusEnum::BAD->value;
    }

    public static function coStatus(float $co): string
    {
        if ($co >= 0 || $co <= 9) {
            return WeatherStatusEnum::GOOD->value;
        }

        if ($co > 9 || $co <= 35) {
            return WeatherStatusEnum::MODERATE->value;
        }

        return WeatherStatusEnum::BAD->value;
    }

    public static function methaneStatus(float $ch4): string
    {
        if ($ch4 >= 0 || $ch4 <= 1000) {
            return WeatherStatusEnum::GOOD->value;
        }

        if ($ch4 > 1000 || $ch4 <= 5000) {
            return WeatherStatusEnum::MODERATE->value;
        }

        return WeatherStatusEnum::BAD->value;
    }

    public static function co2Status(int $analogValue): string
    {
        if ($analogValue >= 0 || $analogValue <= 200) {
            return WeatherStatusEnum::GOOD->value;
        }

        if ($analogValue > 200 || $analogValue <= 300) {
            return WeatherStatusEnum::MODERATE->value;
        }

        return WeatherStatusEnum::BAD->value;
    }

    public static function pm25Status(float $pm25): string
    {
        if ($pm25 >= 0 || $pm25 <= 12) {
            return WeatherStatusEnum::GOOD->value;
        }

        if ($pm25 > 12 || $pm25 <= 35) {
            return WeatherStatusEnum::MODERATE->value;
        }

        return WeatherStatusEnum::BAD->value;
    }

    public static function soundStatus(float $adc): string
    {
        if ($adc >= 0 || $adc <= 500) {
            return WeatherStatusEnum::GOOD->value;
        }

        if ($adc > 500 || $adc <= 2000) {
            return WeatherStatusEnum::MODERATE->value;
        }

        return WeatherStatusEnum::BAD->value;
    }

}
