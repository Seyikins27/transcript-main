<?php

namespace App\Filament\DevTeam\Resources\Offices\Pages;

use App\Filament\DevTeam\Resources\Offices\OfficeResource;
use App\Services\Api;
use App\Services\AuthService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageOffices extends ManageRecords
{
    protected static string $resource = OfficeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
            Action::make('offices')
                ->label('Synchronise Office')
                ->color('secondary')
                ->action(function () {
                    $api_service = new Api();
                })
        ];
    }
}
