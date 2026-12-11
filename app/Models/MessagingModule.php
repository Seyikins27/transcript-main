<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessagingModule extends Model
{
    // protected $fillable=['transcript_request_id','title','sender','receiver','message','read','is_handler'];
    protected $guarded=[];
    use HasFactory;
}
