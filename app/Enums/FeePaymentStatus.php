<?php

namespace App\Enums;
use Filament\Support\Contracts\HasLabel;

enum FeePaymentStatus: int implements HasLabel
{
    case Pending = 0;
    case Paid    = 1;
    case Failed  = 2;

    public function getLabel(): string
    {
        return match ($this) { 
            self::Pending => 'Pending Payment',
            self::Paid => 'Paid Successfully',
            self::Failed => 'Failed Payment',
        };
    }
}
