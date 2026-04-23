<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Addresse extends Model
{
    protected $fillable = [
        'city',
        'street',
        'phone'
    ];
}
