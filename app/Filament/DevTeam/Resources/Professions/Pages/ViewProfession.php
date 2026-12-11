<?php

namespace App\Filament\DevTeam\Resources\Professions\Pages;

use App\Filament\DevTeam\Resources\Professions\ProfessionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewProfession extends ViewRecord
{
    protected static string $resource = ProfessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
