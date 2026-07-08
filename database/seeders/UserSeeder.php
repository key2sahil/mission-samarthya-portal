<?php

namespace Database\Seeders;

use App\Models\User;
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

        $this->command->info('✓ Default District Admin created — username: admin, password: Admin@1234');
    }
}
