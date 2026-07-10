<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function center()
    {
        return $this->belongsTo(Center::class);
    }

    public function latestRejection()
    {
        return $this->hasOne(ApprovalRequest::class, 'reference_id')
            ->whereIn('type', ['timetable', 'timetable_edit'])
            ->where('status', 'Rejected')
            ->latestOfMany();
    }
}
