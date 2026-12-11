<?php

namespace App\Enums;
use Filament\Support\Contracts\HasLabel;

enum DeliveryMode: int implements HasLabel
{
    case Electronic = 1;
    case Courier = 2;

    public function getLabel(): string
    {
        return match ($this) { 
            self::Electronic => 'Electronic (Sent via email)',
            self::Courier    => 'Courier (Physical delivery)',
        };
    }
}
