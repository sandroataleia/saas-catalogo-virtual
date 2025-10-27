<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'quantity',
        'image',
        'slug',
        'sku',
        'cost_price',
        'price',
        'initial_stock',
        'current_stock',
        'minimum_stock',
        'maximum_stock',
        'is_active',
        'is_featured',
        'category_id',
        'user_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
