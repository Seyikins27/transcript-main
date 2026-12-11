<?php

namespace App\Filament\DevTeam\Resources\ApprovalProcessResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\DevTeam\Resources\ApprovalProcessResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditApprovalProcess extends EditRecord
{
    protected static string $resource = ApprovalProcessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
