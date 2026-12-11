<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AccessType: int implements HasLabel
{
    case NonGraduates = 1;
    case Graduates = 2;
    case Both = 3;

    public function getLabel(): string
    {
        return match ($this) { 
            self::NonGraduates => 'Non-Graduates',
            self::Graduates => 'Graduates',
            self::Both => 'Both',
        };
    }
}
