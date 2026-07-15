<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    //allowed
    protected $fillable = [
        'order_id',
        'amount',
        'status',
        'reference',
        'phone',
        'payment_method',
        'provider_reference'
    ];
    // orders
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
