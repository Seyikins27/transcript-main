<?php

namespace App\Filament\DevTeam\Resources\ShippingTypes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ShippingTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    // Select::make('courier_price_id')
                    //     ->relationship('courierprices', 'name'),
                    TextInput::make('name')
                        ->required(),
                    TextInput::make('price')
                        ->required(),
                    Toggle::make('active')
                    ->required(),
              ])->columnSpanFull(),
            ]);
    }
}
