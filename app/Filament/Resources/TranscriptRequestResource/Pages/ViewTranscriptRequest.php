<?php

namespace App\Filament\Resources\TranscriptRequestResource\Pages;

use App\Enums\DeliveryMode;
use App\Enums\RoleEnum;
use App\Filament\Infolists\Components\TranscriptRequestSummary;
use App\Filament\Resources\TranscriptRequestResource;
use App\Infolists\Components\ApprovalProgress;
use App\Infolists\Components\Messages;
use App\Models\MessagingModule;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;

class ViewTranscriptRequest extends ViewRecord implements HasInfolists
{
    use InteractsWithInfolists;
    protected static string $resource = TranscriptRequestResource::class;
    
    protected function getHeaderActions(): array
    {
        return [
            Action::make('Download Payment Receipt')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn ($record) => url('/payment/receipt/' . $record->id)) // Pass your record or parameter
                    ->openUrlInNewTab(),
            Action::make('Correspondence')->schema([
                TextInput::make('title')->required(),
                RichEditor::make('message')->required()
            ])->action(function($record, $data){
                  $message_data=[
                     'transcript_request_id'=>$record->id,
                     'title'=>$data['title'],
                     'sender'=> auth()->user()->id, //ucwords(auth()->user()->name),
                     'receiver'=> $record->handler, //ucwords($record->requester->name),
                     'message'=>$data['message'],
                     'sent_by'=>ucwords(auth()->user()->name),
                     'read'=>0,
                     'is_handler'=>false
                  ];
                  MessagingModule::create($message_data);
                  Notification::make()->title('Message Sent')->success()->send();
            }),   
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        MessagingModule::where(['transcript_request_id'=>$this->record->id,'receiver'=>auth()->user()->id])->update(['read'=>1]);
        return $schema
            ->record($this->record)
            ->components([
                Section::make('Final Response')->schema([
                         TextEntry::make('response')->html()
                      ])->collapsible()->visible(function($record){
                        if($record->status==1)
                        {
                            return true;
                        }
                        return false;
                    })->columnSpanFull(),
            Section::make('Transcript Request Summary')->schema([
                TranscriptRequestSummary::make('transcript_request'),
              ])
              ->footerActions([
                 Action::make('Download Payment Receipt')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn ($record) => url('/payment/receipt/' . $record->id)) // Pass your record or parameter
                    ->openUrlInNewTab(),
                ])
                // ->footerActionsColor('success')
                ->footerActionsAlignment(Alignment::End)
                ->columnSpanFull(),

            // Section::make("Transcript tracking Details")->schema([
            //    ApprovalProgress::make('tracking_id')->label('Tracking Status'),

            // ])->collapsible()
            // ->visible(function($record){
            //     if(isset($record) && $record->tracking_id !=null)
            //     {
            //         return true;
            //     }
            //     return false;
            // })
            // ->columnSpanFull()
            
        ]);
        
    }
}
