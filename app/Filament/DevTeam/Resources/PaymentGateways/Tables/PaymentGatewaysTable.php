<?php

namespace App\Filament\DevTeam\Resources\PaymentGateways\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class PaymentGatewaysTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->sortable(),
                ImageColumn::make('logo')
                            ->disk(fn () => portal_storage_disk())
                            ->height(50)
                            ->square(false)
                            ->circular(false)
                            ->extraImgAttributes([
                                'style' => 'object-fit: contain; width: auto; max-height: 50px;',
                            ]),
                // ImageColumn::make('logo')->disk('public')->imageHeight('50px')->imageWidth('50px'),
                ToggleColumn::make('test_mode')->sortable(),
                ToggleColumn::make('active')->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ],position:RecordActionsPosition::BeforeColumns)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
