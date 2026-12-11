<?php

namespace App\Enums;
use Filament\Support\Contracts\HasLabel;

enum BillingInterval: string implements HasLabel
{
    case OneTime = 'one_time';
    case Optional = 'optional_fee';
    case Daily = 'daily';
    case Monthly = 'monthly';
    case Yearly = 'yearly';

    public function getLabel(): string
    {
        return match ($this) { 
            self::OneTime => 'One Time Payment',
            self::Optional => 'Optional Payment',
            self::Daily => 'Daily Payment',
            self::Monthly => 'Monthly Payment',
            self::Yearly => 'Yearly Payment',
            
        };
    }
}
