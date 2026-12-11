<?php

namespace App\Filament\DevTeam\Resources\FrequentlyAskedQuestionResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\DevTeam\Resources\FrequentlyAskedQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFrequentlyAskedQuestion extends EditRecord
{
    protected static string $resource = FrequentlyAskedQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
