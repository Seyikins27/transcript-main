<?php

namespace App\Filament\DevTeam\Resources\PaymentLogs\Pages;

use App\Filament\DevTeam\Resources\PaymentLogs\PaymentLogResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPaymentLogs extends ListRecords
{
    protected static string $resource = PaymentLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
