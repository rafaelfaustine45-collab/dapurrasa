<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'shop_name',
        'tagline',
        'description',
        'logo',
        'whatsapp_number',
        'email',
        'address',
        'maps_iframe',
        'hours_weekday',
        'hours_weekend',
        'last_order_note',
        'instagram_url',
        'tiktok_url',
        'facebook_url',
        'youtube_url',
        'is_open',
    ];
}
