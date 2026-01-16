<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicUpdate extends Model
{
    use HasFactory;

    protected $table = 'clinic_updates';

    protected $fillable = [
        'title',
        'content',
    ];

    // Relationships
    public function reads()
    {
        return $this->hasMany(ClinicUpdateRead::class, 'clinic_update_id');
    }
}
