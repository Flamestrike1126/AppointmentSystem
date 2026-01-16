<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $table = 'schedule';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
    'member_id',
    'email',
    'client_name',
    'phone_number',
    'date',
    'Time',
    'Number',
    'status',
    'is_read',
    'admin_comment',
    'services',
    'reference_code',    // new
    'payment_status',    // new
    'payment_proof'      // new
];

}
