<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Participant extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    public function center()
    {
        return $this->belongsTo(Center::class);
    }

    public function latestRejection()
    {
        return $this->hasOne(ApprovalRequest::class, 'reference_id')
            ->whereIn('type', ['participant', 'participant_edit'])
            ->where('status', 'Rejected')
            ->latestOfMany();
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'participant_id');
    }
}
