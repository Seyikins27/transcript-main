<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentCategory: int implements HasLabel
{
    case Domestic = 1;
    case Foreign = 2;

    public function getLabel(): string
    {
        return match ($this) { 
            self::Domestic => 'Domestic (Local) Payments',
            self::Foreign => 'Cross-Border (Foreign) Payments',
        };
    }
}
