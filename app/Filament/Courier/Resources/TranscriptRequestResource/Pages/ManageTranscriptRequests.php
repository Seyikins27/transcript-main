<?php

namespace App\Filament\Courier\Resources\TranscriptRequestResource\Pages;

use Filament\Actions;
use App\Models\TranscriptRequest;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Courier\Resources\TranscriptRequestResource;

class ManageTranscriptRequests extends ManageRecords
{
    protected static string $resource = TranscriptRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }

    protected function getTableQuery(): ?Builder
    {
        $requests=TranscriptRequest::where(['courier_agent_id'=>auth()->user()->id,'delivery_method'=>2,'approved_by_registrar'=>true])->latest();
        return $requests;
    }
}
