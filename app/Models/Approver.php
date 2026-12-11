<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Approver extends Model
{
    use HasFactory;

    protected $guarded=[];

    public function office_position()
    {
        return $this->belongsTo(OfficePosition::class);
    }

    public function getApproverModelIdAttribute()
    {
        return "App\\Models\\OfficePosition:".$this->office_position_id;
    }
}
