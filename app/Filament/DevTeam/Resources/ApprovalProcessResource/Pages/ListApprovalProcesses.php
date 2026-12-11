<?php

namespace App\Filament\DevTeam\Resources\ApprovalProcessResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\DevTeam\Resources\ApprovalProcessResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListApprovalProcesses extends ListRecords
{
    protected static string $resource = ApprovalProcessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
