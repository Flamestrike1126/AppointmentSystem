<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Frame extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'brand',
        'price',
        'description',
        'quantity',
        'discount_type',
        'discount_value',
        'discount_start_at',
        'discount_end_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'discount_start_at' => 'date',
        'discount_end_at' => 'date',
    ];

    public function colors()
    {
        return $this->hasMany(FrameColor::class);
    }
    /**
 * Try-on images that used this frame
 */
public function tryonImages()
{
    return $this->hasMany(TryonImage::class);
}

}
