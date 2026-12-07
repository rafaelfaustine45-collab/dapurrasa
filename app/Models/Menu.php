<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Menu extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'price',
        'discount_price',
        'image',
        'description',
        'is_available',
        'is_featured',

    ];


    public function category(): BelongsTo{

        return $this->BelongsTo(Category::class);
    }
}

