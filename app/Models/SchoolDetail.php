<?php

namespace App\Models;

use App\Enums\DegreeType;
use App\Enums\VerificationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolDetail extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'graduation_status' => 'boolean',
            'is_primary' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    public function requester()
    {
        return $this->belongsTo(Requester::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function departmentRecord()
    {
        return $this->belongsTo(Department::class, 'department', 'code');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function degreeTypeLabel(): string
    {
        return DegreeType::tryFrom((string) $this->degree_type)?->getLabel() ?? 'Undergraduate';
    }

    public function isVerified(): bool
    {
        return $this->verification_status === VerificationStatus::Verified->value;
    }
}
