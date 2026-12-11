<?php

namespace App\Filament\DevTeam\Resources\CourierResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\DevTeam\Resources\CourierResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditCourier extends EditRecord
{
    protected static string $resource = CourierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

   
}
