<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Conversation extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'assigned_admin_id',
        'sender_role',
        'message',
        'image_path'
    ];

    protected $casts = [
        'sender_id' => 'integer',
        'receiver_id' => 'integer',
        'assigned_admin_id' => 'integer',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function assignedAdmin()
    {
        return $this->belongsTo(User::class, 'assigned_admin_id');
    }

    // ✅ FIXED: Simple, working validation
    protected static function booted()
    {
        static::creating(function ($conversation) {
            // Ensure sender_id exists for user/admin messages
            if (in_array($conversation->sender_role, ['user', 'admin']) && !$conversation->sender_id) {
                throw new \LogicException('User/Admin messages require sender_id');
            }
            
            // Bot messages belong to user conversation (sender_id = user_id)
            if ($conversation->sender_role === 'bot' && !$conversation->sender_id) {
                throw new \LogicException('Bot messages require user context (sender_id)');
            }
        });
    }
}
