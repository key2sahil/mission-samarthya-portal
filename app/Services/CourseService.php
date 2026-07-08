<?php

namespace App\Services;

use App\Models\Course;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;

class CourseService
{
    public function create(array $data): Course
    {
        return DB::transaction(function () use ($data) {
            $course = Course::create([
                'course_name' => $data['course_name'],
                'description' => $data['description'] ?? null,
                'status'      => 'active',
            ]);

            AuditService::log(
                'Course Management',
                'Course Created',
                "Created course master '{$course->course_name}'",
                $course->id,
                'Course'
            );

            return $course;
        });
    }

    public function update(Course $course, array $data): Course
    {
        return DB::transaction(function () use ($course, $data) {
            $course->update([
                'course_name' => $data['course_name'],
                'description' => $data['description'] ?? null,
            ]);

            AuditService::log(
                'Course Management',
                'Course Updated',
                "Updated course '{$course->course_name}'",
                $course->id,
                'Course'
            );

            return $course->fresh();
        });
    }

    public function activate(Course $course): void
    {
        $course->update(['status' => 'active']);
        AuditService::log('Course Management', 'Course Activated', "Activated course '{$course->course_name}'", $course->id, 'Course');
    }

    public function deactivate(Course $course): void
    {
        $course->update(['status' => 'inactive']);
        AuditService::log('Course Management', 'Course Deactivated', "Deactivated course '{$course->course_name}'", $course->id, 'Course');
    }
}
