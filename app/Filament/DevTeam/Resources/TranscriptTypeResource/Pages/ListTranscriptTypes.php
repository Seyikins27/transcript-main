<?php

namespace App\Filament\DevTeam\Resources\TranscriptTypeResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\DevTeam\Resources\TranscriptTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTranscriptTypes extends ListRecords
{
    protected static string $resource = TranscriptTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
