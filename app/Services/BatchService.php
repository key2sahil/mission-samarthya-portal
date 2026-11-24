<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Center;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;

class BatchService
{
    public function create(array $data, int $centerId): Batch
    {
        return DB::transaction(function () use ($data, $centerId) {
            $batch = Batch::create([
                'center_id'  => $centerId,
                'course_id'  => $data['course_id'],
                'batch_name' => $data['batch_name'],
                'start_date' => $data['start_date'],
                'end_date'   => $data['end_date'],
                'capacity'   => Batch::getMaxCapacity(),
                'status'     => 'draft',
            ]);

            AuditService::log(
                'Batch Management',
                'Batch Created',
                "Created batch '{$batch->batch_name}' under course '{$batch->course->course_name}'",
                $batch->id,
                'Batch'
            );

            return $batch;
        });
    }

    public function update(Batch $batch, array $data): Batch
    {
        return DB::transaction(function () use ($batch, $data) {
            $batch->update([
                'course_id'  => $data['course_id'],
                'batch_name' => $data['batch_name'],
                'start_date' => $data['start_date'],
                'end_date'   => $data['end_date'],
                // capacity is never editable
            ]);

            AuditService::log(
                'Batch Management',
                'Batch Updated',
                "Updated batch '{$batch->batch_name}'",
                $batch->id,
                'Batch'
            );

            return $batch->fresh();
        });
    }

    public function activate(Batch $batch): void
    {
        DB::transaction(function () use ($batch) {
            $batch->update(['status' => 'active']);

            AuditService::log(
                'Batch Management',
                'Batch Activated',
                "Activated batch '{$batch->batch_name}'",
                $batch->id,
                'Batch'
            );
        });
    }

    public function markDueForCompletion(Batch $batch): void
    {
        DB::transaction(function () use ($batch) {
            $batch->update(['status' => 'due_for_completion']);

            // Notify the coordinator of the center
            $center = Center::find($batch->center_id);
            if ($center && $center->coordinator_id) {
                NotificationService::send(
                    $center->coordinator_id,
                    'Batch Due for Completion',
                    "Batch '{$batch->batch_name}' has reached its end date and is due for completion. Please review and confirm.",
                    'warning',
                    'batches',
                    $batch->id
                );
            }

            AuditService::log(
                'Batch Management',
                'Batch Marked Due for Completion',
                "Batch '{$batch->batch_name}' marked as due for completion",
                $batch->id,
                'Batch'
            );
        });
    }

    public function complete(Batch $batch): void
    {
        DB::transaction(function () use ($batch) {
            $batch->update(['status' => 'completed']);

            // Sync Academic History: Move enrollments to Completed
            \App\Models\Enrollment::where('batch_id', $batch->id)
                ->whereIn('status', ['Enrolled', 'Ongoing'])
                ->update(['status' => 'Completed']);

            AuditService::log(
                'Batch Management',
                'Batch Completed',
                "Coordinator confirmed completion of batch '{$batch->batch_name}' and participants were moved to Completed status.",
                $batch->id,
                'Batch'
            );
        });
    }

    public function softDelete(Batch $batch): void
    {
        $batch->softDelete();

        AuditService::log(
            'Batch Management',
            'Batch Deleted',
            "Soft-deleted batch '{$batch->batch_name}'",
            $batch->id,
            'Batch'
        );
    }

    public function permanentDelete(Batch $batch): void
    {
        DB::transaction(function () use ($batch) {
            $batchName = $batch->batch_name;
            $batchId   = $batch->id;

            // 1. Remove any stored attendance photos and delete attendance records & attendances for this batch
            $attendances   = \App\Models\Attendance::where('batch_id', $batchId)->get();
            $attendanceIds = $attendances->pluck('id');
            foreach ($attendances as $attendance) {
                if ($attendance->photograph_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($attendance->photograph_path)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($attendance->photograph_path);
                }
            }
            if ($attendanceIds->isNotEmpty()) {
                \App\Models\AttendanceRecord::whereIn('attendance_id', $attendanceIds)->delete();
                \App\Models\Attendance::whereIn('id', $attendanceIds)->delete();
            }

            // 2. Delete approval requests and timetable sessions linked to this batch
            $timetableIds = $batch->timetables()->pluck('id');
            if ($timetableIds->isNotEmpty()) {
                \App\Models\ApprovalRequest::whereIn('type', ['timetable', 'timetable_edit'])
                    ->whereIn('reference_id', $timetableIds)
                    ->delete();
                \App\Models\Timetable::whereIn('id', $timetableIds)->delete();
            }

            // 3. Delete batch enrollments
            \App\Models\Enrollment::where('batch_id', $batchId)->delete();

            // 4. Permanently delete batch
            $batch->delete();

            AuditService::log(
                'Batch Management',
                'Batch Permanently Deleted',
                "Permanently deleted batch '{$batchName}' along with its timetable sessions and attendances",
                $batchId,
                'Batch'
            );
        });
    }
}
