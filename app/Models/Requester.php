<?php

namespace App\Models;

use App\Enums\VerificationStatus;
use App\Notifications\RequesterResetPasswordNotification;
use Filament\Panel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Requester extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'verified_at' => 'datetime',
            'active' => 'boolean',
            'profile_status' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if(!$this->active){
            return false;
        }
       return true;
    }

    public function isVerified(): bool
    {
        return $this->verification_status === VerificationStatus::Verified->value;
    }

    public function isPendingVerification(): bool
    {
        return ($this->verification_status ?? VerificationStatus::Pending->value) === VerificationStatus::Pending->value;
    }

    public function isRejectedVerification(): bool
    {
        return $this->verification_status === VerificationStatus::Rejected->value;
    }

    public function studentTypeLabel(): string
    {
        return $this->school?->graduation_status ? 'Alumni' : 'Current Student';
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new RequesterResetPasswordNotification($token));
    }

    protected $hidden = [
        'password',
        // 'remember_token',
    ];

    public function getFilamentName(): string
    {
        return "{$this->first_name}, {$this->last_name}, {$this->middle_name}";
    }

    public function getNameAttribute(): string
    {
        return "{$this->first_name}, {$this->last_name} {$this->middle_name}";
    }

    public function getMatricAttribute()
    {
        return "{$this->matric_number}";
    }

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
    
    public function professional()
    {
        return $this->hasOne(ProfessionalDetail::class);
    }

    public function school()
    {
        return $this->hasOne(SchoolDetail::class)->orderByDesc('is_primary')->orderBy('id');
    }

    public function schoolDetails()
    {
        return $this->hasMany(SchoolDetail::class)->orderByDesc('is_primary')->orderBy('id');
    }
    
    public function transcript_requests()
    {
        return $this->hasMany(TranscriptRequest::class);
    }

    public function delivery_addresses()
    {
        return $this->hasMany(DeliveryAddress::class);
    }

    public function pushSubscriptions()
    {
        return $this->hasMany(PushSubscription::class);
    }

}
