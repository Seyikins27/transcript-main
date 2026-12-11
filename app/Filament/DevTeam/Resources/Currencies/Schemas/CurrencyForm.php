<?php

namespace App\Filament\DevTeam\Resources\Currencies\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CurrencyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([   
                    TextInput::make('name')
                        ->required(),
                    TextInput::make('code')
                        ->required(),
                    TextInput::make('symbol')
                        ->required(),
                    TextInput::make('exchange_rate')
                        // ->required()
                        ->disabled(),
                    Toggle::make('active'),
                ])->columnSpanFull()->columns(2),
            ]);
    }
}
