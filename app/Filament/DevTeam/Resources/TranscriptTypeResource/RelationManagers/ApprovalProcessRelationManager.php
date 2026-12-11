<?php

namespace App\Filament\DevTeam\Resources\TranscriptTypeResource\RelationManagers;

use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Models\ApprovalProcess;
use App\Models\Approver;
use App\Models\TranscriptType;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ApprovalProcessRelationManager extends RelationManager
{
    protected static string $relationship = 'approval_process';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('approver_id')->label('Approvers')->required()->options(function(){
                    return Approver::where('active',1)->get()->pluck('name','id');
                })->searchable()->preload(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('approval_process')
            ->columns([
                TextColumn::make('approver.name'),
                TextColumn::make('order')->label('Order'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()->mutateDataUsing(function (CreateAction $action, array $data): array {
                    $transcript_type=$this->getOwnerRecord()->id;
                    $exists=ApprovalProcess::where(['transcript_type_id'=>$transcript_type,'approver_id'=>$data['approver_id']])->first();
                    $last_order=ApprovalProcess::where('transcript_type_id',$transcript_type)->max('order');
                    if($exists)
                    {
                      Notification::make()->title('The User already exists as an approver for this Transcript Type')
                      ->danger()
                      ->send();
                      $action->cancel();
                      $action->halt();
 
                    }
                    else
                    {
                       if($last_order==null)
                       {
                         $data['order']=1;
                       }
                       else
                       {
                         $data['order']=$last_order+1;
                       }
 
                    }
                    //dd($data);
                    return $data;
                 }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->reorderable('order') // <------ HERE
            ->defaultSort('order');
    }

   
}
