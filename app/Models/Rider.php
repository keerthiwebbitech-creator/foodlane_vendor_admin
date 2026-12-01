<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rider extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'phone',
        'vehicle',
        'status',
        'deliveries_today',
        'rating',
        'online',
    ];

    protected $casts = [
        'online' => 'boolean',
        'rating' => 'float',
    ];
}
