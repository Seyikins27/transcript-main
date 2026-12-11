<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum RequestType: int implements HasLabel
{
    case Internal = 1;
    case External = 2;

    public function getLabel(): string
    {
        return match ($this) { 
            self::Internal => 'Internal (within the Institution)',
            self::External => 'External',
        };
    }
}
