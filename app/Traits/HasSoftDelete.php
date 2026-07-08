<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait HasSoftDelete
{
    /**
     * Boot the soft delete trait.
     */
    public static function bootHasSoftDelete(): void
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->created_by = Auth::id();
                $model->updated_by = Auth::id();
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });
    }

    /**
     * Soft delete the record.
     */
    public function softDelete(): bool
    {
        $this->is_deleted = 1;
        $this->deleted_at = now();
        $this->deleted_by = Auth::id();
        return $this->save();
    }

    /**
     * Restore a soft deleted record.
     */
    public function restore(): bool
    {
        $this->is_deleted = 0;
        $this->deleted_at = null;
        $this->deleted_by = null;
        return $this->save();
    }

    /**
     * Scope to exclude soft-deleted records.
     */
    public function scopeActive($query)
    {
        return $query->where('is_deleted', 0);
    }

    /**
     * Scope to include only soft-deleted records.
     */
    public function scopeDeleted($query)
    {
        return $query->where('is_deleted', 1);
    }

    /**
     * Check if the record is soft-deleted.
     */
    public function isDeleted(): bool
    {
        return (bool) $this->is_deleted;
    }
}
