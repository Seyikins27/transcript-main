<?php

namespace App\Filament\DevTeam\Resources\ShippingTypes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ShippingTypeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 Section::make()->schema([
                    TextEntry::make('name')
                        ->label('Name')
                        ->placeholder('-'),
                    TextEntry::make('courier.name')
                        ->label('Courier')
                        ->placeholder('-'),
                    TextEntry::make('price')
                        ->label('Price')
                        ->placeholder('-'),
                    TextEntry::make('active')
                        ->label('Status')
                        ->placeholder('-')
                        ->badge()
                        ->color(fn($state) => $state ? 'success' : 'danger')
                        ->formatStateUsing(fn($state) => $state ? 'Active' : 'Inactive'),
                    TextEntry::make('created_at')
                        ->badge()
                        ->label('Created At')
                        ->placeholder('-')
                        ->formatStateUsing(fn($state) => \Carbon\Carbon::parse($state)->format('d-m-Y H:i:s')),
                    TextEntry::make('updated_at')
                        ->badge()
                        ->label('Updated At')
                        ->placeholder('-')
                        ->formatStateUsing(fn($state) => \Carbon\Carbon::parse($state)->format('d-m-Y H:i:s')),
                ])->columnSpanFull()->columns(2)
            ]);
    }
}
