<?php

namespace App\Filament\Resources\TranscriptRequestResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Schemas\Components\Tabs\Tab;
use App\Filament\Resources\TranscriptRequestResource;
use App\Models\TranscriptRequest;
use App\Enums\RoleEnum;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListTranscriptRequests extends ListRecords
{
    protected static string $resource = TranscriptRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->visible(function(){
                if(auth()->user()->matric_number !== null){
                    return true;
                }
            }),
        ];
    }

    protected function getTableQuery(): ?Builder
    {
        $requests=TranscriptRequest::where(['requester_id'=>auth()->user()->id])->latest();
        return $requests;
    }


    public function getTabs(): array
    {
         
         return [
            'Pending Transcript Requests' => Tab::make()
                ->icon('heroicon-o-shield-exclamation')
                ->modifyQueryUsing(fn (Builder $query) => $query->where([['status', false]]))
                ->badge(function(){
                    if(auth()->user()->role == RoleEnum::Admin->value || auth()->user()->role == RoleEnum::Dispatcher->value || auth()->user()->role == RoleEnum::DevTeam->value)
                    {
                        return TranscriptRequest::where(['status'=>false])->count();
                    }
                    elseif(auth()->user()->role == RoleEnum::Handler->value)
                    {
                        return TranscriptRequest::where(['status'=>false,'handler'=>auth()->user()->id])->count();
                    }
            }),
            'Completed Requests' => Tab::make()
                ->icon('heroicon-o-shield-check')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status',true))
                ->badge(function(){
                    if(auth()->user()->role == RoleEnum::Admin->value || auth()->user()->role == RoleEnum::Dispatcher->value || auth()->user()->role == RoleEnum::DevTeam->value)
                    {
                        return TranscriptRequest::where(['status'=>true])->count();
                    }
                    elseif(auth()->user()->role == RoleEnum::Handler->value)
                    {
                        return TranscriptRequest::where(['status'=>true,'handler'=>auth()->user()->id])->count();
                    }
                })
            
        ];

    }
}
