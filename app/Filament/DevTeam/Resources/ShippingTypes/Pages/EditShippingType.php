<?php

namespace App\Filament\DevTeam\Resources\ShippingTypes\Pages;

use App\Filament\DevTeam\Resources\ShippingTypes\ShippingTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditShippingType extends EditRecord
{
    protected static string $resource = ShippingTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            // DeleteAction::make(),
        ];
    }
}
