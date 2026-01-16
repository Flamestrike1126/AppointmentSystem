<?php
// app/Models/Appointment.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'date',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
