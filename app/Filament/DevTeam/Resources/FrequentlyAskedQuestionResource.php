<?php

namespace App\Filament\DevTeam\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\DevTeam\Resources\FrequentlyAskedQuestionResource\Pages\ListFrequentlyAskedQuestions;
use App\Filament\DevTeam\Resources\FrequentlyAskedQuestionResource\Pages\CreateFrequentlyAskedQuestion;
use App\Filament\DevTeam\Resources\FrequentlyAskedQuestionResource\Pages\EditFrequentlyAskedQuestion;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Toggle;
use App\Models\FrequentlyAskedQuestion;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\BooleanColumn;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\DevTeam\Resources\FrequentlyAskedQuestionResource\Pages;
use App\Filament\DevTeam\Resources\FrequentlyAskedQuestionResource\RelationManagers;

class FrequentlyAskedQuestionResource extends Resource
{
    protected static ?string $model = FrequentlyAskedQuestion::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static string | \UnitEnum | null $navigationGroup = 'System Configurations';
    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                        ->schema([
                            TextInput::make('question')
                               ->label('Question')
                               ->required()
                               ->maxLength(255),
                            Textarea::make('answer')
                               ->label('Answer')
                               ->required()
                               ->maxLength(1000),
                           
                            Toggle::make('active')
                               ->label('Active')
                               ->default(true),
                    ])->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                 TextColumn::make('question')
                    ->label('Question')
                    ->searchable()
                    ->sortable(),
                //  TextColumn::make('answer')
                //     ->label('Answer')
                //     ->limit(50)
                //     ->searchable(),
                 BooleanColumn::make('active')
                    ->label('Active')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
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
            'index' => ListFrequentlyAskedQuestions::route('/'),
            'create' => CreateFrequentlyAskedQuestion::route('/create'),
            'edit' => EditFrequentlyAskedQuestion::route('/{record}/edit'),
        ];
    }
}
