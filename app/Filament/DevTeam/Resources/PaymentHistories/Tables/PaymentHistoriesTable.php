<?php

namespace App\Filament\DevTeam\Resources\PaymentHistories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class PaymentHistoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('transcript_request.tracking_id')
                    ->label('Transcript Tracking ID')
                    ->searchable(),
                TextColumn::make('provider.name')
                    ->label('Provider')
                    ->sortable(),
                TextColumn::make('payment_method')
                        ->sortable()
                        ->searchable(),
                TextColumn::make('transRef')
                    ->searchable(),
                TextColumn::make('debited_amount')
                    ->badge(),
                TextColumn::make('trans_amount')
                    ->badge(),
                TextColumn::make('transaction_date')
                    ->searchable(),
                IconColumn::make('status')
                    ->boolean(),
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
            ->recordActions([
                ViewAction::make(),
                // EditAction::make(),
            ],position:RecordActionsPosition::BeforeColumns)
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                ]),
            ]);
    }
}
