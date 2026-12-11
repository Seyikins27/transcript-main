<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingType extends Model
{
    protected $guarded = [];

    public function courier_price()
    {
        return $this->belongsTo(CourierPrice::class);
    }
}
