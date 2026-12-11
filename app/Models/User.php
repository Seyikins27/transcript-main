<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\RecordsOfficerType;
use App\Enums\RoleEnum;
use Filament\Panel;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

   
    public function canAccessPanel(Panel $panel): bool
    {
        if(!$this->active){
            return false;
        }

        return true;
    }

    public function canVerifyRequesters(): bool
    {
        return (bool) (
            $this->is_registrar
            || $this->can_verify_requesters
            || ! empty($this->records_officer_type)
            || $this->is_superadmin
            || in_array((int) $this->role, [RoleEnum::DevTeam->value, RoleEnum::Admin->value], true)
        );
    }

    public function recordsOfficerLabel(): ?string
    {
        return RecordsOfficerType::tryFrom((string) $this->records_officer_type)?->getLabel();
    }

    public function getFilamentName(): string
    {
        return "{$this->first_name} {$this->last_name} {$this->middle_name}";
    }

    public function getNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name} {$this->middle_name}";
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'email',
        'password',
        'last_name',
        'middle_name',
        'gender',
        'google_id',
        'passport',
        'password',
        'is_superadmin',
        'role',
        'active',
        'availability',
        'is_registrar',
        'can_verify_requesters',
        'records_officer_type',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
