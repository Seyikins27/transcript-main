<?php

namespace App\Filament\Resources;

use App\Enums\RoleEnum;
use App\Filament\Resources\CourierAgentResource\Pages;
use App\Filament\Resources\CourierAgentResource\Pages\CreateCourierAgent;
use App\Filament\Resources\CourierAgentResource\Pages\EditCourierAgent;
use App\Filament\Resources\CourierAgentResource\Pages\ListCourierAgents;
use App\Models\Country;
use App\Models\CourierAgent;
use App\Models\State;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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
use Illuminate\Support\Facades\Hash;
use STS\FilamentImpersonate\Actions\Impersonate;

class CourierAgentResource extends Resource
{
    protected static ?string $model = CourierAgent::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-users';
    protected static string | \UnitEnum | null $navigationGroup = 'Users';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    TextInput::make('first_name')->disabledOn('edit'),
                    TextInput::make('last_name')->disabledOn('edit'),
                    TextInput::make('email')->disabledOn('edit'),
                    TextInput::make('phone')
                            ->visible(function( $operation){
                                if($operation === 'create'){
                                    return false;
                                }else{
                                    return true;
                                }
                            }),
                    Select::make('country_id')
                            ->searchable()
                            ->live()
                            ->label('Choose your Country of Residence')
                            ->options(Country::pluck('name','id'))
                            ->disabledOn('edit')
                            ->visible(function( $operation){
                                if($operation === 'create'){
                                    return false;
                                }else{
                                    return true;
                                }
                            }),
                    Select::make('state_id')
                            ->searchable()
                            ->options(State::pluck('name','id'))
                            ->label('Residence State')
                            ->live()
                            // ->required()
                            ->disabledOn('edit')
                            ->visible(function(callable $get,$operation){
                                $country_of_residence = Country::where('id',$get('country_id'))->first();
                                if($get('country_id') && !empty($country_of_residence) && $country_of_residence->code == 'NG')
                                {
                                   if($operation === 'create'){
                                     return false;
                                   }else{
                                     return true;
                                   }
                                }else{
                                    return false;
                                }
                        }),
                    Textarea::make('address')
                            ->visible(function( $operation){
                                if($operation === 'create'){
                                    return false;
                                }else{
                                    return true;
                                }
                            }),
                    Select::make('courier_id')
                        //    ->required()
                           ->relationship('courier','name')
                           ->preload()
                           ->searchable(),
                    TextInput::make('verification_code')->disabled(),
                    TextInput::make('verification_code_expires_at')->disabled(),
                    TextInput::make('password')
                                ->same('passwordConfirmation')
                                ->password()
                                ->revealable()
                                ->maxLength(30)
                                ->required(fn($operation) => $operation === 'create')
                                ->dehydrateStateUsing(fn ($state,$record) => $state === null ? $record->password : Hash::make($state))
                                ->label('Password')->live(),
                    TextInput::make('passwordConfirmation')
                                ->password()
                                ->revealable()
                                ->dehydrated(false)
                                ->maxLength(30)
                                ->required()
                                ->label('Confirm Password')
                                ->visible(fn(callable $get) => $get('password')),
                    Toggle::make('active'),
                ])->columns(2)->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('courier.name')
                           ->label('Courier Service')
                           ->badge()
                           ->color(function($record){
                               if($record->courier_id == null){
                                  return 'warning';
                               }
                               else{
                                   return 'success';
                               }
                           })
                           ->getStateUsing(function($record){
                               if($record->courier_id == null){
                                  return "Not Set";
                               }
                               else{
                                   return $record->courier?->name;
                               }
                           }),
                TextColumn::make('first_name')->searchable()->sortable(),
                TextColumn::make('last_name')->searchable()->sortable(),
                TextColumn::make('email')->searchable()->sortable(),
                TextColumn::make('phone'),
                TextColumn::make('address'),
                ToggleColumn::make('active'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                 Impersonate::make('impersonate')
                ->guard('courier_agent')
                ->redirectTo(route('filament.courier.pages.dashboard'))
                ->visible(fn() => auth()->user()->role == RoleEnum::DevTeam->value),
                EditAction::make(),
            ],position: RecordActionsPosition::BeforeColumns)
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
            'index' => ListCourierAgents::route('/'),
            'create' => CreateCourierAgent::route('/create'),
            'edit' => EditCourierAgent::route('/{record}/edit'),
        ];
    }
}
