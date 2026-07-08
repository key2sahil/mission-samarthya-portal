<?php

namespace App\Models;

use App\Traits\HasSoftDelete;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasSoftDelete;

    protected $fillable = [
        'course_name',
        'description',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_deleted' => 'boolean',
    ];

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------

    public function batches()
    {
        return $this->hasMany(Batch::class, 'course_id')->where('is_deleted', 0);
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    public function isActive(): bool
    {
        return $this->status === 'active' && ! $this->is_deleted;
    }
}
