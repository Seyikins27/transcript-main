<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum RecordsOfficerType: string implements HasLabel
{
    case Undergraduate = 'undergraduate';
    case Postgraduate = 'postgraduate';
    case Both = 'both';

    public function getLabel(): string
    {
        return match ($this) {
            self::Undergraduate => 'Undergraduate Records Officer',
            self::Postgraduate => 'Postgraduate Records Officer',
            self::Both => 'Both (Undergraduate & Postgraduate)',
        };
    }
}
