<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FailedSchedule extends Model
{
    use HasFactory;

    // Specify the table name if it's different from the plural form of the model
    protected $table = 'failed_schedules';

    // Define which fields are mass assignable
    protected $fillable = [
        'member_id',
        'email',
        'client_name',
        'contact_number',
        'date',
        'status',
        'is_read',
        'Time',
        'services',
        'Number',        
        'admin_comment'

    ];

    // Define the date format
    protected $dates = ['created_at', 'updated_at'];
}
