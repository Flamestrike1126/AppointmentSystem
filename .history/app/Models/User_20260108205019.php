<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'gender',
        'age',
        'address',
        'contact_number',
        'role',

        // 🔒 Restriction fields
        'is_active',
        'is_blocked',
        'blocked_until',
        'blocked_reason',
    ];

    /**
     * Hidden attributes
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',

            // 🔒 Restriction casting
            'is_active'         => 'boolean',
            'is_blocked'        => 'boolean',
            'blocked_until'     => 'datetime',
        ];
    }

    /**
     * Check if user is restricted from actions (appointments, etc.)
     */
    public function isRestricted(): bool
    {
        if ($this->is_blocked) {
            return true;
        }

        if ($this->blocked_until && now()->lessThan($this->blocked_until)) {
            return true;
        }

        return false;
    }

    /**
     * Relationships
     */
    public function tryonImages()
    {
        return $this->hasMany(TryonImage::class);
    }

    public function userTryonImages()
    {
        return $this->hasMany(TryonImage::class);
    }
}
