<?php

namespace App\Filament\DevTeam\Resources\RequesterResource\Pages;

use App\Filament\DevTeam\Resources\RequesterResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;

class CreateRequester extends CreateRecord
{
    protected static string $resource = RequesterResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    public function mutateFormDataBeforeCreate(array $data): array
    {
       
        // if($data['password']){
        //     $data['password'] = Hash::make($data['password']);
        // }
       //    unset($data['confirm_password']);
       return $data;
    }


}
