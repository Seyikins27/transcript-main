<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTypePrice extends Model
{
    protected $guarded = [];

    protected $casts = [
        // 'paid_at'    => 'datetime',
        // 'expires_at' => 'datetime',
    ];

    public function paymentType()
    {
        return $this->belongsTo(PaymentType::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}
