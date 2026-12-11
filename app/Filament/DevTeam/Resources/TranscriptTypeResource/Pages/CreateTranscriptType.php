<?php

namespace App\Filament\DevTeam\Resources\TranscriptTypeResource\Pages;

use App\Filament\DevTeam\Resources\TranscriptTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTranscriptType extends CreateRecord
{
    protected static string $resource = TranscriptTypeResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
