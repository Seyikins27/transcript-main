<?php

namespace App\Filament\DevTeam\Resources\PaymentHistories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PaymentHistoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // TextInput::make('transcript_request_id')
                //     ->default(null),
                // TextInput::make('payment_gateway_id')
                //     ->numeric()
                //     ->default(null),
                // TextInput::make('reference')
                //     ->required(),
                // Toggle::make('is_transcript_payment')
                //     ->required(),
                // Textarea::make('transaction_reference')
                //     ->required()
                //     ->columnSpanFull(),
                // TextInput::make('amount_paid')
                //     ->default(null),
                // TextInput::make('transaction_date')
                //     ->default(null),
                // Toggle::make('transaction_complete')
                //     ->required(),
                // TextInput::make('amount_to_be_paid')
                //     ->default(null),
                // Textarea::make('items_meta')
                //     ->default(null)
                //     ->columnSpanFull(),
            ]);
    }
}
