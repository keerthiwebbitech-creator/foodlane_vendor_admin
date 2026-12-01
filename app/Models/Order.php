<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_code',
        'customer_name',
        'customer_phone',
        'delivery_address',
        'items',
        'total',
        'payment_method',
        'payment_status',
        'status',
        'rider_name',
    ];

    protected $casts = [
        'items' => 'array',
    ];
}
