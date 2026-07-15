<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order_item extends Model
{
    //allowed fields
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price'
    ];
    // order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
