<?php

namespace App\Filament\DevTeam\Resources\PaymentGateways\Pages;

use App\Filament\DevTeam\Resources\PaymentGateways\PaymentGatewayResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePaymentGateway extends CreateRecord
{
    protected static string $resource = PaymentGatewayResource::class;
}
