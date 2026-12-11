<?php

namespace App\Filament\Courier\Resources\CourierPriceResource\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ShippingTypesRelationManager extends RelationManager
{
    protected static string $relationship = 'shipping_types';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    TextInput::make('name')
                        ->default(null),
                    TextInput::make('price')
                        ->label('Price Rate')
                        ->helperText('This should be in Naira only')
                        ->numeric()
                        ->default(null)
                        ->prefix(function(RelationManager $livewire){
                            $parentRecord = $livewire->getOwnerRecord();
                            return $parentRecord->currency_rates()->whereHas('currency', fn($q) => $q->where('code', 'NGN'))->first()?->currency?->code;
                        }),
                    Toggle::make('active')
                        ->required(),
                ])->columnSpanFull()->columns(2),
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    TextEntry::make('name')
                        ->placeholder('-'),
                    TextEntry::make('price')
                        ->money(function(RelationManager $livewire){
                            $parentRecord = $livewire->getOwnerRecord();
                             return $parentRecord->currency->code;
                        })
                        ->placeholder('-'),
                    IconEntry::make('active')
                        ->boolean(),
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
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('price')
                    // ->money(function(RelationManager $livewire){
                    //         $parentRecord = $livewire->getOwnerRecord();
                    //         return $parentRecord->currency_rates()->whereHas('currency', fn($q) => $q->where('code', 'NGN'))->first()?->currency?->code;
                    //     })
                    ->money('NGN')
                    ->badge()
                    ->sortable(),
                IconColumn::make('active')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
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
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
