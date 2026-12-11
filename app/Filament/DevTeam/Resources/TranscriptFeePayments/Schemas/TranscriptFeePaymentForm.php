<?php

namespace App\Filament\DevTeam\Resources\TranscriptFeePayments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TranscriptFeePaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Section::make()
                //   ->schema([
                //         TextInput::make('transcript_request_id')
                //             ->default(null),
                //         TextInput::make('payment_type_id')
                //             ->numeric()
                //             ->default(null),
                //         TextInput::make('payment_type_price_id')
                //             ->numeric()
                //             ->default(null),
                //         TextInput::make('currency')
                //             ->default(null),
                //         TextInput::make('amount_paid')
                //             ->numeric()
                //             ->default(null),
                //         TextInput::make('reference')
                //             ->default(null),
                //         TextInput::make('status')
                //             ->required()
                //             ->numeric()
                //             ->default(0),
                //         DateTimePicker::make('paid_at'),
                //         DateTimePicker::make('expires_at'),
                // ])->columnSpaFull()->columns(2),
            ]);
    }
}
