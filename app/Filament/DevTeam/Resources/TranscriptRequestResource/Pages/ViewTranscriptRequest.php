<?php

namespace App\Filament\DevTeam\Resources\TranscriptRequestResource\Pages;

use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use App\Enums\DeliveryMode;
use App\Enums\RequestType;
use App\Enums\RoleEnum;
use App\Services\BucommsService;
use App\Services\NotificationDispatcher;
use Filament\Forms\Form;
use App\Models\SchoolDetail;
use Filament\Actions\Action;
use App\Models\MessagingModule;
use App\Models\ResponseTemplate;
use Illuminate\Contracts\View\View;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use App\Infolists\Components\Messages;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Placeholder;
use Filament\Actions\Action as HeaderAction;
use Filament\Infolists\Components\TextEntry;
use App\Infolists\Components\ApprovalProgress;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use App\Filament\DevTeam\Resources\TranscriptRequestResource;

class ViewTranscriptRequest extends ViewRecord implements HasInfolists
{
    use InteractsWithInfolists;

    protected static string $resource = TranscriptRequestResource::class;

    public ?array $data = [];
    public $response;

    protected function getHeaderActions(): array
    {
        return [
            HeaderAction::make('Approve')
            ->requiresConfirmation()
            ->modalHeading('Approve Trasncript Request')
            ->modalDescription('Confirm the approval of this request')
            ->modalSubmitActionLabel('Yes, Confirm')
            ->action(function($record){
                $update_data=[
                   'approved_by_registrar'=>1
                ];
                $record->update($update_data);
                if ($record->courier_agent) {
                    SendCourierDeliveryNotification::dispatch($record->courier_agent->email,$record->courier_agent->name,$record->country?->name,$record->state?->name);
                }
                if ($record->requester) {
                    NotificationDispatcher::sendActivity(
                        $record->requester,
                        'registrar_approved',
                        'Transcript Approved by Registrar',
                        "Your transcript request ({$record->tracking_id}) has been approved by the Registrar and is moving to dispatch.",
                        route('portal.requests.show', $record),
                        'View Progress',
                        ['transcript_request_id' => $record->id]
                    );
                }

                Notification::make()
                ->title('Successful!')
                ->body('Request has been Approved successfully thank you.')
                ->color('success')
                ->send();
           })
           ->visible(function($record){
               if($record->approved_by_registrar || ! auth()->user()?->is_registrar)
               {
                   return false;
               }

               $tracking = app(BucommsService::class)->syncMemoTracking($record);
               if (! is_array($tracking)) {
                   return false;
               }

               $summary = $tracking['tracking_summary'] ?? [];
               if (! empty($summary['is_completed']) || ! empty($summary['has_reached_final_recipient'])) {
                   return true;
               }

               $steps = $tracking['workflow_steps'] ?? [];
               if (empty($steps)) {
                   return false;
               }

               $lastStep = end($steps);

               return (int) ($lastStep['status'] ?? 0) === 1;
           })->color('success'),
            HeaderAction::make('dispatch_bucomms')
                ->label('Dispatch to BUCOMMS')
                ->icon('heroicon-o-paper-airplane')
                ->color('warning')
                ->requiresConfirmation()
                ->visible(fn ($record): bool => $record->resolvedBucommsMemoId() === null && app(BucommsService::class)->isConfigured())
                ->action(function ($record): void {
                    $result = app(BucommsService::class)->dispatchForTranscriptRequest($record);
                    $record->refresh();

                    if (! empty($result['status'])) {
                        Notification::make()
                            ->title('Dispatched to BUCOMMS')
                            ->body('Memo ID: ' . ($result['memo_id'] ?? $record->bucomms_memo_id))
                            ->success()
                            ->send();
                    } else {
                        Notification::make()
                            ->title('BUCOMMS Dispatch Failed')
                            ->body($result['message'] ?? 'Unable to dispatch communication to BUCOMMS.')
                            ->danger()
                            ->send();
                    }
                }),
            HeaderAction::make('sync_bucomms')
                ->label('Refresh BUCOMMS Status')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->visible(fn ($record): bool => $record->resolvedBucommsMemoId() !== null && app(BucommsService::class)->isConfigured())
                ->action(function ($record): void {
                    $tracking = app(BucommsService::class)->syncMemoTracking($record, force: true);
                    $record->refresh();

                    if (is_array($tracking)) {
                        Notification::make()
                            ->title('BUCOMMS Status Refreshed')
                            ->body('Current status: ' . ($record->bucomms_status_label ?? 'Synced'))
                            ->success()
                            ->send();
                    } else {
                        Notification::make()
                            ->title('BUCOMMS Refresh Failed')
                            ->body($record->bucomms_sync_error ?? 'Could not fetch latest status from BUCOMMS.')
                            ->warning()
                            ->send();
                    }
                }),
            HeaderAction::make('Correspondence')->schema([
                TextInput::make('title')->required(),
                RichEditor::make('message')->required()
            ])->action(function($record, $data){
                //    dd(ucwords(auth()->user()->name));
                  $message_data=[
                     'transcript_request_id'=>$record->id,
                     'title'=>$data['title'],
                     'sender'=> $record->handler, //ucwords(auth()->user()->name),
                     'receiver'=> $record->requester->id, //ucwords($record->requester->name),
                     'message'=>$data['message'],
                     'sent_by'=>ucwords(auth()->user()->name),
                     'read'=>0,
                     'is_handler'=>true
                  ];
                  MessagingModule::create($message_data);
                  if ($record->requester) {
                      NotificationDispatcher::sendActivity(
                          $record->requester,
                          'handler_message_received',
                          'New Message from Registry',
                          "You received a new message regarding transcript request {$record->tracking_id}: {$data['title']}",
                          route('portal.requests.show', $record) . '#messages',
                          'Read Message',
                          ['transcript_request_id' => $record->id]
                      );
                  }
                  Notification::make()->title('Message Sent')->success()->send();
            }),
            HeaderAction::make('Final Response')
                ->label(function($record){
                    if($record->status==1)
                    {
                        return "Edit Response";
                    }
                })
                ->color('success')
                ->schema([
                     Select::make('response_template')->options(ResponseTemplate::where(['active'=>true,'user_id'=>auth()->user()->id])->orWhere('is_general',true)->pluck('title','id'))
                             ->preload()
                             ->live()
                             ->afterStateUpdated(function(Set $set, $state){
                                $set('response',function(Get $get) use ($state){
                                    $template = ResponseTemplate::where('id',$get('response_template'))->first();
                                    if(isset($template)){
                                        return $template->content;
                                     }else{
                                        return null;
                                     }
                                });
                             }),

                            //  ->visible(function($record){
                            //     if($record->response==null)
                            //     {
                            //         return true;
                            //     } 
                            //  }),

                     RichEditor::make('response')->required()->default(function($record,callable $get){
                        if($record->response!=null)
                        { 
                            return $record->response;
                        } 
                     })->live()->dehydrated()
                        
                ])
                ->action(function($record, $data){
                    $update_data=[
                        'status'=>1,
                        'response'=>$data['response']
                    ];
                    $record->update($update_data);
                    if ($record->requester) {
                        NotificationDispatcher::sendActivity(
                            $record->requester,
                            'request_completed',
                            'Transcript Request Completed',
                            "Your transcript request ({$record->tracking_id}) has been completed and a final response has been posted.",
                            route('portal.requests.show', $record),
                            'View Response',
                            ['transcript_request_id' => $record->id]
                        );
                    }
                    Notification::make()->title('Request Completed Successfully')->success()->send();

                })
                ->visible(function($record){
                    if($record->approved_by_registrar==1)
                    {   
                        return true;
                    }
                    return false;
                })
                
        ];
    }
    
    public function infolist(Schema $schema): Schema
    {
        //dd($this->record);
        MessagingModule::where(['transcript_request_id'=>$this->record->id,'receiver'=>$this->record->handler])->update(['read'=>1]);
        return $schema
            ->record($this->record)
            ->components([
                Section::make('Correspondence')
                    ->description('Check Message Correspondence')
                    ->schema([
              Messages::make('id')->label(''),
            ])->collapsed()->columnSpanFull(),
            Section::make('Basic Request Details')->schema([
              TextEntry::make('requester.name')->label('Name'),
              TextEntry::make('requester.school.graduation_status')->label('Graduaton Year')->getStateUsing(function($record){
                //    dd($record->requester_id);
                   $school_detail = SchoolDetail::where('requester_id',$record->requester_id)->first();
                   if(isset($school_detail->graduation_status) && $school_detail->graduation_status == 1){
                        return date('M-d-Y', strtotime($school_detail->graduation_year));
                   }else{
                       return 'Yet to Graduate';
                   }
              })->badge(),
              TextEntry::make('requester.school.program.name')->label('Program'),
              TextEntry::make('requester.matric_number')->label('Matric Number'),
              TextEntry::make('created_at')->label('Date of Request')->date()->badge(), 
              TextEntry::make('tracking_id')->label('Tracking ID'),
              TextEntry::make('bucomms_memo_id')->label('BUCOMMS Memo ID')->placeholder('Not Dispatched'),
              TextEntry::make('bucomms_status_label')->label('BUCOMMS Status')->badge()->placeholder('Pending Sync'),
              TextEntry::make('transcript_type.name'),
              TextEntry::make('amount_payable')->money('NGN'),
              TextEntry::make('handlers.name')->label('Transcript Handler')
            ])->columns(3)->columnSpanFull(),
            Section::make("Destination Details")->schema([
                TextEntry::make('destination_name')->label('Destination Name (institution)'),
                TextEntry::make('destination_email')->label('Destination Email (institution)'),
                TextEntry::make('destination_address')->label('Destination Address'),
                TextEntry::make('country.name')->label('Destination Country'),
                TextEntry::make('state.name')->label('Destination State'),
                TextEntry::make('delivery_method')->getStateUsing(function($record){
                      if($record->delivery_method == DeliveryMode::Electronic->value || $record->request_type == RequestType::Internal->value){
                        return 'Electronic';
                      }else{
                        return 'Courier';
                      }
                })->label('Delivery Method'),
            ])->columns(3)->columnSpanFull(),

            Section::make("Transcript tracking Details")->schema([
                ApprovalProgress::make('tracking_id')->label('Tracking Status'),

            ])->collapsible()
            ->visible(function($record){
                return isset($record) && (
                    $record->resolvedBucommsMemoId() !== null
                    || ! empty($record->bucomms_tracking_data)
                    || ! empty($record->bucomms_sync_error)
                );
            })
            ->columnSpanFull()
            
        ]);
        
    }

}
