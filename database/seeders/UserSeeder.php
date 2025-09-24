<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $adminPassword = 'password';
        $userPassword = 'password';

        // Admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@aqms.local'],
            [
                'name' => 'System Admin',
                'role' => 'admin',
                // Model has 'password'
                'password' => $adminPassword,
                'email_verified_at' => now(),
            ]
        );

        // Normal user
        $user = User::updateOrCreate(
            ['email' => 'user@aqms.local'],
            [
                'name' => 'Demo User',
                'role' => 'user',
                'password' => $userPassword,
                'email_verified_at' => now(),
            ]
        );

    }
}
