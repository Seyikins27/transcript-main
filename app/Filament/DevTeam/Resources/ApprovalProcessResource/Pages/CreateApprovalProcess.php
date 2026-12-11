<?php

namespace App\Filament\DevTeam\Resources\ApprovalProcessResource\Pages;

use App\Filament\DevTeam\Resources\ApprovalProcessResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateApprovalProcess extends CreateRecord
{
    protected static string $resource = ApprovalProcessResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
}
