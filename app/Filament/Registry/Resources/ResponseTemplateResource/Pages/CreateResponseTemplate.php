<?php

namespace App\Filament\Registry\Resources\ResponseTemplateResource\Pages;

use App\Filament\Registry\Resources\ResponseTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateResponseTemplate extends CreateRecord
{
    protected static string $resource = ResponseTemplateResource::class;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        
        $data['user_id'] = auth()->user()->id;
        return $data;
    }

}
