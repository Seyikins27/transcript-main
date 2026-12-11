<?php

namespace App\Filament\DevTeam\Resources\Professions\Pages;

use App\Filament\DevTeam\Resources\Professions\ProfessionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProfessions extends ListRecords
{
    protected static string $resource = ProfessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
