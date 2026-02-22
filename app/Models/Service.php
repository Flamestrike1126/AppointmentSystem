<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services'; // ✅ explicitly use the correct table
    protected $primaryKey = 'id'; // default is 'id', adjust if different
    public $timestamps = true; // set true if you have created_at and updated_at

    protected $fillable = [
        'service_id',
        'service_name',
        'description',
        'price',
    ];
}
