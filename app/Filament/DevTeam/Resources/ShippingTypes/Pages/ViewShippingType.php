<?php

namespace App\Filament\DevTeam\Resources\ShippingTypes\Pages;

use App\Filament\DevTeam\Resources\ShippingTypes\ShippingTypeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewShippingType extends ViewRecord
{
    protected static string $resource = ShippingTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make(),
        ];
    }
}
