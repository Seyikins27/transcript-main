<?php

namespace App\Filament\Resources\CourierAgentResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Resources\CourierAgentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCourierAgent extends EditRecord
{
    protected static string $resource = CourierAgentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
