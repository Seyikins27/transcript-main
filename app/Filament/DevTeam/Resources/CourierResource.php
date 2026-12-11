<?php

namespace App\Filament\DevTeam\Resources;

use App\Filament\DevTeam\Resources\CourierResource\Pages;
use App\Filament\DevTeam\Resources\CourierResource\Pages\CreateCourier;
use App\Filament\DevTeam\Resources\CourierResource\Pages\EditCourier;
use App\Filament\DevTeam\Resources\CourierResource\Pages\ListCouriers;
use App\Filament\DevTeam\Resources\CourierResource\RelationManagers;
use App\Filament\DevTeam\Resources\CourierResource\RelationManagers\AgentRelationManager;
use App\Models\Country;
use App\Models\Courier;
use App\Models\State;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class CourierResource extends Resource
{
    protected static ?string $model = Courier::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationLabel = 'Courier Services';
    protected static string | \UnitEnum | null $navigationGroup = 'Courier Settings';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                        TextInput::make('name')->required(),
                        TextInput::make('code')->required(),
                        Toggle::make('is_internal')->label('Internal Courier Service')->live(),
                        FileUpload::make('logo')
                                   ->label('Courier Logo')
                                   ->required()
                                   ->directory('courier-images')
                                   ->image()
                                   ->disk(fn () => portal_storage_disk()),
                        Section::make('Internal Information Details')
                            ->visible(function(Get $get){
                                if($get('is_internal'))
                                {
                                    return true;
                                }
                                return false;
                            })
                            ->schema([
                                Group::make()
                                ->statePath('internal_info')
                                ->schema([
                                    TextInput::make('email')->email()->required(),
                                    TextInput::make('destination')->required(),
                                    Select::make('country')
                                    ->live()
                                    ->preload()
                                    ->searchable()
                                    ->options(Country::all()->pluck('name','id')),
                                    Select::make('state')->options(function(){
                                        return State::all()->pluck('name','id');
                                    })->required()->live()
                                    ->visible(function(Get $get){
                                        if($get('country')!=null)
                                        {
                                            $country=Country::find($get('country'));
                                            if($country->code == "NG"){
                                                return true;
                                            }
                                        }
                                        return false;
                                    })->preload()->searchable()->label('State'),
                                    Textarea::make('address')->required()
                                ])->columns(2)->columnSpanFull(),
            
                        ])->columnSpanFull(),
                        Toggle::make('active'),
                ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->sortable()->searchable(),
                ImageColumn::make('logo')->disk(fn () => portal_storage_disk())->imageHeight('50px')->imageWidth('50px'),    
                TextColumn::make('code')->sortable(),
                ToggleColumn::make('is_internal')->sortable(),
                ToggleColumn::make('active')->sortable(),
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
            AgentRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCouriers::route('/'),
            'create' => CreateCourier::route('/create'),
            'edit' => EditCourier::route('/{record}/edit'),
        ];
    }
}
