<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class PaymentLog extends Model
{
    use HasUuids;

    protected $keyType = 'string';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $guarded = [];

    public function transcript_request()
    {
        return $this->belongsTo(TranscriptRequest::class);
    }

    public function payment_gateway()
    {
        return $this->belongsTo(PaymentGateway::class,'provider_id');
    }
 
}
