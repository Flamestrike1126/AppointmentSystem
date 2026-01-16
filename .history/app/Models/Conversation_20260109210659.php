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
    protected static function booted()
{
    static::creating(function ($conversation) {

        // Every message MUST have a receiver
        if (is_null($conversation->receiver_id)) {
            throw new \LogicException('Conversation.receiver_id may not be NULL');
        }

        // Bot rules
        if ($conversation->sender_role === 'bot') {
            if ($conversation->sender_id !== 0) {
                throw new \LogicException('Bot messages must have sender_id = 0');
            }
        }

        // User rules
        if ($conversation->sender_role === 'user') {
            if ($conversation->sender_id !== $conversation->receiver_id) {
                throw new \LogicException('User messages must target themselves');
            }
        }
    });
}

}
