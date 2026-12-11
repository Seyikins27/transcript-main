<?php

namespace App\Filament\DevTeam\Resources\Currencies\Pages;

use App\Filament\DevTeam\Resources\Currencies\CurrencyResource;
use App\Services\CustomActions;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCurrency extends ViewRecord
{
    protected static string $resource = CurrencyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            CustomActions::updateExchangeRate(),
        ];
    }
}
