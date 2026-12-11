<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfessionalDetail extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function requester()
    {
        return $this->belongsTo(Requester::class);
    }

    public function profession_category()
    {
        return $this->belongsTo(ProfessionCategory::class);
    }

    public function profession()
    {
        return $this->belongsTo(Profession::class);
    }

}
