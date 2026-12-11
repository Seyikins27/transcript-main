<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentType extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function mutate_form_data(array $data)
    {  
        $data['slug'] = str($data['name'])->slug()->value;
        return $data;
    }

    public function transcript()
    {
        return $this->belongsToMany(TranscriptType::class, TranscriptPayment::class);
    }

    public function prices()
    {
        return $this->hasMany(PaymentTypePrice::class);
    }

    public function priceFor(string $currency): ?PaymentTypePrice
    {
        return $this->prices->firstWhere('currency', strtoupper($currency));
    }

    /**
     * Calculate the expiration date from a given start date.
     */
    public function calculateExpiryFrom(?Carbon $date = null): ?Carbon
    {
        $start = $date ?? now();
        return match ($this->billing_interval) {
            'daily'    => $start->copy()->addDays($this->duration),
            'monthly'  => $start->copy()->addMonths($this->duration),
            'yearly'   => $start->copy()->addYears($this->duration),
            'one_time' => null, // Never expires
            default    => $start->copy()->addDays($this->duration),
        };
    }
}
