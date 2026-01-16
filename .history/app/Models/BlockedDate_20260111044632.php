<?php
// app/Models/BlockedDate.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlockedDate extends Model
{
    protected $fillable = ['date', 'reason', 'is_active'];

    protected $casts = [
        'date' => 'date',
    ];
}
