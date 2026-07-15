<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    //allowed fields
    protected $fillable = [
        'user_id',
        'caption',
        'video_path' 
    ];
    //user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
