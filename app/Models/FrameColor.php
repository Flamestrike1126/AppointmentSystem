<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrameColor extends Model
{
    use HasFactory;

    protected $fillable = [
        'frame_id',
        'color_name',
        'image_path',
    ];

    public function frame()
    {
        return $this->belongsTo(Frame::class);
    }
}
