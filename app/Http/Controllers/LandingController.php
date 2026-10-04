<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Center;
use App\Models\Course;
use App\Models\Participant;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Landing Homepage
     */
    public function index()
    {
        // Safe aggregate statistics from live database
        $stats = [
            'centers_count'      => Center::where('status', 'active')->where('is_deleted', 0)->count(),
            'courses_count'      => Course::where('status', 'active')->where('is_deleted', 0)->count(),
            'batches_count'      => Batch::where('status', 'active')->where('is_deleted', 0)->count(),
            'participants_count' => Participant::count(),
        ];

        // Active courses for showcase
        $featuredCourses = Course::where('status', 'active')
            ->where('is_deleted', 0)
            ->withCount(['batches' => function ($query) {
                $query->where('status', 'active')->where('is_deleted', 0);
            }])
            ->take(4)
            ->get();

        // Sample active centers for showcase
        $featuredCenters = Center::where('status', 'active')
            ->where('is_deleted', 0)
            ->with(['activeBatches.course'])
            ->take(3)
            ->get();

        return view('landing.home', compact('stats', 'featuredCourses', 'featuredCenters'));
    }

    /**
     * About Mission Samarthya
     */
    public function about()
    {
        return view('landing.about');
    }

    /**
     * Samarthya Centers Directory
     */
    public function centers(Request $request)
    {
        $query = Center::where('status', 'active')
            ->where('is_deleted', 0)
            ->with(['activeBatches.course']);

        // Filter by block
        if ($request->filled('block')) {
            $query->where('block', $request->block);
        }

        // Search by keyword
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('center_name', 'like', "%{$search}%")
                  ->orWhere('village', 'like', "%{$search}%")
                  ->orWhere('center_code', 'like', "%{$search}%");
            });
        }

        $centers = $query->orderBy('center_name')->paginate(9)->withQueryString();

        // Distinct blocks for filter dropdown
        $blocks = Center::where('status', 'active')
            ->where('is_deleted', 0)
            ->whereNotNull('block')
            ->distinct()
            ->pluck('block')
            ->sort()
            ->values();

        return view('landing.centers.index', compact('centers', 'blocks'));
    }

    /**
     * Center Detail Page (Public consumption only)
     */
    public function centerDetail($center_code)
    {
        $center = Center::where('center_code', $center_code)
            ->where('status', 'active')
            ->where('is_deleted', 0)
            ->with(['activeBatches.course'])
            ->firstOrFail();

        // Unique courses running in active batches at this center
        $courses = $center->activeBatches
            ->pluck('course')
            ->filter()
            ->unique('id');

        return view('landing.centers.show', compact('center', 'courses'));
    }

    /**
     * Courses Directory
     */
    public function courses()
    {
        $courses = Course::where('status', 'active')
            ->where('is_deleted', 0)
            ->withCount(['batches' => function ($query) {
                $query->where('status', 'active')->where('is_deleted', 0);
            }])
            ->get();

        return view('landing.courses.index', compact('courses'));
    }

    /**
     * Course Detail Page
     */
    public function courseDetail(Course $course)
    {
        if ($course->status !== 'active' || $course->is_deleted) {
            abort(404);
        }

        // Centers offering this course
        $batches = Batch::where('course_id', $course->id)
            ->where('status', 'active')
            ->where('is_deleted', 0)
            ->with('center')
            ->get();

        $centers = $batches->pluck('center')->filter()->unique('id');

        return view('landing.courses.show', compact('course', 'centers', 'batches'));
    }

    /**
     * How It Works
     */
    public function howItWorks()
    {
        return view('landing.how-it-works');
    }

    /**
     * Activities & Workshops
     */
    public function activities()
    {
        return view('landing.activities');
    }

    /**
     * Announcements
     */
    public function announcements()
    {
        return view('landing.announcements');
    }

    /**
     * Contact & Administration Information
     */
    public function contact()
    {
        return view('landing.contact');
    }
}
