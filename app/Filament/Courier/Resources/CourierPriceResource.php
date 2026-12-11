<?php

namespace App\Filament\Courier\Resources;

use App\Enums\RoleEnum;
use App\Filament\Courier\Resources\CourierPriceResource\Pages;
use App\Filament\Courier\Resources\CourierPriceResource\Pages\CreateCourierPrice;
use App\Filament\Courier\Resources\CourierPriceResource\Pages\EditCourierPrice;
use App\Filament\Courier\Resources\CourierPriceResource\Pages\ListCourierPrices;
use App\Filament\Courier\Resources\CourierPriceResource\RelationManagers\CurrencyRatesRelationManager;
use App\Filament\Courier\Resources\CourierPriceResource\RelationManagers\ShippingTypesRelationManager;
use App\Models\Country;
use App\Models\CourierPrice;
use App\Models\Currency;
use App\Models\State;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
    
class CourierPriceResource extends Resource
{
    protected static ?string $model = CourierPrice::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-currency-dollar';
    // protected static string | \UnitEnum | null $navigationGroup = 'Settings';
    protected static ?string $modelLabel = 'Delivery Rate';
    protected static ?int $navigationSort = 1;

    public static function canEdit(Model $record):bool
    {
       
        if(!empty(auth()->user()->courier_id)){
                return true;
        }   
        return false;
    }

    public static function canCreate():bool
    {
       
        if(!empty(auth()->user()->courier_id)){
                return true;
        }   
        return false;
    }

    public static function shouldRegisterNavigation(): bool
    {   

        if(empty(auth()->user()->profile_status))
        {
            if(auth()->user()->role == RoleEnum::DevTeam->value){
                return true;
            }   
            return false;
        }
        else
        {
            if(auth()->user()->profile_status == false){
                 return false;
            }else{
                 return true;
            }
        }
    }
    
    public static function getNavigationGroup(): string | \UnitEnum | null
    {
        if(auth()->user()->role == RoleEnum::DevTeam->value){
            return 'Courier Settings';
        }
        return 'Settings';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->description(function () {
                        $courier_agent = auth()->guard('courier_agent')->user();
                        $courier = $courier_agent?->courier;
                        $courierName = e($courier->name ?? 'Courier Partner');

                        if ($courier && !empty($courier->logo)) {
                            $logoUrl = portal_storage_url($courier->logo);
                            $logoHtml = "<img src='{$logoUrl}' alt='{$courierName}' class='cs-logo-img' />";
                        } else {
                            $logoHtml = "
                                <div class='cs-logo-fallback'>
                                    <svg viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                                        <path stroke-linecap='round' stroke-linejoin='round' d='M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V3.75A1.125 1.125 0 0013.125 2.625H4.875A1.125 1.125 0 003.75 3.75v10.5' />
                                    </svg>
                                </div>
                            ";
                        }

                        return new HtmlString("
                            <div class='cs-desc-wrapper'>
                                <div class='cs-logo-box'>
                                    {$logoHtml}
                                </div>

                                <div class='cs-meta-box'>
                                    <div class='cs-header-line'>
                                        <span class='cs-title'>{$courierName}</span>
                                        <span class='cs-badge'>
                                            <span class='cs-badge-dot'></span>
                                            Active Carrier
                                        </span>
                                    </div>
                                    <p class='cs-subtitle'>Configure delivery service rates and coverage zones for this courier.</p>
                                </div>

                                <style>
                                    .cs-desc-wrapper {
                                        display: flex;
                                        align-items: center;
                                        gap: 14px;
                                        padding: 12px 16px;
                                        border-radius: 12px;
                                        margin: 8px 0 16px 0;
                                        background: linear-gradient(135deg, #fffbeb 0%, #fff7ed 50%, #ffffff 100%);
                                        border: 1px solid #fde68a;
                                        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
                                    }

                                    .dark .cs-desc-wrapper {
                                        background: linear-gradient(135deg, rgba(245, 158, 11, 0.12) 0%, rgba(39, 39, 42, 0.8) 50%, #18181b 100%);
                                        border-color: rgba(245, 158, 11, 0.25);
                                        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
                                    }

                                    .cs-logo-box {
                                        width: 48px;
                                        height: 48px;
                                        border-radius: 10px;
                                        background: #ffffff;
                                        border: 1px solid #e2e8f0;
                                        padding: 4px;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        flex-shrink: 0;
                                        overflow: hidden;
                                        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
                                    }

                                    .dark .cs-logo-box {
                                        background: #27272a;
                                        border-color: #3f3f46;
                                    }

                                    .cs-logo-img {
                                        width: 100%;
                                        height: 100%;
                                        object-fit: contain;
                                        border-radius: 6px;
                                    }

                                    .cs-logo-fallback {
                                        width: 100%;
                                        height: 100%;
                                        border-radius: 6px;
                                        background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%);
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        color: #ffffff;
                                    }

                                    .cs-logo-fallback svg {
                                        width: 22px;
                                        height: 22px;
                                    }

                                    .cs-meta-box {
                                        display: flex;
                                        flex-direction: column;
                                        gap: 3px;
                                    }

                                    .cs-header-line {
                                        display: flex;
                                        align-items: center;
                                        gap: 8px;
                                        flex-wrap: wrap;
                                    }

                                    .cs-title {
                                        font-size: 14.5px;
                                        font-weight: 700;
                                        color: #0f172a;
                                        letter-spacing: -0.2px;
                                    }

                                    .dark .cs-title {
                                        color: #f8fafc;
                                    }

                                    .cs-badge {
                                        display: inline-flex;
                                        align-items: center;
                                        gap: 5px;
                                        padding: 2px 8px;
                                        border-radius: 9999px;
                                        background: #ecfdf5;
                                        border: 1px solid #a7f3d0;
                                        color: #065f46;
                                        font-size: 10.5px;
                                        font-weight: 700;
                                        text-transform: uppercase;
                                        letter-spacing: 0.4px;
                                    }

                                    .dark .cs-badge {
                                        background: rgba(16, 185, 129, 0.15);
                                        border-color: rgba(16, 185, 129, 0.35);
                                        color: #34d399;
                                    }

                                    .cs-badge-dot {
                                        width: 6px;
                                        height: 6px;
                                        border-radius: 50%;
                                        background: #10b981;
                                        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.25);
                                    }

                                    .cs-subtitle {
                                        font-size: 12.5px;
                                        color: #64748b;
                                        margin: 0;
                                        line-height: 1.4;
                                    }

                                    .dark .cs-subtitle {
                                        color: #94a3b8;
                                    }
                                </style>
                            </div>
                        ");
                    })
                  ->schema([
                    Select::make('country_id')
                           ->options(Country::pluck('name','id'))
                           ->required()
                           ->live()
                           ->preload()
                           ->searchable(),
                    Select::make('state_id')
                          ->options(State::pluck('name','id'))
                          ->required()
                          ->live()
                          ->preload()
                          ->searchable()
                          ->visible(function(callable $get){
                                if($get('country_id') == 162){
                                    return true;
                                }else{
                                    return false;
                                }
                          }),
                    // Select::make('currency_id')
                    //         ->live()
                    //         ->options(Currency::where('active',true)->pluck('name','id'))
                    //         ->required()
                    //         ->label('Currency'),
                    // TextInput::make('price')
                    //           ->prefix(function(callable $get){
                    //               if($get('currency_id')){
                    //                   return Currency::where('id',$get('currency_id'))->first()?->code;
                    //               }else{
                    //                 return 'Select Currency';
                    //               }
                    //            })
                    //           ->numeric()
                    //           ->required()
                    //           ->label('Price'),
                    TextInput::make('courier_agent_id')->numeric()->hidden(),
                ])->columns(2)->columnSpanFull()
               
                 
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('country.name')->sortable()->searchable(),
                TextColumn::make('state.name')->sortable()->getStateUsing(function($record){
                    if($record->state_id == null){
                        return 'State Not Avaliable';
                    }else{
                        return $record->state->name;
                    }
                }),
                TextColumn::make('price')->sortable(),
                TextColumn::make('currency.name')->sortable(), 
                ToggleColumn::make('local')        
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                            ->visible(function(){
                                        if(!empty(auth()->user()->courier_id)){
                                                return true;
                                        }   
                                        return false;
                                    }),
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
            ShippingTypesRelationManager::class,
            CurrencyRatesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCourierPrices::route('/'),
            'create' => CreateCourierPrice::route('/create'),
            'edit' => EditCourierPrice::route('/{record}/edit'),
        ];
    }
    
}
