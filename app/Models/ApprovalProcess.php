<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovalProcess extends Model
{
    use HasFactory;
    protected $guarded=[];

    public function approver()
    {
         return $this->belongsTo(Approver::class); 
    }

    public function transcript_type()
    {
         return $this->belongsTo(TranscriptType::class); 
    }
}
