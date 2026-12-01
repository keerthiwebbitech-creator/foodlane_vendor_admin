<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PromoCode extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'discount_label',
        'description',
        'min_cart',
        'used_count',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];
}
