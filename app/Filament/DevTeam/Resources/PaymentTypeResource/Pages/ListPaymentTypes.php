<?php

namespace App\Filament\DevTeam\Resources\PaymentTypeResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\DevTeam\Resources\PaymentTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPaymentTypes extends ListRecords
{
    protected static string $resource = PaymentTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
