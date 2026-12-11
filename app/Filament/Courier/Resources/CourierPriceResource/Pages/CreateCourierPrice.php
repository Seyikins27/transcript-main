<?php

namespace App\Filament\Courier\Resources\CourierPriceResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Actions\Action;
use App\Filament\Courier\Resources\CourierPriceResource;
use App\Models\Country;

class CreateCourierPrice extends CreateRecord
{
    protected static string $resource = CourierPriceResource::class;

    // protected function getRedirectUrl(): string
    // {
    //     return $this->getResource()::getUrl('index');
    // }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $country=Country::where('id',$data['country_id'])->first();
        if($country->code=="NG")
        {
            $data['local']=1;
        }
        $data['courier_id'] = auth()->user()->courier_id;
        //dd($data);
        return $data;
    }


    // protected function getFormActions(): array
    // {
    //     return [

    //         Action::make('add_courier_price')
    //              ->action('add_courier_price')
    //              ->color('primary'),
    //      ];
    // }

    // public function add_courier_price()
    // {
    //      $this->validate();

    // }
}
