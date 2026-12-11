<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TranscriptType extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $casts = [
        'currencies' => 'array',
        'bucomms_template_id' => 'integer',
     ];
 
    public function approval_process()
    {
        return $this->hasMany(ApprovalProcess::class);
    }

    public function payment_types()
    {
        return $this->belongsToMany(PaymentType::class, TranscriptPayment::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function transcriptPrices()
    {
        return $this->hasMany(TranscriptTypePrice::class);
    }

}
