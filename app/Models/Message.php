<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    //allowed fields
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'message'
    ];
    // user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
