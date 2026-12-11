<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CredoPaymentHistory extends Model
{
    use HasFactory;

    protected $casts=[
        'transaction_meta_data'=>'array'
    ];

    protected $guarded=[];
}
