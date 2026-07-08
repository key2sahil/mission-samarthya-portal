<?php

namespace App\Models;

use App\Traits\HasSoftDelete;
use Illuminate\Database\Eloquent\Model;

class CoordinatorProfile extends Model
{
    use HasSoftDelete;

    protected $fillable = [
        'user_id',
        'full_name',
        'designation',
        'mobile',
        'email',
        'address',
        'photograph',
        'other_info',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_deleted' => 'boolean',
    ];

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
