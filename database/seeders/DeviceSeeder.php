<?php

namespace Database\Seeders;

use App\Enums\DeviceStatus;
use App\Models\Device;
use Illuminate\Database\Seeder;

class DeviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $defaultStatus = DeviceStatus::Active ?? null;

        $devices = [
            [
                'code' => 'GPH-001',
                'location_name' => 'Gampaha Town',
                // 7.0897, 79.9925
                'lat' => 7.0897,
                'lng' => 79.9925,
                'ip_address' => '10.0.0.11',
                'status' => $defaultStatus,
            ],
            [
                'code' => 'CMB-001',
                'location_name' => 'Colombo Town',
                // 6.927079, 79.861244
                'lat' => 6.927079,
                'lng' => 79.861244,
                'ip_address' => '10.0.0.12',
                'status' => $defaultStatus,
            ],
            [
                'code' => 'NTB-001',
                'location_name' => 'Nittambuwa',
                // 7.142364, 80.103772
                'lat' => 7.142364,
                'lng' => 80.103772,
                'ip_address' => '10.0.0.13',
                'status' => $defaultStatus,
            ],
            [
                'code' => 'YKL-001',
                'location_name' => 'Yakkala',
                // 7.086415, 80.033511
                'lat' => 7.086415,
                'lng' => 80.033511,
                'ip_address' => '10.0.0.14',
                'status' => $defaultStatus,
            ],
            [
                'code' => 'DG-GPH-001',
                'location_name' => 'DriveGreen – Gampaha (Ja-Ela Rd, Akarawita)',
                // Near No. 111/D, Ja-Ela Road, Akarawita, Gampaha (on the Ja-Ela–Ekala–Gampaha–Yakkala Hwy)
                // 7.093811, 79.903949 is along this corridor; you can refine if you have an exact pin.
                'lat' => 7.093811,
                'lng' => 79.903949,
                'ip_address' => '10.0.0.15',
                'status' => $defaultStatus,
            ],
        ];

        foreach ($devices as $d) {
            Device::updateOrCreate(
                ['code' => $d['code']],
                $d
            );
        }
    }
}
