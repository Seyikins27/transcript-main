<?php

namespace App\Filament\Courier\Resources\CourierPriceResource\Pages;

use App\Enums\RoleEnum;
use App\Filament\Courier\Resources\CourierPriceResource;
use App\Models\CourierPrice;
use Filament\Actions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListCourierPrices extends ListRecords
{
    protected static string $resource = CourierPriceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                         ->visible(function(){
                            if(!empty(auth()->user()->courier_id)){
                                    return true;
                            }   
                            return false;
                         }),
        ];
    }

    protected function getTableQuery(): ?Builder
    {
        $user_courier=auth()->user()->courier;
        if(auth()->user()->role == RoleEnum::DevTeam->value){
            return CourierPrice::query();
        }
        return CourierPrice::where('courier_id',$user_courier->id);
    }
}
