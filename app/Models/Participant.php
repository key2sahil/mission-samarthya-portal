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
}
