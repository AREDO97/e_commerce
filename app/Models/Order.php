<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //allowed fields
    protected $fillable = [
        'user_id',
        'pick_up_location',
        'contact',
        'total_price',
        'status',
        'payment_method',
        'order_notes'
    ];
    //user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    //order items
    public function order_items()
    {
        return $this->hasMany(Order_item::class);
    }
    //payments
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
