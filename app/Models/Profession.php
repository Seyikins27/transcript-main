<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profession extends Model
{
    protected $guarded = [];
    
    public function profession_category(): BelongsTo
    {
        return $this->belongsTo(ProfessionCategory::class, 'profession_category_id');
    }
}
