<?php

namespace App\Schedules;

use App\Models\WeatherStatus;
use Illuminate\Support\Facades\DB;
use App\Enums\WeatherStatusEnum;
use App\Events\WeatherStatusBatchCreated;
use App\Helpers\AqiHelper;
use Illuminate\Support\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Log;

class AggregateSensorSchedule
{
    public $coAqi;
    public $pm25Aqi;
    public $overallAqi;
    public function __invoke(): void
    {
        $now = Carbon::now('Asia/Colombo')->startOfMinute();
        $start = $now->copy()->subHour();   // subtract 1 hour
        $end = $now;

        Log::info("Aggregating sensor readings between $start and $end");

        $sensorReadings = DB::table('sensor_readings')
            ->select(
                'device_id',
                DB::raw('AVG(co) as co_avg'),
                DB::raw('AVG(methane) as methane_avg'),
                DB::raw('AVG(sound) as sound_avg'),
                DB::raw('AVG(temperature) as temperature_avg'),
                DB::raw('AVG(humidity) as humidity_avg'),
                DB::raw('AVG(pm2_5) as pm2_5_avg'),
                DB::raw('AVG(multiple_gas) as multiple_gas_avg')
            )
            ->whereBetween('recorded_at', [$start, $end])
            ->groupBy('device_id')
            ->get();

        foreach ($sensorReadings as $reading) {

        }

        if ($sensorReadings->isEmpty()) {
            Log::info('No sensor readings found in window.');
            return;
        }

        $createdIds = [];

        foreach ($sensorReadings as $data) {

            $coAvg = $data->co_avg;
            $pm25Avg = $data->pm2_5_avg;

            $this->coAqi = AqiHelper::calculateCoAqi($coAvg);
            $this->pm25Aqi = AqiHelper::calculatePm25Aqi($pm25Avg);

            $this->overallAqi = max($this->coAqi, $this->pm25Aqi);

            $status = WeatherStatus::create([
                'device_id' => $data->device_id,
                'recorded_at' => $start,

                'co_avg' => $data->co_avg,
                'methane_avg' => $data->methane_avg,
                'sound_avg' => $data->sound_avg,
                'temperature_avg' => $data->temperature_avg,
                'humidity_avg' => $data->humidity_avg,
                'pm2_5_avg' => $data->pm2_5_avg,
                'multiple_gas_avg' => $data->multiple_gas_avg,

                // 'co_status' => self::getStatus($data->co_avg),
                // 'methane_status' => self::getStatus($data->methane_avg),
                // 'sound_status' => self::getStatus($data->sound_avg),
                // 'temperature_status' => self::getStatus($data->temperature_avg),
                // 'humidity_status' => self::getStatus($data->humidity_avg),
                // 'pm2_5_status' => self::getStatus($data->pm2_5_avg),

                'co_status' => AqiHelper::coStatus($data->co_avg),
                'methane_status' => AqiHelper::methaneStatus($data->methane_avg),
                'sound_status' => AqiHelper::soundStatus($data->sound_avg),
                'temperature_status' => AqiHelper::temperatureStatus($data->temperature_avg),
                'humidity_status' => AqiHelper::humidityStatus($data->humidity_avg),
                'pm2_5_status' => AqiHelper::pm25Status($data->pm2_5_avg),
                'multiple_gas_status' => AqiHelper::co2Status($data->multiple_gas_avg),

                'overall_status' => $this->determineOverallStatus($data),
                'reference_data' => ['auto_aggregated' => true],

                'pm2_5_aqi' => $this->pm25Aqi,
                'co_aqi' => $this->coAqi,
                'overall_aqi' => $this->overallAqi,
            ]);

            $createdIds[] = $status->id;
            // dd($createdIds);
        }

        if (!empty($createdIds)) {
            Log::info('Firing WeatherStatusBatchCreated event with IDs: ' . implode(',', $createdIds));
            event(new WeatherStatusBatchCreated($createdIds));

        }

        Log::info('WeatherStatus aggregation completed.');
    }

    private static function determineOverallStatus($data): WeatherStatusEnum
    {
        $statuses = [
            AqiHelper::coStatus($data->co_avg),
            AqiHelper::methaneStatus($data->methane_avg),
            AqiHelper::soundStatus($data->sound_avg),
            AqiHelper::temperatureStatus($data->temperature_avg),
            AqiHelper::humidityStatus($data->humidity_avg),
            AqiHelper::pm25Status($data->pm2_5_avg),
        ];

        if (in_array(WeatherStatusEnum::BAD->value, $statuses)) {
            return WeatherStatusEnum::BAD;
        }

        if (in_array(WeatherStatusEnum::MODERATE->value, $statuses)) {
            return WeatherStatusEnum::MODERATE;
        }

        return WeatherStatusEnum::GOOD;
    }

    // private static function getStatus($value): WeatherStatusEnum
    // {
    //     if ($value < 30)
    //         return WeatherStatusEnum::GOOD;
    //     if ($value < 70)
    //         return WeatherStatusEnum::MODERATE;
    //     return WeatherStatusEnum::BAD;
    // }

    // private static function determineOverallStatus($data): WeatherStatusEnum
    // {
    //     $statuses = [
    //         self::getStatus($data->co_avg),
    //         self::getStatus($data->methane_avg),
    //         self::getStatus($data->sound_avg),
    //         self::getStatus($data->temperature_avg),
    //         self::getStatus($data->humidity_avg),
    //         self::getStatus($data->pm2_5_avg),
    //     ];

    //     return collect($statuses)->contains(WeatherStatusEnum::BAD)
    //         ? WeatherStatusEnum::BAD
    //         : (collect($statuses)->contains(WeatherStatusEnum::MODERATE)
    //             ? WeatherStatusEnum::MODERATE
    //             : WeatherStatusEnum::GOOD);
    // }

    // function calculateCoAqi(float $co): int
    // {
    //     // AQI breakpoints for CO (ppm)
    //     $breakpoints = [
    //         [0.0, 4.4, 0, 50],
    //         [4.5, 9.4, 51, 100],
    //         [9.5, 12.4, 101, 150],
    //         [12.5, 15.4, 151, 200],
    //         [15.5, 30.4, 201, 300],
    //         [30.5, 50.4, 301, 500],
    //     ];

    //     foreach ($breakpoints as [$Clow, $Chigh, $Ilow, $Ihigh]) {
    //         if ($co >= $Clow && $co <= $Chigh) {
    //             return round((($Ihigh - $Ilow) / ($Chigh - $Clow)) * ($co - $Clow) + $Ilow);
    //         }
    //     }

    //     return 500; // Max out if above highest range
    // }

    // function calculatePm25Aqi(float $pm25): int
    // {
    //     // AQI breakpoints for PM2.5 (µg/m³)
    //     $breakpoints = [
    //         [0.0, 12.0, 0, 50],
    //         [12.1, 35.4, 51, 100],
    //         [35.5, 55.4, 101, 150],
    //         [55.5, 150.4, 151, 200],
    //         [150.5, 250.4, 201, 300],
    //         [250.5, 500.4, 301, 500],
    //     ];

    //     foreach ($breakpoints as [$Clow, $Chigh, $Ilow, $Ihigh]) {
    //         if ($pm25 >= $Clow && $pm25 <= $Chigh) {
    //             return round((($Ihigh - $Ilow) / ($Chigh - $Clow)) * ($pm25 - $Clow) + $Ilow);
    //         }
    //     }

    //     return 500;
    // }

    // public function determineOverallStatus($data): WeatherStatusEnum
    // {
    //     $statuses = collect([
    //         AqiHelper::coStatus($data->co_avg),
    //         AqiHelper::methaneStatus($data->methane_avg),
    //         AqiHelper::soundStatus($data->sound_avg),
    //         AqiHelper::temperatureStatus($data->temperature_avg),
    //         AqiHelper::humidityStatus($data->humidity_avg),
    //         AqiHelper::pm25Status($data->pm2_5_avg),
    //     ]);

    //     if ($statuses->containsStrict(WeatherStatusEnum::DANGEROUS->value)) {
    //         return WeatherStatusEnum::DANGEROUS;
    //     }

    //     if ($statuses->containsStrict(WeatherStatusEnum::BAD->value)) {
    //         return WeatherStatusEnum::BAD;
    //     }

    //     if ($statuses->containsStrict(WeatherStatusEnum::MODERATE->value)) {
    //         return WeatherStatusEnum::MODERATE;
    //     }

    //     return WeatherStatusEnum::GOOD;
    // }

}
