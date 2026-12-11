<?php

namespace App\Models;

use App\Enums\FeePaymentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TranscriptFeePayment extends Model
{
    protected $guarded = [];

    protected $casts = [
        'paid_at'    => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function paymentType()
    {
        return $this->belongsTo(PaymentType::class);
    }

    public function transcript_request()
    {
        return $this->belongsTo(TranscriptRequest::class);
    }

    public function payment_type_price()
    {
        return $this->belongsTo(PaymentTypePrice::class);
    }

    /**
     * Scope to only get active/valid payments (not expired).
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', FeePaymentStatus::Paid->value)
            ->where(function (Builder $sub) {
                $sub->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

}
