<?php

namespace App\Filament\Registry\Resources\ResponseTemplateResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Registry\Resources\ResponseTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResponseTemplate extends EditRecord
{
    protected static string $resource = ResponseTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
