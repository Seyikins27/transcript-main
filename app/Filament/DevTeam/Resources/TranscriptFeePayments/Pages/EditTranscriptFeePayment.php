<?php

namespace App\Filament\DevTeam\Resources\TranscriptFeePayments\Pages;

use App\Filament\DevTeam\Resources\TranscriptFeePayments\TranscriptFeePaymentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTranscriptFeePayment extends EditRecord
{
    protected static string $resource = TranscriptFeePaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            // DeleteAction::make(),
        ];
    }
}
