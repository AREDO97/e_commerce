<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart_item extends Model
{
    //allowed fields
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity'
    ];
    //user relationship
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    //product relationship
    public function product()
    {
       return $this->belongsTo(Product::class);
 
    }
}
