<?php

namespace App\Models;

use Filament\Panel;
use App\Models\Courier;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class CourierAgent extends Authenticatable implements  FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'email',
        'password',
        'last_name',
        'address',
        'phone',
        'active',
        'courier_id',
        'profile_status',
        'city',
        'state_id',
        'country_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        if(!$this->active){
            return false;
        }

        return true;
    }
   
    public function getFilamentName(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getNameAttribute(): string
    {   
        return "{$this->first_name} {$this->last_name}";
    }

    public function courier()
    {
        return $this->belongsTo(Courier::class);
    }

   
}
