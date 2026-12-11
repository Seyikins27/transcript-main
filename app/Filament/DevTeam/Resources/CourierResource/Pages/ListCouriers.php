<?php

namespace App\Filament\DevTeam\Resources\CourierResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\DevTeam\Resources\CourierResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCouriers extends ListRecords
{
    protected static string $resource = CourierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
