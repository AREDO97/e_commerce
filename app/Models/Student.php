<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //

    protected $fillable = [
    'name',
    'hobbies'
];

protected function casts(): array
{
    return [
        'hobbies' => 'array',
    ];
}
}
