<?php

namespace App\Filament\Resources\CourierAgentResource\Pages;

use App\Filament\Resources\CourierAgentResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCourierAgent extends CreateRecord
{
    protected static string $resource = CourierAgentResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

}
