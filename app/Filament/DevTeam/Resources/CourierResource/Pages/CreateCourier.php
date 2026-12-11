<?php

namespace App\Filament\DevTeam\Resources\CourierResource\Pages;

use App\Filament\DevTeam\Resources\CourierResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateCourier extends CreateRecord
{
    protected static string $resource = CourierResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

}
