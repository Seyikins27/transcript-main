<?php

namespace App\Filament\DevTeam\Resources\PaymentTypeResource\Pages;

use App\Filament\DevTeam\Resources\PaymentTypeResource;
use App\Models\PaymentType;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePaymentType extends CreateRecord
{
    protected static string $resource = PaymentTypeResource::class;

    public function mutateFormDataBeforeCreate(array $data): array
    {
        $response_data = PaymentType::mutate_form_data($data);
        return $response_data;
    }
    
}
