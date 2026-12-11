<?php

namespace App\Filament\DevTeam\Resources\Currencies\Pages;

use App\Filament\DevTeam\Resources\Currencies\CurrencyResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Http;

class CreateCurrency extends CreateRecord
{
    protected static string $resource = CurrencyResource::class;

    public function mutateFormDataBeforeCreate(array $data): array
    {
        $response = Http::get('https://open.er-api.com/v6/latest/USD');
        $rate = $response->json('rates.NGN');
        if(strtoupper($data['code'] == 'USD')){
            $data['exchange_rate'] = $rate;
        }
       return $data;
    }
}
