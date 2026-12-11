<?php

namespace App\Filament\DevTeam\Resources\PaymentLogs\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                 ->schema([
                    TextEntry::make('transcript_request.transcript_type.name')
                        ->label('Transcript Type'),
                    TextEntry::make('payment_gateway.name')
                        ->label('Payment Gateway'),
                    TextEntry::make('amount')
                        ->numeric()
                        ->placeholder('-'),
                    TextEntry::make('amount_paid')
                        ->numeric()
                        ->placeholder('-'),
                    TextEntry::make('payment_reference')
                        ->placeholder('-'),
                    TextEntry::make('response')
                        ->placeholder('-'),
                    TextEntry::make('meta_info')
                        ->placeholder('-')
                        ->columnSpanFull(),
                    TextEntry::make('transaction_date')
                        ->dateTime()
                        ->placeholder('-'),
                    TextEntry::make('currency')
                        ->placeholder('-'),
                    IconEntry::make('verified')
                        ->boolean(),
                    TextEntry::make('created_at')
                        ->badge()
                        ->dateTime()
                        ->placeholder('-'),
                    TextEntry::make('updated_at')
                        ->badge()
                        ->dateTime()
                        ->placeholder('-'),
                ])->columns(2)->columnSpanFull()
            ]);
    }
}
