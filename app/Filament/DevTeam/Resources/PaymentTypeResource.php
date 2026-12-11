<?php

namespace App\Filament\DevTeam\Resources;

use App\Enums\BillingInterval;
use App\Filament\DevTeam\Resources\PaymentTypeResource\Pages;
use App\Filament\DevTeam\Resources\PaymentTypeResource\Pages\CreatePaymentType;
use App\Filament\DevTeam\Resources\PaymentTypeResource\Pages\EditPaymentType;
use App\Filament\DevTeam\Resources\PaymentTypeResource\Pages\ListPaymentTypes;
use App\Filament\DevTeam\Resources\PaymentTypeResource\RelationManagers;
use App\Filament\DevTeam\Resources\PaymentTypeResource\RelationManagers\PricesRelationManager;
use App\Filament\DevTeam\Resources\PaymentTypeResource\RelationManagers\TranscriptRelationManager;
use App\Models\PaymentType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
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

class PaymentTypeResource extends Resource
{
    protected static ?string $model = PaymentType::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-adjustments-horizontal';
    protected static string | \UnitEnum | null $navigationGroup = 'Payment Settings';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Set Payment Type')->schema([
                    TextInput::make('name')->required(),
                    Select::make('billing_interval')
                              ->required()
                              ->live()
                              ->options(BillingInterval::class),
                    TextInput::make('duration')
                            ->required()
                            ->live()
                            ->numeric()
                            ->label(function(callable $get){
                                return $get('billing_interval')->name.' Payment';
                            })
                            ->placeholder('example 3, 6, 9, 12 ...')
                            ->prefix(function(callable $get){
                                return $get('billing_interval')->name;
                            })
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('required', filled($state));
                            })
                            ->visible(function(callable $get){
                                if($get('billing_interval') && $get('billing_interval')->value != 'one_time' && $get('billing_interval')->value != 'optional_fee'){
                                    return true;
                                }
                            }),
                    Toggle::make('required')
                           ->live()
                           ->helperText('Is the payment a compulsory payment?')
                           ->default(fn (callable $get) => filled($get('duration')))
                            ->afterStateHydrated(function ($component, $state, callable $get) {
                                if(filled($get('duration'))) {
                                    $component->state(true);
                                }
                            })
                            ->visible(function(callable $get){
                                if($get('billing_interval') && $get('billing_interval')->value == 'optional_fee'){
                                    return false;
                                }else{
                                    return true;
                                }
                            }),
                    RichEditor::make('description')
                               ->required()
                               ->columnSpanFull(),
                    Toggle::make('active')

                ])->columns(2)->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                            ->searchable(),
                TextColumn::make('slug')
                           ->sortable()
                           ->badge()
                           ->searchable(),
                ToggleColumn::make('required')
                              ->sortable(),
                ToggleColumn::make('active')
                             ->sortable()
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
            TranscriptRelationManager::class,
            PricesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPaymentTypes::route('/'),
            'create' => CreatePaymentType::route('/create'),
            'edit' => EditPaymentType::route('/{record}/edit'),
        ];
    }
}
