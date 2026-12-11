<?php

namespace App\Filament\DevTeam\Resources\ProfessionCategoryResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\DevTeam\Resources\ProfessionCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProfessionCategories extends ListRecords
{
    protected static string $resource = ProfessionCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
