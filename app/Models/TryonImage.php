<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TryonImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'frame_id',
        'image_path',
        'is_favorite',
    ];

    /**
     * Owner of the try-on image
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Frame used in the try-on
     */
    public function frame()
    {
        return $this->belongsTo(Frame::class);
    }
}
