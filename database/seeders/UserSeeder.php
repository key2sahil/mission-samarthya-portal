<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Center;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Default District Admin
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name'                 => 'District Admin',
                'username'             => 'admin',
                'email'                => 'admin@missionsamarthya.gov.in',
                'mobile'               => null,
                'password'             => Hash::make('Admin@1234'),
                'role'                 => 'district_admin',
                'status'               => 'active',
                'must_change_password' => true,
                'profile_completed'    => true,
            ]
        );

        $center = Center::where('center_code', 'BAR001')->first();
        
        if ($center) {
            User::firstOrCreate(
                ['username' => 'bar001'],
                [
                    'name'                 => 'SVGMS Coordinator',
                    'username'             => 'bar001',
                    'email'                => 'svgmsadmin@example.com',
                    'mobile'               => '9999999991',
                    'password'             => Hash::make('Test@1234'),
                    'role'                 => 'center_coordinator',
                    'center_id'            => $center->id,
                    'status'               => 'active',
                    'must_change_password' => true,
                    'profile_completed'    => false,
                ]
            );
        }

        $this->command->info('✓ Default District Admin and Center Coordinator created.');
    }
}
