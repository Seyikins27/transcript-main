<?php

namespace App\Filament\DevTeam\Resources\Professions\Schemas;

use App\Models\ProfessionCategory;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProfessionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Create Profession')->schema([
                    Select::make('profession_category_id')
                            ->label('Profession Category')
                            ->options(ProfessionCategory::pluck('name','id'))
                            ->searchable()
                            ->required(),
                    TextInput::make('name')
                            ->label('Profession Name')
                            ->required(),
                    Toggle::make('active')
                            ->label('Status')
                            ->default(true)
                            ->required(),
                ])->columnSpanFull()->columns(2),
            ]);
    }
}
