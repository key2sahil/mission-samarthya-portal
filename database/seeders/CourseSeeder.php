<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['course_name' => 'Spoken English',          'description' => 'Improve spoken English communication skills for competitive examinations and career growth.'],
            ['course_name' => 'General Knowledge',        'description' => 'Comprehensive general knowledge and current affairs for competitive examination preparation.'],
            ['course_name' => 'Reasoning & Mental Ability', 'description' => 'Logical reasoning and mental ability skills for government examinations.'],
            ['course_name' => 'Basic Computer Skills',   'description' => 'Fundamental computer skills including MS Office, Internet, and basic digital literacy.'],
        ];

        foreach ($courses as $course) {
            Course::firstOrCreate(
                ['course_name' => $course['course_name']],
                array_merge($course, ['status' => 'active'])
            );
        }

        $this->command->info('✓ 4 Course Masters seeded successfully.');
    }
}
