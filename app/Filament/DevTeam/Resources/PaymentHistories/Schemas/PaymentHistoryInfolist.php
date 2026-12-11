<?php

namespace App\Filament\DevTeam\Resources\PaymentHistories\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentHistoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    TextEntry::make('transcript_request_id')
                        ->placeholder('-'),
                    TextEntry::make('provider.name')
                        ->label('Provider')
                        ->placeholder('-'),
                    TextEntry::make('reference'),
                    IconEntry::make('is_transcript_payment')
                        ->boolean(),
                    TextEntry::make('transaction_reference')
                        ->columnSpanFull(),
                    TextEntry::make('amount_paid')
                        ->placeholder('-'),
                    TextEntry::make('transaction_date')
                        ->placeholder('-'),
                    IconEntry::make('transaction_complete')
                        ->boolean(),
                    TextEntry::make('amount_to_be_paid')
                        ->placeholder('-'),
                    TextEntry::make('items_meta')
                        ->placeholder('-')
                        ->columnSpanFull(),
                    TextEntry::make('created_at')
                        ->badge()
                        ->dateTime()
                        ->placeholder('-'),
                    TextEntry::make('updated_at')
                        ->badge()
                        ->dateTime()
                        ->placeholder('-'),

                ])->columnsSpanFull()->columns(2)
            ]);
    }
}
