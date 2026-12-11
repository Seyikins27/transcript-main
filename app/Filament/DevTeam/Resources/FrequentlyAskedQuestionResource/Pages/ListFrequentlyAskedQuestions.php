<?php

namespace App\Filament\DevTeam\Resources\FrequentlyAskedQuestionResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\DevTeam\Resources\FrequentlyAskedQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFrequentlyAskedQuestions extends ListRecords
{
    protected static string $resource = FrequentlyAskedQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
