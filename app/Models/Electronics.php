<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Electronics extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
    ];
    //
}
