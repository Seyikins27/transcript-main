<?php

namespace App\Filament\DevTeam\Resources\Professions\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProfessionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    TextEntry::make('profession_category.name')
                        ->label('Profession Category')
                        ->placeholder('-'),
                    TextEntry::make('name'),
                    IconEntry::make('active')
                        ->boolean(),
                    TextEntry::make('created_at')
                        ->dateTime()
                        ->placeholder('-'),
                    TextEntry::make('updated_at')
                        ->dateTime()
                        ->placeholder('-'),
                ])->columnSpanFull()->columns(2),
            ]);
    }
}
