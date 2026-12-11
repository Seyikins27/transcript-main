<?php

namespace App\Filament\DevTeam\Resources\TranscriptRequestResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\DevTeam\Resources\TranscriptRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTranscriptRequest extends EditRecord
{
    protected static string $resource = TranscriptRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
