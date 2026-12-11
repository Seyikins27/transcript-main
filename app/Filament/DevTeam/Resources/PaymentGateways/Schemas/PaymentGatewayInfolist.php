<?php

namespace App\Filament\DevTeam\Resources\PaymentGateways\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentGatewayInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 Section::make()->schema([
                    TextEntry::make('name')
                        ->label('Name')
                        ->placeholder('-'),
                    TextEntry::make('class_name')
                        ->label('Class Name')
                        ->placeholder('-'),
                    TextEntry::make('code')
                        ->label('Code')
                        ->placeholder('-'),
                    TextEntry::make('api_key')
                        ->label('API Key')
                        ->placeholder('-'),
                    TextEntry::make('api_secret')
                        ->label('API Secret')
                        ->placeholder('-'),
                    TextEntry::make('test_api_url')
                        ->label('Test API URL')
                        ->placeholder('-'),
                    TextEntry::make('live_api_url')
                        ->label('Live API URL')
                        ->placeholder('-'),
                    TextEntry::make('ref_prefix')
                        ->label('Reference Prefix')
                        ->placeholder('-'),
                    IconEntry::make('test_mode')
                        ->boolean(),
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
}
