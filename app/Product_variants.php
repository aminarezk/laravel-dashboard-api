<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product_variants extends Model
{
    protected $fillable = [

        'product_id',
        'size',
        'color',
        'quantity'
    ];
}
