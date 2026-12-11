<?php

namespace App\Filament\DevTeam\Resources;

use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\DevTeam\Resources\ApproverResource\Pages\ListApprovers;
use App\Filament\DevTeam\Resources\ApproverResource\Pages\CreateApprover;
use App\Filament\DevTeam\Resources\ApproverResource\Pages\EditApprover;
use Filament\Forms;
use Filament\Tables;
use App\Models\Approver;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ToggleColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\DevTeam\Resources\ApproverResource\Pages;
use App\Filament\DevTeam\Resources\ApproverResource\RelationManagers;

class ApproverResource extends Resource
{
    protected static ?string $model = Approver::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-shield-check';
    protected static string | \UnitEnum | null $navigationGroup = 'Flow Process';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                 TextInput::make('name')->required(),
                 Select::make('office_position_id')->relationship('office_position','title')->required()->searchable()->preload(),
                 Toggle::make('active'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->sortable()->searchable(),
                TextColumn::make('office_position.title')->sortable()->searchable(),
                ToggleColumn::make('active'),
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
            'index' => ListApprovers::route('/'),
            'create' => CreateApprover::route('/create'),
            'edit' => EditApprover::route('/{record}/edit'),
        ];
    }
}
