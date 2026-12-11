<?php

namespace App\Filament\Resources;

use App\Enums\AccessType;
use App\Enums\DeliveryMode;
use App\Enums\FeePaymentStatus;
use App\Enums\RequestType;
use App\Filament\Resources\TranscriptRequestResource\Pages;
use App\Filament\Resources\TranscriptRequestResource\Pages\CreateTranscriptRequest;
use App\Filament\Resources\TranscriptRequestResource\Pages\EditTranscriptRequest;
use App\Filament\Resources\TranscriptRequestResource\Pages\ListTranscriptRequests;
use App\Filament\Resources\TranscriptRequestResource\Pages\ViewTranscriptRequest;
use App\Models\Country;
use App\Models\Courier;
use App\Models\CourierPrice;
use App\Models\Currency;
use App\Models\MessagingModule;
use App\Models\PaymentGateway;
use App\Models\PaymentType;
use App\Models\State;
use App\Models\TranscriptFeePayment;
use App\Models\TranscriptRequest;
use App\Models\TranscriptType;
use App\Services\CustomActions;
use App\Services\CustomSchema;
use App\Services\Payments\Flutterwave;
use App\Services\TranscriptFacades;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Exceptions\Halt;
use Filament\Tables;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TranscriptRequestResource extends Resource
{
    protected static ?string $model = TranscriptRequest::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-paper-airplane';
    
    public static $status="";
    public ?array $data = [];

    public static function canEdit(Model $record):bool
    {

        if($record->payment_status == true)
        {
            return false;
        }
        else
        {
           return true;
        }

    }

    public static function shouldRegisterNavigation(): bool
    {   
        if(empty(auth()->user()))
        {
            return false;
        }
        else
        {
            if(auth()->user()->profile_status == false){
                 return false;
             }else{
                 return true;
             }

        }
 
    }
 
    public static function form(Schema $schema): Schema
    {
         
        $operation = $schema->getOperation();
        // if($operation === 'edit')
        // { 
        //     if($schema->model->payment_status == true)
        //     {
        //        return abort('403');
        //     }
        // }
        $schema->fill();
        return $schema->components([
                  Wizard::make([
                    CustomSchema::create_request_step(),
                    CustomSchema::request_delivery_step(),
                    CustomSchema::request_make_payment_step(),                    
                  ])->columnSpanFull()
                    ->startOnStep(function($operation,$record){
                        if($operation === 'create'){
                            return 1;
                        }elseif($operation === 'edit' && $record->courier_id === null){
                            return 2; 
                        }elseif($record->courier_id != null && $operation === 'edit'){
                           return 3;
                        }
                    }),
              
         ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('messages')->getStateUsing(function($record){
                     $unread_messages =  MessagingModule::where(['transcript_request_id'=>$record->id,'read'=>0,'receiver'=>auth()->user()->id])->get()->count(); 
                      return $unread_messages;
                 })->badge()->color('secondary'),
                TextColumn::make('payment_status')->getStateUsing(function($record){
                     if($record->payment_status == 0) {
                        return 'Not Paid';
                     }else{
                         return 'Payment Successfull';
                     }
                })->badge()
                  ->color(function($record){
                    if($record->payment_status == 0){
                        return 'warning';
                    }else{
                        return 'success';
                    }
                }),
                
                TextColumn::make('tracking_id')
                          ->searchable(),
                TextColumn::make('transcript_type.name')
                          ->searchable()
                          ->sortable(),
                TextColumn::make('amount_payable'),
                        //    ->getStateUsing(function ($query) {
                        //         $total = (float) $query->sum('amount_payable');
                        //         $transcriptTypeId = (clone $query)->value('transcript_type_id');
                        //         $currencyCode = 'NGN'; 
                        //         if ($transcriptTypeId) {
                        //             $transcriptType =  TranscriptType::with('currency')->find($transcriptTypeId);
                        //             $currencyCode = $transcriptType?->currency?->code ?? 'NGN';
                        //         }
                        //         return number_format($total, 2) . ' ' . $currencyCode;
                        //     }),
                    // ->summarize(
                    //         Summarizer::make()
                    //             ->label('Total')
                    //             ->using(function ($query) {
                    //                 $total = (float) $query->sum('amount_payable');
                    //                 $transcriptTypeId = (clone $query)->value('transcript_type_id');
                    //                 $currencyCode = 'NGN'; 
                    //                 if ($transcriptTypeId) {
                    //                     $transcriptType = \App\Models\TranscriptType::with('currency')->find($transcriptTypeId);
                    //                     $currencyCode = $transcriptType?->currency?->code ?? 'NGN';
                    //                 }
                    //                 return number_format($total, 2) . ' ' . $currencyCode;
                    //             })
                    //         ),
                TextColumn::make('amount_paid')
                          ->summarize(
                            Summarizer::make()
                                ->label('Total')
                                ->using(function($query){
                                    $total = (float) $query->sum('amount_paid');
                                    $transcriptTypeId = (clone $query)->value('transcript_type_id');
                                    $currencyCode = 'NGN'; 
                                    if ($transcriptTypeId) {
                                        $transcriptType = \App\Models\TranscriptType::with('currency')->find($transcriptTypeId);
                                        $currencyCode = $transcriptType?->currency?->code ?? 'NGN';
                                    }
                                    return number_format($total, 2) . ' ' . $currencyCode;
                                })
                            ),
                // TextColumn::make('transcript_type.currency.code')
                //           ->label('Date of Request')
                //           ->searchable()
                //           ->sortable(),
                TextColumn::make('request_date')
                          ->badge()
                          ->label('Date of Request')
                          ->date()
                          ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->button()
                    ->color(function($record){
                        if($record->payment_status == 0)
                        {
                            return 'warning';
                        }else{
                            return 'success';
                        }
                    })
                     ->label('Make payment')
                     ->icon('heroicon-o-clock')
                     ->visible(function($record){
                        if($record->payment_status == false)
                        {
                            return true;
                        }
                     }),
                ViewAction::make()
                        ->label('View Request')
                        ->button()
                        ->color('primary')
                        ->color('primary')
                        ->visible(function($record){
                            if($record->payment_status == true)
                            {
                                return true;
                            }
                        }),
            ],position: RecordActionsPosition::BeforeColumns)
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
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
        $unread_messages =  MessagingModule::where(['read'=>0,'receiver'=>auth()->user()->id])->get()->count(); 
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
