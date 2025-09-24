<?php

namespace Database\Seeders;

use App\Enums\DeviceStatus;
use App\Enums\WeatherStatusEnum;
use App\Helpers\AqiHelper;
use App\Models\Device;
use App\Models\SensorReading;
use App\Models\WeatherStatus;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WeatherStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    /**
     * Seed hourly WeatherStatus rows (one per device per hour) built from SensorReading.
     * Daily view in the UI will aggregate these by DATE(recorded_at).
     */
    public function run(): void
    {
        // Configuration for each device corresponding to the sensor
        // reading seeder.  These values control the baseline PM2.5,
        // temperature/humidity offsets, CO baseline and sound baseline.
        $deviceConfigs = [
            'GPH-001'    => [
                'base_pm2_5'      => 20.0,
                'temp_offset'     => 0.0,
                'humidity_offset' => 0.0,
                'co_base'         => 1.0,
                'sound_base'      => 62.0,
            ],
            'CMB-001'    => [
                'base_pm2_5'      => 16.9,
                'temp_offset'     => -0.2,
                'humidity_offset' => -2.0,
                'co_base'         => 1.2,
                'sound_base'      => 65.0,
            ],
            'NTB-001'    => [
                'base_pm2_5'      => 19.0,
                'temp_offset'     => 0.1,
                'humidity_offset' => 1.0,
                'co_base'         => 1.1,
                'sound_base'      => 63.0,
            ],
            'YKL-001'    => [
                'base_pm2_5'      => 18.0,
                'temp_offset'     => 0.0,
                'humidity_offset' => 0.0,
                'co_base'         => 1.05,
                'sound_base'      => 64.0,
            ],
            'DG-GPH-001' => [
                'base_pm2_5'      => 21.0,
                'temp_offset'     => 0.2,
                'humidity_offset' => 2.0,
                'co_base'         => 1.3,
                'sound_base'      => 66.0,
            ],
        ];

        // Non‑overlapping date ranges for each device (inclusive)
        $dateRanges = [
            'DG-GPH-001' => ['start' => '2025-08-15', 'end' => '2025-08-19'],
            'YKL-001'    => ['start' => '2025-08-20', 'end' => '2025-08-28'],
            'NTB-001'    => ['start' => '2025-08-29', 'end' => '2025-09-06'],
            'CMB-001'    => ['start' => '2025-09-07', 'end' => '2025-09-15'],
            'GPH-001'    => ['start' => '2025-09-16', 'end' => '2025-09-25'],
        ];

        // Preload devices keyed by code for lookup
        $devices = Device::whereIn('code', array_keys($dateRanges))->get()->keyBy('code');

        foreach ($dateRanges as $code => $range) {
            // Ensure the device exists
            if (!isset($devices[$code])) {
                continue;
            }
            $device = $devices[$code];
            $config = $deviceConfigs[$code];

            $startDate = Carbon::parse($range['start'])->startOfDay();
            $endDate   = Carbon::parse($range['end'])->startOfDay();

            // Iterate over each day in the device's assigned range
            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                // Generate eight hourly windows from 08:00 to 15:00
                for ($hour = 0; $hour < 8; $hour++) {
                    // Arrays to accumulate 10 readings for this hour
                    $temps = [];
                    $hums  = [];
                    $pm25s = [];
                    $cos   = [];
                    $methanes = [];
                    $multiGas  = [];
                    $sounds = [];

                    // Each hour consists of 10 samples taken every 6 minutes
                    for ($i = 0; $i < 10; $i++) {
                        // Fraction of the 8‑hour day used to vary values smoothly
                        $fraction = ($hour + $i / 10) / 8;
                        // Temperature and humidity follow a diurnal curve
                        if ($hour < 4) {
                            // Morning to mid‑day: temperatures rise, humidity falls
                            $temp    = (26 + $config['temp_offset']) + ((29 + $config['temp_offset']) - (26 + $config['temp_offset'])) * ($fraction * 2);
                            $humidity = (80 + $config['humidity_offset']) - ((80 + $config['humidity_offset']) - (70 + $config['humidity_offset'])) * ($fraction * 2);
                        } else {
                            // Afternoon: temperatures fall, humidity rises
                            $temp    = (29 + $config['temp_offset']) - ((29 + $config['temp_offset']) - (27 + $config['temp_offset'])) * (($fraction * 2) - 1);
                            $humidity = (70 + $config['humidity_offset']) + ((75 + $config['humidity_offset']) - (70 + $config['humidity_offset'])) * (($fraction * 2) - 1);
                        }
                        // PM2.5, CO and sound oscillate gently around their baselines
                        $pm25 = $config['base_pm2_5'] + 1.5 * sin(2 * M_PI * $fraction);
                        $co   = $config['co_base'] + 0.2 * sin(2 * M_PI * $fraction);
                        $methane = 1.8;
                        $multi   = 0.5;
                        $sound   = $config['sound_base'] + 5 * sin(2 * M_PI * $fraction);

                        $temps[]     = $temp;
                        $hums[]      = $humidity;
                        $pm25s[]     = $pm25;
                        $cos[]       = $co;
                        $methanes[]  = $methane;
                        $multiGas[]  = $multi;
                        $sounds[]    = $sound;
                    }

                    // Calculate averages for the hour
                    $temperatureAvg  = array_sum($temps) / count($temps);
                    $humidityAvg     = array_sum($hums) / count($hums);
                    $pm25Avg         = array_sum($pm25s) / count($pm25s);
                    $coAvg           = array_sum($cos) / count($cos);
                    $methaneAvg      = array_sum($methanes) / count($methanes);
                    $multiGasAvg     = array_sum($multiGas) / count($multiGas);
                    $soundAvg        = array_sum($sounds) / count($sounds);

                    // Derive individual statuses using the AqiHelper
                    $tempStatus    = AqiHelper::temperatureStatus($temperatureAvg);
                    $humStatus     = AqiHelper::humidityStatus($humidityAvg);
                    $coStatus      = AqiHelper::coStatus($coAvg);
                    $methaneStatus = AqiHelper::methaneStatus($methaneAvg);
                    $multiStatus   = AqiHelper::co2Status($multiGasAvg);
                    $pm25Status    = AqiHelper::pm25Status($pm25Avg);
                    $soundStatus   = AqiHelper::soundStatus($soundAvg);

                    // Determine overall status: BAD overrides MODERATE and GOOD
                    $statusValues = [
                        $coStatus,
                        $methaneStatus,
                        $soundStatus,
                        $tempStatus,
                        $humStatus,
                        $pm25Status,
                    ];
                    if (in_array(WeatherStatusEnum::BAD->value, $statusValues, true)) {
                        $overallStatus = WeatherStatusEnum::BAD;
                    } elseif (in_array(WeatherStatusEnum::MODERATE->value, $statusValues, true)) {
                        $overallStatus = WeatherStatusEnum::MODERATE;
                    } else {
                        $overallStatus = WeatherStatusEnum::GOOD;
                    }

                    // Calculate AQI values for PM2.5 and CO
                    $pm25Aqi  = AqiHelper::calculatePm25Aqi($pm25Avg);
                    $coAqi    = AqiHelper::calculateCoAqi($coAvg);
                    $overallAqi = max($pm25Aqi, $coAqi);

                    // Recorded time is the start of the hour (e.g. 08:00, 09:00, ...)
                    $recordedAt = $date->copy()->setTime(8 + $hour, 0, 0);

                    // Insert or update the weather status record
                    WeatherStatus::updateOrCreate(
                        [
                            'device_id'   => $device->id,
                            'recorded_at' => $recordedAt,
                        ],
                        [
                            'device_id'         => $device->id,
                            'recorded_at'       => $recordedAt,
                            'temperature_avg'   => round($temperatureAvg, 2),
                            'humidity_avg'      => round($humidityAvg, 2),
                            'pm2_5_avg'         => round($pm25Avg, 2),
                            'co_avg'            => round($coAvg, 3),
                            'methane_avg'       => round($methaneAvg, 2),
                            'sound_avg'         => round($soundAvg, 2),
                            'multiple_gas_avg'  => round($multiGasAvg, 3),
                            'temperature_status'=> $tempStatus,
                            'humidity_status'   => $humStatus,
                            'pm2_5_status'      => $pm25Status,
                            'co_status'         => $coStatus,
                            'methane_status'    => $methaneStatus,
                            'sound_status'      => $soundStatus,
                            'multiple_gas_status'=> $multiStatus,
                            'overall_status'    => $overallStatus,
                            'pm2_5_aqi'         => $pm25Aqi,
                            'co_aqi'            => $coAqi,
                            'overall_aqi'       => $overallAqi,
                            'reference_data'    => ['auto_aggregated' => true],
                        ]
                    );
                }
            }
        }
    }
}
