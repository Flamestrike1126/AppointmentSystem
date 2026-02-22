<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicUpdate extends Model
{
    protected $fillable = ['title', 'content', 'read_by','dismissed_by',
        'edited_at'];
    
    protected $casts = [
    'read_by'        => 'array',
    'dismissed_by'   => 'array',
    'created_at'     => 'datetime',
    'edited_at'    => 'datetime',
    'updated_at'   => 'datetime',
];

    

    // ✅ Simple check - NO relationships needed
    public function isReadBy($userId)
    {
        return in_array($userId, $this->read_by ?? []);
    }

    public function markReadBy($userId)
    {
        $readers = $this->read_by ?? [];
        if (!in_array($userId, $readers)) {
            $readers[] = $userId;
            $this->update(['read_by' => $readers]);
        }
    }
    public function getReadByAttribute($value)
{
    return $value ? json_decode($value, true) : [];
}
}
