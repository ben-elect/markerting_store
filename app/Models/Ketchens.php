<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ketchens extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
    ];
    //
}
