<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Center;
use App\Models\Course;
use App\Models\Notification;
use App\Models\User;
use App\Models\ApprovalRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isDistrictAdmin()) {
            return $this->adminDashboard();
        }

        return $this->coordinatorDashboard();
    }

    private function adminDashboard()
    {
        $stats = [
            'total_centers'         => Center::where('is_deleted', 0)->count(),
            'active_centers'        => Center::where('is_deleted', 0)->where('status', 'active')->count(),
            'total_admins'          => User::where('role', 'district_admin')->where('is_deleted', 0)->count(),
            'active_coordinators'   => User::where('role', 'center_coordinator')->where('status', 'active')->where('is_deleted', 0)->count(),
            'total_courses'         => Course::where('is_deleted', 0)->count(),
            'active_batches'        => Batch::where('is_deleted', 0)->where('status', 'active')->count(),
            'batches_due'           => Batch::where('is_deleted', 0)->where('status', 'due_for_completion')->count(),
            'pending_approvals'     => ApprovalRequest::where('status', 'Pending')->count(),
        ];

        $recentNotifications = Notification::where('user_id', auth()->id())
            ->where('is_deleted', 0)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $batchesDue = Batch::with(['center', 'course'])
            ->where('is_deleted', 0)
            ->where('status', 'due_for_completion')
            ->orderByDesc('end_date')
            ->limit(5)
            ->get();

        return view('dashboard.admin', compact('stats', 'recentNotifications', 'batchesDue'));
    }

    private function coordinatorDashboard()
    {
        $user = auth()->user();
        $center = $user->center;

        $stats = [
            'active_batches'    => $center ? Batch::where('center_id', $center->id)->where('status', 'active')->where('is_deleted', 0)->count() : 0,
            'batches_due'       => $center ? Batch::where('center_id', $center->id)->where('status', 'due_for_completion')->where('is_deleted', 0)->count() : 0,
            'total_batches'     => $center ? Batch::where('center_id', $center->id)->where('is_deleted', 0)->count() : 0,
            'completed_batches' => $center ? Batch::where('center_id', $center->id)->where('status', 'completed')->where('is_deleted', 0)->count() : 0,
        ];

        $recentNotifications = Notification::where('user_id', $user->id)
            ->where('is_deleted', 0)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $myBatches = $center ? Batch::with('course')
            ->where('center_id', $center->id)
            ->where('is_deleted', 0)
            ->whereIn('status', ['active', 'due_for_completion'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get() : collect();

        return view('dashboard.coordinator', compact('stats', 'recentNotifications', 'myBatches', 'center'));
    }
}
