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
