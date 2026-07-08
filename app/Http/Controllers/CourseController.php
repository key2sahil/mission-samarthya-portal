<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Services\CourseService;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function __construct(protected CourseService $courseService) {}

    public function index(Request $request)
    {
        $query = Course::where('is_deleted', 0)->orderBy('course_name');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('course_name', 'like', "%{$request->search}%");
        }

        $courses = $query->paginate(20)->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(CourseRequest $request)
    {
        $course = $this->courseService->create($request->validated());

        return redirect()->route('courses.index')
            ->with('success', "Course '{$course->course_name}' created successfully.");
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(CourseRequest $request, Course $course)
    {
        $this->courseService->update($course, $request->validated());

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function activate(Course $course)
    {
        $this->courseService->activate($course);
        return back()->with('success', "Course '{$course->course_name}' activated.");
    }

    public function deactivate(Course $course)
    {
        $this->courseService->deactivate($course);
        return back()->with('success', "Course '{$course->course_name}' deactivated.");
    }
}
