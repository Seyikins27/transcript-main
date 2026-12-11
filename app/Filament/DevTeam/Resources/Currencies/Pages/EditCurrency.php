<?php

namespace App\Filament\DevTeam\Resources\Currencies\Pages;

use App\Filament\DevTeam\Resources\Currencies\CurrencyResource;
use App\Services\CustomActions;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCurrency extends EditRecord
{
    protected static string $resource = CurrencyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CustomActions::updateExchangeRate(),
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
