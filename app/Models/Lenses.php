<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lenses extends Model
{
    use HasFactory;

    // Table name (optional if it follows Laravel convention)
    protected $table = 'lenses';

    // Fillable fields for mass assignment
    protected $fillable = [
        'type',
        'brand',
        'material',
        'power',
        'price',
        'quantity',
    ];

    // Casts (optional, ensures numeric fields are treated correctly)
    protected $casts = [
        'power' => 'float',
        'price' => 'float',
        'quantity' => 'integer',
    ];

    // Timestamps are enabled by default (created_at, updated_at)
}
