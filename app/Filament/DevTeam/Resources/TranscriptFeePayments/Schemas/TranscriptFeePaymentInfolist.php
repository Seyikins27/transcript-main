<?php

namespace App\Filament\DevTeam\Resources\TranscriptFeePayments\Schemas;

use App\Enums\FeePaymentStatus;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TranscriptFeePaymentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextEntry::make('transcript_request.transcript_type.name')
                            ->placeholder('-'),
                        TextEntry::make('payment_type.name')
                            ->placeholder('-'),
                        TextEntry::make('payment_type_price.name')
                            ->placeholder('-'),
                        TextEntry::make('currency')
                            ->placeholder('-'),
                        TextEntry::make('amount_paid')
                            ->numeric()
                            ->placeholder('-'),
                        TextEntry::make('reference')
                            ->placeholder('-'),
                        TextEntry::make('status')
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
                        TextEntry::make('paid_at')
                            ->badge()
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('expires_at')
                            ->badge()
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('created_at')
                            ->badge()
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->badge()
                            ->dateTime()
                            ->placeholder('-'),
                  ])->columnSpaFull()->columns(2),
            ]);
    }
}
