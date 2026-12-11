<?php

namespace App\Filament\Courier\Resources\CourierPriceResource\RelationManagers;

use App\Models\Currency;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CurrencyRatesRelationManager extends RelationManager
{
    protected static string $relationship = 'currency_rates';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                 Section::make()->schema([
                   Select::make('currency_id')
                            ->live()
                            ->required()
                            ->label('Currency')
                            ->options(function(RelationManager $livewire,$record) {
                                $parentRecord = $livewire->getOwnerRecord();
                                $usedCurrencyIds = $parentRecord
                                    ? $parentRecord->currency_rates()
                                        ->whereHas('currency', function ($query) {
                                            $query->whereIn('code', ['NGN', 'USD']);
                                        })
                                        ->pluck('currency_id')
                                        ->toArray()
                                    : [];
                                // Keep the currency currently being edited    
                                if ($record?->currency_id) {
                                    $usedCurrencyIds = array_diff(
                                        $usedCurrencyIds,
                                        [$record->currency_id]
                                    );
                                }
                                return Currency::where('active', true)
                                    ->whereNotIn('id', $usedCurrencyIds)
                                    ->pluck('name', 'id');
                            }),
                    TextInput::make('price')
                              ->prefix(function(callable $get){
                                  if($get('currency_id')){
                                      return Currency::where('id',$get('currency_id'))->first()?->code;
                                  }else{
                                    return 'Select Currency';
                                  }
                               })
                              ->numeric()
                              ->required()
                              ->label('Price')
               ])->columnSpanFull(),
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
               Section::make()->schema([
                   TextEntry::make('currency.name')
                       ->numeric()
                       ->placeholder('-'),
                   TextEntry::make('price')
                       ->badge()
                       ->placeholder('-'),
                   TextEntry::make('created_at')
                       ->badge()
                       ->dateTime()
                       ->placeholder('-'),
                   TextEntry::make('updated_at')
                       ->badge()
                       ->dateTime()
                       ->placeholder('-'),
                ])->columnSpanFull()->columns(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('price')
            ->columns([
                TextColumn::make('currency.name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('price')
                    ->badge()
                    ->searchable(),
                TextColumn::make('created_at')
                    ->badge()
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->badge()
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                             ->visible(function (RelationManager $livewire): bool {
                                $owner = $livewire->getOwnerRecord();
                                if($owner->currency_rates->count() == 0){
                                    return true;
                                }else{
                                    $currencies = $owner->currency_rates()
                                                    ->whereHas('currency', function ($query) {
                                                        $query->whereIn('code', ['NGN','USD']);
                                                    })
                                                    ->with('currency')
                                                    ->get();
                                    $hasNgn = $currencies->contains(fn ($price) => $price->currency->code === 'NGN');
                                    $hasUsd = $currencies->contains(fn ($price) => $price->currency->code === 'USD');
                                    if($hasNgn && $hasUsd){
                                        return false;
                                    }else{
                                        return true;
                                    }
                                }
                            }),
                // AssociateAction::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                // DissociateAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
