<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Schedule;

class PosTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'total_amount',
        'discount',
        'final_amount',
        'payment_method',
    ];

    public function items()
    {
        return $this->hasMany(PosItem::class, 'pos_transaction_id');
    }

   public function schedule()
{
    return $this->belongsTo(Schedule::class, 'schedule_id');
}

}
