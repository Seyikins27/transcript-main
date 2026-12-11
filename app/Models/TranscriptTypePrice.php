<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TranscriptTypePrice extends Model
{
    protected $guarded = [];
 
    public function transcript_type()
    {
        return $this->belongsTo(TranscriptType::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}
