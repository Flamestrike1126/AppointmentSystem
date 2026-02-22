<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'user_id',               // ✅ ADD
        'customer_name',         // ✅ ADD
        'customer_phone',        // ✅ ADD
        'customer_email',        // ✅ ADD
        'total_amount',
        'discount',
        'final_amount',
        'payment_method',
        'reference_code',
        'payment_status',
        'paymongo_payment_intent_id',
        'paymongo_payment_id',
        'paid_at',
        'qr_expires_at',
    ];

    public function items()
    {
        return $this->hasMany(PosTransactionItem::class, 'pos_transaction_id'); // ✅ use correct model
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id'); // ✅ customer relation
    }

    public function schedule()
    {
        return $this->belongsTo(\App\Models\Schedule::class, 'appointment_id'); // ✅ appointment_id not schedule_id
    }
}
