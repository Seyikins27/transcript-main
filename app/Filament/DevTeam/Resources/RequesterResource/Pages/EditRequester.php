<?php

namespace App\Filament\DevTeam\Resources\RequesterResource\Pages;

use App\Filament\DevTeam\Resources\RequesterResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Hash;

class EditRequester extends EditRecord
{
    protected static string $resource = RequesterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }

     protected function mutateFormDataBeforeSave(array $data): array
    {     
    //    if($data['password']){
    //         $data['password'] = Hash::make($data['password']);
    //     }
    //    unset($data['confirm_password']);
       return $data;
    }
}
