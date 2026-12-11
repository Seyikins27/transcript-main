<?php

namespace App\Filament\Resources\StateResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Resources\StateResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditState extends EditRecord
{
    protected static string $resource = StateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->visible(function(){
                if(auth()->user()->is_superadmin == true){
                    return true;
                }
             }),
        ];
    }
}
