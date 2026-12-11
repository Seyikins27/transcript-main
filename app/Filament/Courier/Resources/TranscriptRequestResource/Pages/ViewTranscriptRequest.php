<?php

namespace App\Filament\Courier\Resources\TranscriptRequestResource\Pages;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Actions;
use App\Enums\DeliveryMode;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use App\Filament\Courier\Resources\TranscriptRequestResource;

class ViewTranscriptRequest extends ViewRecord implements HasInfolists
{
    use InteractsWithInfolists;

    protected static string $resource = TranscriptRequestResource::class;

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->record($this->record)
            ->components([
                Section::make('Basic Requesters Details')->schema([
                TextEntry::make('requester.name')->label('Name'),
                TextEntry::make('created_at')->label('Date of Request')->date()->badge(), 
                TextEntry::make('tracking_id')->label('Tracking ID'),
              ])->columns(3)->columnSpanFull(),
              Section::make("Delivery Details")->schema([
                TextEntry::make('destination_name')->label('Destination'),
                TextEntry::make('destination_address')->label('Destination Address'),
                // TextEntry::make('destination_email')->label('Destination Email'),
                TextEntry::make('country.name')->label('Destination Country'),
                TextEntry::make('state.name')->label('Destination State')
                         ->getStateUsing(function($record){
                            // dd($record);
                                 if(!empty($record->state_id)){
                                    return $record->state->name;
                                }else{
                                    return 'N/A';
                                }
                            }),
                TextEntry::make('price_log')->label('Price')->getStateUsing(function($record){
                    $price_log=$record->price_log;
                    return $price_log['courier'];
                })->prefix('NGN')
             ])->columns(2)->columnSpanFull()
          ]);

        
    }

}
