<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $casts=[
        'internal_info'=>'array'
    ];

    public function agent()
    {
        return $this->hasMany(CourierAgent::class);
    }

    public function shipping_types()
    {
        return $this->hasMany(ShippingType::class);
    }
}
