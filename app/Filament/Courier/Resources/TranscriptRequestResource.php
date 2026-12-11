<?php

namespace App\Filament\Courier\Resources;

use Filament\Schemas\Schema;
use Filament\Actions\ViewAction;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Actions\BulkActionGroup;
use App\Filament\Courier\Resources\TranscriptRequestResource\Pages\ManageTranscriptRequests;
use App\Filament\Courier\Resources\TranscriptRequestResource\Pages\ViewTranscriptRequest;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\MessagingModule;
use Filament\Resources\Resource;
use App\Models\TranscriptRequest;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Courier\Resources\TranscriptRequestResource\Pages;
use App\Filament\Courier\Resources\TranscriptRequestResource\RelationManagers;

class TranscriptRequestResource extends Resource
{
    protected static ?string $model = TranscriptRequest::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationLabel = 'Delivery Requests';
    public static ?string $label = 'Delivery Requests';


    public static function shouldRegisterNavigation(): bool
    { 
        if(!empty(auth()->user()) && auth()->user()->profile_status == false){
            return false;
        }else{
            return true;
        }
    }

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
              TextColumn::make('payment_status')->getStateUsing(function($record){
                    if($record->payment_status == 0) {
                       return 'Pending... Payment';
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
               TextColumn::make('created_at')->label('Date of Request')->date()->searchable()->sortable(),
               TextColumn::make('tracking_id')->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                                         ->label('view order')
                                         ->color('primary'),
                // Tables\Actions\DeleteAction::make(),
            ],position: RecordActionsPosition::BeforeColumns)
            ->toolbarActions([
                BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTranscriptRequests::route('/'),
            'view' => ViewTranscriptRequest::route('/{record}/view'),
        ];
    }
}
