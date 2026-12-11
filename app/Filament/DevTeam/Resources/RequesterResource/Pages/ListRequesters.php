<?php

namespace App\Filament\DevTeam\Resources\RequesterResource\Pages;

use App\Filament\DevTeam\Resources\RequesterResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRequesters extends ListRecords
{
    protected static string $resource = RequesterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
