<?php

namespace App\Filament\DevTeam\Resources\OfficePositionResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\DevTeam\Resources\OfficePositionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOfficePosition extends EditRecord
{
    protected static string $resource = OfficePositionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
