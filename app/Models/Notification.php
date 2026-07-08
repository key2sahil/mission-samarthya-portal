<?php

namespace App\Models;

use App\Traits\HasSoftDelete;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasSoftDelete;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'module',
        'record_id',
        'is_read',
        'read_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_read'    => 'boolean',
        'read_at'    => 'datetime',
        'is_deleted' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function markAsRead(): bool
    {
        $this->is_read = true;
        $this->read_at = now();
        return $this->save();
    }
}
