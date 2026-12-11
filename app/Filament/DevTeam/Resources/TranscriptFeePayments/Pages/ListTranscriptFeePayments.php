<?php

namespace App\Filament\DevTeam\Resources\TranscriptFeePayments\Pages;

use App\Filament\DevTeam\Resources\TranscriptFeePayments\TranscriptFeePaymentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTranscriptFeePayments extends ListRecords
{
    protected static string $resource = TranscriptFeePaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
