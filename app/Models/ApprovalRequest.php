<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovalRequest extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    public function center()
    {
        return $this->belongsTo(Center::class);
    }

    public function timetable()
    {
        return $this->belongsTo(Timetable::class, 'reference_id');
    }

    public function participant()
    {
        return $this->belongsTo(Participant::class, 'reference_id');
    }
}
