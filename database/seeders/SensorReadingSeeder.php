<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\SensorReading;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SensorReadingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $deviceConfigs = [
            'DG-GPH-001' => [
                'base_pm2_5' => 21.0,
                'temp_offset' => 0.2,
                'humidity_offset' => 2.0,
                'co_base' => 1.3,
                'sound_base' => 66.0,
            ],
            'YKL-001' => [
                'base_pm2_5' => 18.0,
                'temp_offset' => 0.0,
                'humidity_offset' => 0.0,
                'co_base' => 1.05,
                'sound_base' => 64.0,
            ],
            'NTB-001' => [
                'base_pm2_5' => 19.0,
                'temp_offset' => 0.1,
                'humidity_offset' => 1.0,
                'co_base' => 1.1,
                'sound_base' => 63.0,
            ],
            'CMB-001' => [
                'base_pm2_5' => 16.9,
                'temp_offset' => -0.2,
                'humidity_offset' => -2.0,
                'co_base' => 1.2,
                'sound_base' => 65.0,
            ],
            'GPH-001' => [
                'base_pm2_5' => 20.0,
                'temp_offset' => 0.0,
                'humidity_offset' => 0.0,
                'co_base' => 1.0,
                'sound_base' => 62.0,
            ],
        ];


        $dateRanges = [
            'DG-GPH-001' => ['start' => '2025-08-15', 'end' => '2025-08-19'],
            'YKL-001' => ['start' => '2025-08-20', 'end' => '2025-08-28'],
            'NTB-001' => ['start' => '2025-08-29', 'end' => '2025-09-06'],
            'CMB-001' => ['start' => '2025-09-07', 'end' => '2025-09-15'],
            'GPH-001' => ['start' => '2025-09-16', 'end' => '2025-09-25'],
        ];

        $hours = 8;
        $rowsPerHour = 10;

        foreach ($dateRanges as $code => $range) {
            $device = Device::where('code', $code)->first();
            if (!$device) {
                continue;
            }

            $startDate = Carbon::parse($range['start'], 'Asia/Colombo');
            $endDate = Carbon::parse($range['end'], 'Asia/Colombo');


            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {

                $baseTime = $date->copy()->setTime(8, 0, 0);

                for ($h = 0; $h < $hours; $h++) {
                    for ($i = 0; $i < $rowsPerHour; $i++) {

                        $timestamp = $baseTime->copy()->addHours($h)->addMinutes($i * 6);


                        $fraction = ($h + $i / $rowsPerHour) / $hours;


                        if ($h < $hours / 2) {

                            $temp = (26 + $deviceConfigs[$code]['temp_offset'])
                                + (29 + $deviceConfigs[$code]['temp_offset'] - (26 + $deviceConfigs[$code]['temp_offset']))
                                * ($fraction * 2);
                            $humidity = (80 + $deviceConfigs[$code]['humidity_offset'])
                                - ((80 + $deviceConfigs[$code]['humidity_offset']) - (70 + $deviceConfigs[$code]['humidity_offset']))
                                * ($fraction * 2);
                        } else {

                            $temp = (29 + $deviceConfigs[$code]['temp_offset'])
                                - ((29 + $deviceConfigs[$code]['temp_offset']) - (27 + $deviceConfigs[$code]['temp_offset']))
                                * ($fraction * 2 - 1);
                            $humidity = (70 + $deviceConfigs[$code]['humidity_offset'])
                                + ((75 + $deviceConfigs[$code]['humidity_offset']) - (70 + $deviceConfigs[$code]['humidity_offset']))
                                * ($fraction * 2 - 1);
                        }


                        $pm2_5 = $deviceConfigs[$code]['base_pm2_5']
                            + 1.5 * sin(2 * M_PI * $fraction);


                        $co = $deviceConfigs[$code]['co_base']
                            + 0.2 * sin(2 * M_PI * $fraction);


                        $methane = 1.8;
                        $multipleGas = 0.5;


                        $sound = $deviceConfigs[$code]['sound_base']
                            + 5 * sin(2 * M_PI * $fraction);

                        DB::table('sensor_readings')->insert([
                            'device_id' => $device->id,
                            'temperature' => round($temp, 1),
                            'humidity' => round($humidity, 1),
                            'pm2_5' => round($pm2_5, 1),
                            'co' => round($co, 2),
                            'methane' => round($methane, 2),
                            'multiple_gas' => round($multipleGas, 2),
                            'sound' => round($sound, 1),
                            'recorded_at' => $timestamp,
                            'created_at' => $timestamp,
                            'updated_at' => $timestamp,
                        ]);
                    }
                }
            }
        }
    }
}


