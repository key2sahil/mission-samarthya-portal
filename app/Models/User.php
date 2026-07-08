<?php

namespace App\Models;

use App\Traits\HasSoftDelete;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasSoftDelete;

    protected $fillable = [
        'name',
        'username',
        'email',
        'mobile',
        'password',
        'role',
        'status',
        'must_change_password',
        'profile_completed',
        'center_id',
        'last_login_at',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password'             => 'hashed',
        'must_change_password' => 'boolean',
        'profile_completed'    => 'boolean',
        'last_login_at'        => 'datetime',
        'is_deleted'           => 'boolean',
    ];

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------

    public function center()
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    public function coordinatorProfile()
    {
        return $this->hasOne(CoordinatorProfile::class, 'user_id');
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    public function isDistrictAdmin(): bool
    {
        return $this->role === 'district_admin';
    }

    public function isCenterCoordinator(): bool
    {
        return $this->role === 'center_coordinator';
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && ! $this->is_deleted;
    }

    public function getRoleLabel(): string
    {
        return match($this->role) {
            'district_admin'      => 'District Admin',
            'center_coordinator'  => 'Center Coordinator',
            default               => ucfirst($this->role),
        };
    }
}
