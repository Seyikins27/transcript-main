<?php

namespace App\Filament\DevTeam\Resources;

use Filament\Schemas\Schema;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\DevTeam\Resources\TranscriptRequestResource\Pages\ListTranscriptRequests;
use App\Filament\DevTeam\Resources\TranscriptRequestResource\Pages\CreateTranscriptRequest;
use App\Filament\DevTeam\Resources\TranscriptRequestResource\Pages\EditTranscriptRequest;
use App\Filament\DevTeam\Resources\TranscriptRequestResource\Pages\ViewTranscriptRequest;
use App\Enums\RoleEnum;
use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\MessagingModule;
use Filament\Resources\Resource;
use App\Models\TranscriptRequest;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\Summarizers\Sum;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\DevTeam\Resources\TranscriptRequestResource\Pages;
use App\Filament\DevTeam\Resources\TranscriptRequestResource\RelationManagers;

class TranscriptRequestResource extends Resource
{
    protected static ?string $model = TranscriptRequest::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-paper-airplane';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('messages')->getStateUsing(function($record){
                    // dd($record);
                    if(auth()->user()->role == RoleEnum::DevTeam->value || auth()->user()->role == RoleEnum::Admin->value || auth()->user()->role == RoleEnum::Dispatcher->value)
                    { 
                        $unread_messages =  MessagingModule::where(['transcript_request_id'=>$record->id,'read'=>0,'is_handler'=>false])->get()->count();
                    }else
                    {
                        $unread_messages =  MessagingModule::where(['transcript_request_id'=>$record->id,'read'=>0,'receiver'=>auth()->user()->id])->get()->count(); 
                    }
                     return $unread_messages;
                })->badge()->color('secondary'),
                TextColumn::make('payment_status')->getStateUsing(function($record){
                    if($record->payment_status == 0) {
                       return 'Pending Payment';
                    }else{
                        return 'Payment Successfull';
                    }
               })->badge()->color(function($record){
                   if($record->payment_status == 0){
                       return 'danger';
                   }else{
                       return 'success';
                   }
               }),
                TextColumn::make('requester.name')->label('Name')->searchable(['first_name','last_name','middle_name'])->sortable(),
                TextColumn::make('requester.matric_number')->label('Matric Number')->searchable(['matric_number'])->sortable()->searchable(),
                TextColumn::make('created_at')->label('Date of Request')->date()->searchable()->sortable(),
                TextColumn::make('handlers.name')
                           ->label('Handler Assigned')
                           ->visible(function(){
                                if(auth()->user()->role == RoleEnum::DevTeam->value || auth()->user()->role == RoleEnum::Admin->value || auth()->user()->role == RoleEnum::Dispatcher->value){
                                    return true;
                                }
                }),
                TextColumn::make('tracking_id')->searchable(),
                TextColumn::make('bucomms_status_label')
                    ->label('BUCOMMS Status')
                    ->badge()
                    ->getStateUsing(fn ($record): string => $record->bucomms_status_label ?: ($record->bucomms_sync_error ? 'Sync Error' : ($record->resolvedBucommsMemoId() ? 'Dispatched' : 'Not Dispatched')))
                    ->color(fn ($record): string => match ($record->bucomms_status) {
                        'completed', 'delivered', 'read' => 'success',
                        'declined' => 'danger',
                        'in_progress', 'awaiting_verification' => 'info',
                        default => $record->bucomms_sync_error ? 'warning' : 'gray',
                    }),
                TextColumn::make('transcript_type.name')->searchable()->sortable(),
                TextColumn::make('amount_payable')
                          ->summarize(Sum::make()->money('NGN',)),
                TextColumn::make('amount_paid')
                          ->summarize(Sum::make()->money('NGN',)),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                
                

                Action::make('reassign_handler')
                ->label('Re-Assign Handler')->color('info')
                ->schema([
                     Select::make('reassign')
                            ->label('Select Hander')
                            ->searchable()
                            ->required()
                            ->options(User::where(['role'=>RoleEnum::Handler->value])->pluck('first_name','id')),
                ])->visible(function($record){
                    if(auth()->user()->role == RoleEnum::DevTeam->value || auth()->user()->role == RoleEnum::Admin->value || auth()->user()->role == RoleEnum::Dispatcher->value){
                        if($record->status == true)
                        {
                          return false;
                        }else{
                           return true;
                        }
                    }
                })->fillForm(function($record){
                    return ['reassign'=>$record->handler];
                })->action(function(array $data,$record){
                    // dd($record->id);
                    DB::transaction(function()use($record, $data){
                        TranscriptRequest::where('id',$record->id)->update([
                             'handler'=>$data['reassign'],
                        ]);
                    });
                    Notification::make()
                    ->title('Successful!')
                    ->body('Request has been Re-Assigned successfully thank you.')
                    ->color('success')
                    ->send();
                }),
                 // Tables\Actions\EditAction::make(),
                ViewAction::make()->color('primary')->label('View Request')
            ],position:RecordActionsPosition::BeforeColumns)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTranscriptRequests::route('/'),
            'create' => CreateTranscriptRequest::route('/create'),
            'edit' => EditTranscriptRequest::route('/{record}/edit'),
            'view' => ViewTranscriptRequest::route('/{record}/view'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        if(auth()->user()->role == RoleEnum::DevTeam->value || auth()->user()->role == RoleEnum::Admin->value || auth()->user()->role == RoleEnum::Dispatcher->value)
        { 
            $unread_messages =  MessagingModule::where(['read'=>0,'is_handler'=>false])->get()->count();
        }else
        {
            $unread_messages =  MessagingModule::where(['read'=>0,'receiver'=>auth()->user()->id])->get()->count(); 
        }
         
        return $unread_messages;
    }
    public static function getNavigationBadgeColor(): ?string
    {
        return 'secondary';
    }

    protected function getTablePollingInterval(): ?string
    {
        return '5s';
    }

}
