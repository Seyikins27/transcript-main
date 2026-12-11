<?php

namespace App\Filament\DevTeam\Resources\TranscriptTypeResource\RelationManagers;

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

class TranscriptPricesRelationManager extends RelationManager
{
    protected static string $relationship = 'transcriptPrices';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    Select::make('currency_id')
                            ->label('Currency')
                            ->live()
                            ->required()
                            ->options(function(RelationManager $livewire,$record) {
                                $parentRecord = $livewire->getOwnerRecord();
                                $usedCurrencyIds = $parentRecord
                                    ? $parentRecord->transcriptPrices()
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
                    TextInput::make('amount')
                        ->prefix(function(callable $get){
                            if($get('currency_id')){
                                $currency = Currency::where('id',$get('currency_id'))->first();
                                if($currency && strtoupper($currency->code) == 'NGN'){
                                  return 'NGN';
                                }else{
                                    return 'USD';
                                }
                            }
                        })
                        ->required()
                        ->numeric(),
               ])->columns(1)->columnSPanFull()
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('currency.name')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('amount')
                    ->numeric()
                     ->prefix(function(callable $get){
                            if($get('currency_id')){
                                $currency = Currency::where('id',$get('currency_id'))->first();
                                if($currency && strtoupper($currency->code) == 'NGN'){
                                  return 'NGN';
                                }else{
                                    return 'USD';
                                }
                            }
                        }),
                TextEntry::make('created_at')
                    ->badge()
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->badge()
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('amount')
            ->columns([
                TextColumn::make('currency.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('amount')
                    ->numeric()
                    ->sortable(),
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
                                if($owner->transcriptPrices->count() == 0){
                                    return true;
                                }else{
                                    $currencies = $owner->transcriptPrices()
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
