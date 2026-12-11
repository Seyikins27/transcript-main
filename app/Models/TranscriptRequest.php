<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TranscriptRequest extends Model
{
    use HasFactory,HasUuids;

    protected $fillable=[
        'tracking_id',
        'bucomms_memo_id',
        'bucomms_template_id',
        'bucomms_status',
        'bucomms_status_label',
        'bucomms_tracking_data',
        'bucomms_synced_at',
        'bucomms_sync_error',
        'requester_id',
        'school_detail_id',
        'transcript_type_id',
        'courier_agent_id',
        'destination_name',
        'destination_address',
        'destination_email',
        'destination_country',
        'destination_city',
        'transaction_reference',
        'delivery_method',
        'amount_payable',
        'amount_paid',
        'payment_date',
        'payment_status',
        'response',
        'status',
        'handler',
        'state_id',
        'approved_by_registrar',
        'price_log',
        'verified_complete',
        'request_type',
        'amount_payable',
        'request_date',
        'paid_periodical_fee',
        'courier_id',
        'shipping_type_id',
        'trans_ref',
        'incomplete_payment',
        'other_fees',
        'usd_payment',
        'exchange_rate',
        'currency',
        'provider_id',
        'fees_paid',
    ];

    protected $casts=[
        'payment_date' => 'datetime',
        'price_log'=>'array',
        'other_fees' => 'array',
        'fees_paid' => 'array',
        'request_date' => 'datetime',
        'bucomms_tracking_data' => 'array',
        'bucomms_synced_at' => 'datetime',
    ];

    /**
     * Resolve the BUCOMMS (BICS) memo UUID for this request, supporting legacy records
     * where the memo UUID was stored directly in `tracking_id`.
     */
    public function resolvedBucommsMemoId(): ?string
    {
        if (! empty($this->bucomms_memo_id)) {
            return (string) $this->bucomms_memo_id;
        }

        if (! empty($this->tracking_id) && ! str_starts_with((string) $this->tracking_id, 'TRF-')) {
            return (string) $this->tracking_id;
        }

        return null;
    }

    public function transcript_type()
    {
        return $this->belongsTo(TranscriptType::class);
    }

    public function getRequestIsPendingAttribute()
    {
        if($this->tracking_id==null)
        {
            return true;
        }
        return false;
    }

    public function requester()
    {
        return $this->belongsTo(Requester::class);
    }

    public function school_detail()
    {
        return $this->belongsTo(SchoolDetail::class);
    }

    public function handlers()
    {
        return $this->belongsTo(User::class,'handler');
    }

    public function courier_agent()
    {
       return $this->belongsTo(CourierAgent::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class,'destination_country');
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function getIsHandlerAttribute()
    {
        if(auth()->user()->id==$this->handler)
        {
            return true;
        }
        return false;

    }

    public function messaging()
    {
        return $this->hasMany(MessagingModule::class);
    }

     public function shipping_type()
    {
        return $this->belongsTo(ShippingType::class);
    }

    // public function feePayments()
    // {
    //    return $this->hasMany(TranscriptFeePayment::class);
    // }

    // public function activeFeePayments()
    // {
    //     return $this->feePayments()->active();
    // }

    public function feePaymentsQuery()
    {
        return TranscriptFeePayment::whereHas('transcript_request', function ($query) {
            $query->where('requester_id', $this->requester_id);
        });
    }

    public function activeFeePayments()
    {
        return $this->feePaymentsQuery()->active();
    }

}
