<?php

namespace App\Filament\DevTeam\Resources;

use App\Filament\DevTeam\Resources\ProfessionCategoryResource\Pages;
use App\Filament\DevTeam\Resources\ProfessionCategoryResource\Pages\CreateProfessionCategory;
use App\Filament\DevTeam\Resources\ProfessionCategoryResource\Pages\EditProfessionCategory;
use App\Filament\DevTeam\Resources\ProfessionCategoryResource\Pages\ListProfessionCategories;
use App\Filament\DevTeam\Resources\ProfessionCategoryResource\RelationManagers;
use App\Models\ProfessionCategory;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProfessionCategoryResource extends Resource
{
    protected static ?string $model = ProfessionCategory::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-adjustments-vertical';
    protected static string | \UnitEnum | null $navigationGroup = 'System Configurations';
    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    TextInput::make('name')
                             ->required(),
                    Toggle::make('active'),
                ])->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                  TextColumn::make('name')->sortable()->searchable(),
                  ToggleColumn::make('active'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ],position:RecordActionsPosition::BeforeColumns)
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
            'index' => ListProfessionCategories::route('/'),
            'create' => CreateProfessionCategory::route('/create'),
            'edit' => EditProfessionCategory::route('/{record}/edit'),
        ];
    }
}
