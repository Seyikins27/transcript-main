<?php

namespace App\Filament\DevTeam\Resources\PaymentLogs\Pages;

use App\Filament\DevTeam\Resources\PaymentLogs\PaymentLogResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPaymentLog extends ViewRecord
{
    protected static string $resource = PaymentLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make(),
        ];
    }
}
