<?php

namespace App\Filament\Registry\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Registry\Resources\ResponseTemplateResource\Pages\ListResponseTemplates;
use App\Filament\Registry\Resources\ResponseTemplateResource\Pages\CreateResponseTemplate;
use App\Filament\Registry\Resources\ResponseTemplateResource\Pages\EditResponseTemplate;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\ResponseTemplate;
use Filament\Resources\Resource;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Tables\Columns\ToggleColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Registry\Resources\ResponseTemplateResource\Pages;
use App\Filament\Registry\Resources\ResponseTemplateResource\RelationManagers;

class ResponseTemplateResource extends Resource
{
    protected static ?string $model = ResponseTemplate::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string | \UnitEnum | null $navigationGroup = 'Final Response Templates';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        $operation  = $schema->getOperation();
        return $schema
            ->components([
                Section::make()->schema([
                    TextInput::make('title')->required(),
                    RichEditor::make('content')->required(),
                    Toggle::make('active'),
                    Toggle::make('is_general')
                    ->dehydrated()
                        ->disabled(function($record,$operation){
                        if($operation == 'edit'){
                            if(auth()->user()->id !== $record->user_id){
                                return true;
                            }else{
                                return false;
                            }
                        }else{
                            return false;
                        }
                    }),
                 ])->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable(),
                ToggleColumn::make('active'),
                ToggleColumn::make('is_general')
                 ->disabled(function($record){
                    if(auth()->user()->id !== $record->user_id){
                        return true;
                    }else{
                        return false;
                    }
                }),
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
            'index' => ListResponseTemplates::route('/'),
            'create' => CreateResponseTemplate::route('/create'),
            'edit' => EditResponseTemplate::route('/{record}/edit'),
        ];
    }
}
