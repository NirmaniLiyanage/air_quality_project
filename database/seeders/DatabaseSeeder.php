<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'), // or env('SEED_USER_PASSWORD')
                'email_verified_at' => now(),
            ]
        );

        // 2) Seed in logical order
        $this->call([
            DeviceSeeder::class,
            SensorReadingSeeder::class,
            WeatherStatusSeeder::class,
        ]);
    }
}
