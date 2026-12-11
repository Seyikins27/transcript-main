<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourierCurrencyRate extends Model
{
    protected $guarded = [];
    
    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}
