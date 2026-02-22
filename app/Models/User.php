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
        'is_chat_blocked',
        'chat_blocked_at',
        'chat_block_reason',
        'chat_blocked_by',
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
            'is_chat_blocked'   => 'boolean',
            'chat_blocked_at'   => 'datetime',
        ];
    }

    /**
     * Check if user is restricted from actions (appointments, etc.)
     */
    /**
 * Check if user is restricted from actions (appointments, etc.)
 */
public function isRestricted(): bool
{
    // Not blocked at all
    if (!$this->is_blocked) {
        return false;
    }
    
    // Permanently blocked (blocked_until is null)
    if (is_null($this->blocked_until)) {
        return true;
    }
    
    // Temporarily blocked and still within block period
    return now()->lessThan($this->blocked_until);
}

public function isChatBlocked(): bool
{
    return (bool) $this->is_chat_blocked;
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
