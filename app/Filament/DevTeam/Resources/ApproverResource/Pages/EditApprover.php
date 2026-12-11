<?php

namespace App\Filament\DevTeam\Resources\ApproverResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\DevTeam\Resources\ApproverResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditApprover extends EditRecord
{
    protected static string $resource = ApproverResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
