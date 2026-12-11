<?php

namespace App\Filament\DevTeam\Resources\Currencies\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CurrencyInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    TextEntry::make('name'),
                    TextEntry::make('code'),
                    TextEntry::make('symbol'),
                    TextEntry::make('exchange_rate')
                        ->badge()
                        ->numeric(),
                    IconEntry::make('active')
                        ->boolean(),
                    TextEntry::make('created_at')
                        ->badge()
                        ->dateTime()
                        ->placeholder('-'),
                    TextEntry::make('updated_at')
                        ->badge()
                        ->dateTime()
                        ->placeholder('-'),
                ])->columnSpanFull()->columns(2),
            ]);
    }
}
