<?php

namespace App\Filament\DevTeam\Resources;

use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\DevTeam\Resources\OfficePositionResource\Pages\ListOfficePositions;
use App\Filament\DevTeam\Resources\OfficePositionResource\Pages\CreateOfficePosition;
use App\Filament\DevTeam\Resources\OfficePositionResource\Pages\EditOfficePosition;
use Filament\Forms;
use Filament\Tables;
use App\Services\Api;
use Filament\Tables\Table;
use App\Models\OfficePosition;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\DevTeam\Resources\OfficePositionResource\Pages;
use App\Filament\DevTeam\Resources\OfficePositionResource\RelationManagers;

class OfficePositionResource extends Resource
{
    protected static ?string $model = OfficePosition::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-building-office';
    protected static string | \UnitEnum | null $navigationGroup = 'System Configurations';
    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable()
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                  
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOfficePositions::route('/'),
            'create' => CreateOfficePosition::route('/create'),
            'edit' => EditOfficePosition::route('/{record}/edit'),
        ];
    }
}
