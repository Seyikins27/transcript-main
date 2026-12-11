<?php

namespace App\Filament\DevTeam\Resources\ProfessionCategoryResource\Pages;

use App\Filament\DevTeam\Resources\ProfessionCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProfessionCategory extends CreateRecord
{
    protected static string $resource = ProfessionCategoryResource::class;
    
    protected function getRedirectUrl(): string
    {   
        return $this->getResource()::getUrl('index');
    }
     
}
