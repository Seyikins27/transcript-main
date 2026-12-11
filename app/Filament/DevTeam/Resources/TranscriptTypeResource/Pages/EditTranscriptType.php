<?php

namespace App\Filament\DevTeam\Resources\TranscriptTypeResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\DevTeam\Resources\TranscriptTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTranscriptType extends EditRecord
{
    protected static string $resource = TranscriptTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
