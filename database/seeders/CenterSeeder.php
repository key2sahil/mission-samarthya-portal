<?php

namespace Database\Seeders;

use App\Models\Center;
use Illuminate\Database\Seeder;

class CenterSeeder extends Seeder
{
    public function run(): void
    {
        Center::firstOrCreate(
            ['center_code' => 'BAR001'],
            [
                'center_name' => 'Samarthya Kendra Kishanganj',
                'government_building_name' => 'Swami Vivekanand Government Model School (SVGMS)',
                'address' => 'NH-27, Teja Ji Ka Danda, Kishanganj, Baran, Rajasthan - 325216',
                'village' => 'Kishanganj',
                'block' => 'Kishanganj',
                'district' => 'Baran',
                'is_active' => true,
            ]
        );
        
        $this->command->info('✓ Samarthya Kendra Kishanganj center created.');
    }
}
