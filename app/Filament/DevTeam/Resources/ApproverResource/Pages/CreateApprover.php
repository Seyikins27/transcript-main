<?php

namespace App\Filament\DevTeam\Resources\ApproverResource\Pages;

use App\Filament\DevTeam\Resources\ApproverResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateApprover extends CreateRecord
{
    protected static string $resource = ApproverResource::class;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
