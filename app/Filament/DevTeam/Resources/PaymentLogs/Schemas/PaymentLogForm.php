<?php

namespace App\Filament\DevTeam\Resources\PaymentLogs\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Section::make()
                //   ->schema([
                    // TextInput::make('transcript_request_id')
                    // ->default(null),
                    // TextInput::make('provider_id')
                    //     ->numeric()
                    //     ->default(null),
                    // TextInput::make('amount')
                    //     ->numeric()
                    //     ->default(null),
                    // TextInput::make('amount_paid')
                    //     ->numeric()
                    //     ->default(null),
                    // TextInput::make('payment_reference')
                    //     ->default(null),
                    // TextInput::make('response')
                    //     ->default(null),
                    // Textarea::make('meta_info')
                    //     ->default(null)
                    //     ->columnSpanFull(),
                    // DateTimePicker::make('transaction_date'),
                    // TextInput::make('currency')
                    //     ->default(null),
                    // Toggle::make('verified')
                    //     ->required(),
                    // ])->columns(2)->columnSpanFull()
            ]);
    }
}
