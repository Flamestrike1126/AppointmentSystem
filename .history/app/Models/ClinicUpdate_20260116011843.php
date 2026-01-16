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

    // ✅ ADD: Direct user read tracking (many-to-many simplified)
    public function readByUsers()
    {
        return $this->belongsToMany(User::class, 'clinic_update_reads', 'clinic_update_id', 'user_id')
                   ->withTimestamps();
    }

    // ✅ Helper: Check if specific user read it
    public function isReadBy($userId)
    {
        return $this->readByUsers()->where('user_id', $userId)->exists();
    }
}
