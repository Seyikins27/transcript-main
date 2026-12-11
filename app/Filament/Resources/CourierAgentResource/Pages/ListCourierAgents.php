<?php

namespace App\Filament\Resources\CourierAgentResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Resources\CourierAgentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCourierAgents extends ListRecords
{
    protected static string $resource = CourierAgentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
