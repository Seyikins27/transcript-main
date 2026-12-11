<?php

namespace App\Filament\DevTeam\Resources;

use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\DevTeam\Resources\ApprovalProcessResource\Pages\ListApprovalProcesses;
use App\Filament\DevTeam\Resources\ApprovalProcessResource\Pages\CreateApprovalProcess;
use App\Filament\DevTeam\Resources\ApprovalProcessResource\Pages\EditApprovalProcess;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\ApprovalProcess;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\DevTeam\Resources\ApprovalProcessResource\Pages;
use App\Filament\DevTeam\Resources\ApprovalProcessResource\RelationManagers;
use Filament\Tables\Filters\SelectFilter;

class ApprovalProcessResource extends Resource
{
    protected static ?string $model = ApprovalProcess::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-check-circle';

    protected static string | \UnitEnum | null $navigationGroup = 'Flow Process';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('approver_id')->relationship('approver','name')->required(),
                Select::make('transcript_type_id')->relationship('transcript_type','name')->required(),
                TextInput::make('order')->required()->placeholder('example: 1,2,3,4,5'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('approver.name')->sortable(),
                TextColumn::make('transcript_type.name')->sortable()->searchable(),
                TextColumn::make('order')->sortable(),
            ])
            ->filters([
                SelectFilter::make('transcript_type')
                ->relationship('transcript_type','name')
                ->searchable()
                ->multiple()
                ->preload()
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
            'index' => ListApprovalProcesses::route('/'),
            'create' => CreateApprovalProcess::route('/create'),
            'edit' => EditApprovalProcess::route('/{record}/edit'),
        ];
    }
}
