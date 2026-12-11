<?php

namespace App\Models;

use Filament\Panel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;
    protected $guarded = [];


    public function residence()
    {
       return $this->belongsTo(Country::class,'country_of_residence');
    }
    public function origin()
    {
       return $this->belongsTo(Country::class,'country_of_origin');
    }
    public function state()
    {
       return $this->belongsTo(State::class);
    }


    public function canAccessPanel(Panel $panel): bool
    {
        if(!$this->active){
            return false;
        }

        return true;
    }

    public function getFilamentName(): string
    {
        return "{$this->first_name} {$this->last_name} {$this->middle_name}";
    }

    public function getNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name} {$this->middle_name}";
    }
}
