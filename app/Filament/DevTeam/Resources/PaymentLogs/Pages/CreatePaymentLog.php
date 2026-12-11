<?php

namespace App\Filament\DevTeam\Resources\PaymentLogs\Pages;

use App\Filament\DevTeam\Resources\PaymentLogs\PaymentLogResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePaymentLog extends CreateRecord
{
    protected static string $resource = PaymentLogResource::class;
}
