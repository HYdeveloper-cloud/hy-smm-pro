<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'link',
        'quantity',
        'charge',
        'status',
        'api_order_id',

        // Service snapshot (complete order)
        'service_name',
        'service_category',
        'service_description',
        'service_rate',
        'service_min',
        'service_max',
    ];
}