<?php

namespace App\Filament\DevTeam\Resources\ApproverResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\DevTeam\Resources\ApproverResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListApprovers extends ListRecords
{
    protected static string $resource = ApproverResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
