<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_table',
        'item_id',
        'item_name',
        'movement_type',
        'quantity',
        'quantity_before',
        'quantity_after',
        'reason',
        'reference_type',
        'reference_id',
        'performed_by',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function actor()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}

