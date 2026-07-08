<?php

namespace App\Models;

use App\Traits\HasSoftDelete;
use Illuminate\Database\Eloquent\Model;

class Center extends Model
{
    use HasSoftDelete;

    protected $fillable = [
        'center_name',
        'center_code',
        'building_name',
        'address',
        'village',
        'block',
        'district',
        'status',
        'coordinator_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_deleted' => 'boolean',
    ];

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------

    public function coordinator()
    {
        return $this->belongsTo(User::class, 'coordinator_id');
    }

    public function batches()
    {
        return $this->hasMany(Batch::class, 'center_id')->where('is_deleted', 0);
    }

    public function activeBatches()
    {
        return $this->batches()->where('status', 'active');
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    public function isActive(): bool
    {
        return $this->status === 'active' && ! $this->is_deleted;
    }
}
