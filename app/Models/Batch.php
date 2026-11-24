<?php

namespace App\Models;

use App\Traits\HasSoftDelete;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasSoftDelete;

    protected $fillable = [
        'center_id',
        'course_id',
        'batch_name',
        'start_date',
        'end_date',
        'capacity',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_date'  => 'date',
        'end_date'    => 'date',
        'is_deleted'  => 'boolean',
    ];

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------

    public function center()
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'batch_id');
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class, 'batch_id');
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    public function getStatusLabel(): string
    {
        return match($this->status) {
            'draft'              => 'Draft',
            'active'             => 'Active',
            'due_for_completion' => 'Due for Completion',
            'completed'          => 'Completed',
            default              => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'draft'              => 'secondary',
            'active'             => 'success',
            'due_for_completion' => 'warning',
            'completed'          => 'primary',
            default              => 'secondary',
        };
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isDueForCompletion(): bool
    {
        return $this->status === 'due_for_completion';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public const DEFAULT_MAX_CAPACITY = 100;
    public const MIN_MAX_CAPACITY = 25;

    /**
     * Get the current maximum allowed participants per batch (default 100, min 25).
     */
    public static function getMaxCapacity(): int
    {
        try {
            $path = storage_path('app/batch_settings.json');
            if (file_exists($path)) {
                $data = json_decode(file_get_contents($path), true);
                if (isset($data['max_batch_capacity']) && (int) $data['max_batch_capacity'] >= self::MIN_MAX_CAPACITY) {
                    return (int) $data['max_batch_capacity'];
                }
            }
        } catch (\Throwable $e) {
            // Fallback to default
        }

        return self::DEFAULT_MAX_CAPACITY;
    }

    /**
     * Update the maximum allowed participants per batch and sync non-completed batches.
     */
    public static function setMaxCapacity(int $capacity): void
    {
        $capacity = max(self::MIN_MAX_CAPACITY, $capacity);

        $path = storage_path('app/batch_settings.json');
        file_put_contents($path, json_encode([
            'max_batch_capacity' => $capacity,
            'updated_at'         => now()->toIso8601String(),
        ], JSON_PRETTY_PRINT));

        // Update existing non-completed batches to reflect the new max limit
        static::whereIn('status', ['draft', 'active', 'due_for_completion'])
            ->update(['capacity' => $capacity]);
    }
}
