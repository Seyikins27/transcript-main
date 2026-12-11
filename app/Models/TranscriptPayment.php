<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TranscriptPayment extends Model
{
    use HasFactory;

    protected $fillable=['transcript_type_id','payment_type_id','active'];

    public function transcript_type()
    {
        return $this->belongsTo(TranscriptType::class);
    }

    public function payment_type()
    {
        return $this->belongsTo(PaymentType::class);
    }
}
