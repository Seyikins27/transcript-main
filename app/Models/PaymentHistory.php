<?php

namespace App\Models;

use App\Models\PaymentGateway;
use App\Models\TranscriptRequest;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentHistory extends Model
{
    use HasFactory;

    protected $guarded=[];

    protected $casts=[
        'payment_purpose'=>'array'
    ];

    public function provider()
    {
       return $this->belongsTo(PaymentGateway::class);
    }

    public function transcript_request()
    {
       return $this->belongsTo(TranscriptRequest::class);
    }
}
