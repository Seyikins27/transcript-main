<?php

namespace App\Filament\DevTeam\Resources\ShippingTypes\Pages;

use App\Filament\DevTeam\Resources\ShippingTypes\ShippingTypeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateShippingType extends CreateRecord
{
    protected static string $resource = ShippingTypeResource::class;

    public function mutateFormDataBeforeCreate(array $data): array
    {
        $data['courier_price_id'] = auth()->user()->courier->id;
       return $data;
    }
}
