<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cart_item extends Model
{
    protected $fillable = [
        'cart_id',
        'product_variant_id',
        'quantity'
    ];
}
