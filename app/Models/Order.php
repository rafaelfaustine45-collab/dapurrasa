<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable =[
        'order_number',
        'customer_name',
        'customer_phone',
        'customer_email',
        'delivery_address',
        'order_type',
        'order_items',
        'total_amount',
        'status',
        'notes',
    ];
}
