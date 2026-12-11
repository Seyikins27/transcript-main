<?php

namespace App\Models;

use App\Models\ShippingType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourierPrice extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function currency_rates()
    {
        return $this->hasMany(CourierCurrencyRate::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function shipping_types()
    {
        return $this->hasMany(ShippingType::class);
    }
}
