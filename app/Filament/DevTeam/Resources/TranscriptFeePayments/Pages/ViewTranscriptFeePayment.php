<?php

namespace App\Filament\DevTeam\Resources\TranscriptFeePayments\Pages;

use App\Filament\DevTeam\Resources\TranscriptFeePayments\TranscriptFeePaymentResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTranscriptFeePayment extends ViewRecord
{
    protected static string $resource = TranscriptFeePaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make(),
        ];
    }
}
