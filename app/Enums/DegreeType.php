<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum DegreeType: string implements HasLabel
{
    case Undergraduate = 'undergraduate';
    case Postgraduate = 'postgraduate';

    public function getLabel(): string
    {
        return match ($this) {
            self::Undergraduate => 'Undergraduate',
            self::Postgraduate => 'Postgraduate',
        };
    }
}
