<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MenuItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'category',
        'is_veg',
        'price',
        'prep_time',
        'in_stock',
        'sold_today',
        'image_url',
    ];

    protected $casts = [
        'is_veg' => 'boolean',
        'in_stock' => 'boolean',
    ];
}
