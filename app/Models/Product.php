<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //allowed fields
    protected $fillable = [
        'image',
        'name',
        'description',
        'original_price',
        'current_price',
        'stock',
        'category'
    ];
    //cart-items
    public function cart_items()
    {
        return $this->hasMany(User::class);
    }
}
