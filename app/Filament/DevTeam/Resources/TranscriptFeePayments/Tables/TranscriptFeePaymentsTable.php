<?php

namespace App\Filament\DevTeam\Resources\TranscriptFeePayments\Tables;

use App\Enums\FeePaymentStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class TranscriptFeePaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('transcript_request.transcript_type.name')
                    ->searchable(),
                TextColumn::make('payment_type.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('payment_type_price.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('currency')
                    ->searchable(),
                TextColumn::make('amount_paid')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('reference')
                    ->badge()
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->sortable()
                    ->getStateUsing(function($record){
                        if($record->status == FeePaymentStatus::Pending->value){
                            return 'Pending Payment';
                        }elseif($record->status == FeePaymentStatus::Paid->value){
                            return 'Paid Successfully';
                        }else{
                            return 'Failed Payment';
                        }
                    })
                    ->color(function($record){
                        if($record->status == FeePaymentStatus::Pending->value){
                            return 'warning';
                        }elseif($record->status == FeePaymentStatus::Paid->value){
                            return 'success';
                        }else{
                            return 'danger';
                        }
                    }),
                TextColumn::make('paid_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('expires_at')
                    ->dateTime()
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
