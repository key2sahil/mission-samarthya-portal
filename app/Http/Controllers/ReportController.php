<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRequest;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Batch;
use App\Models\Center;
use App\Models\Participant;
use App\Services\AuditService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function index()
    {
        $centers = Center::where('is_deleted', 0)->orderBy('center_name')->get();
        $batches = Batch::where('is_deleted', 0)->orderBy('batch_name')->get();
        $modules = AuditLog::distinct()->pluck('module')->filter()->sort()->values();

        return view('reports.index', compact('centers', 'batches', 'modules'));
    }

    public function exportAttendance(Request $request)
    {
        $request->validate([
            'date_from' => ['nullable', 'date', $request->filled('date_to') ? 'before_or_equal:date_to' : ''],
            'date_to'   => ['nullable', 'date', $request->filled('date_from') ? 'after_or_equal:date_from' : ''],
        ], [
            'date_from.before_or_equal' => 'From Date cannot be higher than the selected To Date.',
            'date_to.after_or_equal'    => 'To Date cannot be lower than the selected From Date.',
        ]);

        $query = Attendance::with(['batch.center', 'batch.course', 'timetable']);

        if ($request->filled('center_id')) {
            $query->whereHas('batch', function($q) use ($request) {
                $q->where('center_id', $request->center_id);
            });
        }
        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('attendance_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('attendance_date', '<=', $request->date_to);
        }

        $records = $query->latest('attendance_date')->get();

        AuditService::log('Reports', 'Export', 'Exported Attendance Report', null, 'Report');

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=attendance_report_" . date('Ymd_His') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Date', 'Center', 'Batch', 'Course', 'Topic', 'Present', 'Absent'];

        $callback = function() use($records, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($records as $row) {
                fputcsv($file, [
                    Carbon::parse($row->attendance_date)->format('Y-m-d'),
                    $row->batch->center->center_name ?? 'N/A',
                    $row->batch->batch_name ?? 'N/A',
                    $row->batch->course->course_name ?? 'N/A',
                    $row->timetable->topic_details ?? 'N/A',
                    $row->present_count,
                    $row->absent_count,
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function exportParticipants(Request $request)
    {
        $query = Participant::with(['center', 'enrollments.batch']);

        if ($request->filled('center_id')) {
            $query->where('center_id', $request->center_id);
        }
        if ($request->filled('status')) {
            $statusVal = $request->status === 'Pending' ? 'Submitted' : $request->status;
            $query->where('registration_status', $statusVal);
        }
        
        $records = $query->latest()->get();

        AuditService::log('Reports', 'Export', 'Exported Participant Report', null, 'Report');

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=participant_report_" . date('Ymd_His') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Name', 'Mobile', 'Aadhaar', 'Gender', 'Category', 'Center', 'Status', 'Registered On'];

        $callback = function() use($records, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($records as $row) {
                fputcsv($file, [
                    $row->name,
                    $row->mobile_number,
                    'XXXX-XXXX-' . substr($row->aadhaar_number, -4),
                    $row->gender,
                    $row->category,
                    $row->center->center_name ?? 'N/A',
                    $row->registration_status,
                    $row->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function exportApprovals(Request $request)
    {
        $query = ApprovalRequest::with(['center', 'participant', 'timetable.batch']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('center_id')) {
            $query->where('center_id', $request->center_id);
        }
        
        $records = $query->latest()->get();

        AuditService::log('Reports', 'Export', 'Exported Approvals Report', null, 'Report');

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=approvals_report_" . date('Ymd_His') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'Type', 'Center', 'Status', 'Submitted On', 'Remarks'];

        $callback = function() use($records, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($records as $row) {
                fputcsv($file, [
                    $row->id,
                    $row->type,
                    $row->center->center_name ?? 'N/A',
                    $row->status,
                    $row->created_at->format('Y-m-d H:i:s'),
                    $row->remarks ?? '',
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function exportAudit(Request $request)
    {
        $request->validate([
            'date_from' => ['nullable', 'date', $request->filled('date_to') ? 'before_or_equal:date_to' : ''],
            'date_to'   => ['nullable', 'date', $request->filled('date_from') ? 'after_or_equal:date_from' : ''],
        ], [
            'date_from.before_or_equal' => 'From Date cannot be higher than the selected To Date.',
            'date_to.after_or_equal'    => 'To Date cannot be lower than the selected From Date.',
        ]);

        $query = AuditLog::with('user');

        if ($request->filled('module')) {
            $moduleVal = $request->module === 'Auth' ? 'Authentication' : $request->module;
            $query->where('module', $moduleVal);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $records = $query->latest()->get();

        AuditService::log('Reports', 'Export', 'Exported Audit Trail Report', null, 'Report');

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=audit_report_" . date('Ymd_His') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Timestamp', 'User', 'Role', 'Module', 'Action', 'Description', 'IP Address'];

        $callback = function() use($records, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($records as $row) {
                fputcsv($file, [
                    $row->created_at->format('Y-m-d H:i:s'),
                    $row->user->name ?? $row->user_name ?? 'System',
                    $row->user ? $row->user->getRoleLabel() : ($row->user_role ?? 'System'),
                    $row->module,
                    $row->action,
                    $row->description,
                    $row->ip_address,
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
