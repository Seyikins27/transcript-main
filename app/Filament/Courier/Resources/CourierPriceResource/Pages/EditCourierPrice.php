<?php

namespace App\Filament\Courier\Resources\CourierPriceResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Courier\Resources\CourierPriceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCourierPrice extends EditRecord
{
    protected static string $resource = CourierPriceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
