<?php

namespace App\Filament\DevTeam\Resources\ProfessionCategoryResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\DevTeam\Resources\ProfessionCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProfessionCategory extends EditRecord
{
    protected static string $resource = ProfessionCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
