<?php

namespace App\Filament\DevTeam\Resources\TranscriptRequestResource\Pages;

use Filament\Schemas\Components\Tabs\Tab;
use App\Enums\RoleEnum;
use Filament\Actions;
use App\Models\TranscriptRequest;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\DevTeam\Resources\TranscriptRequestResource;

class ListTranscriptRequests extends ListRecords
{
    protected static string $resource = TranscriptRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
           //Actions\CreateAction::make(),
        ];
    }

    protected function getTableQuery(): ?Builder
    {
        if(auth()->user()->role == RoleEnum::Admin->value || auth()->user()->role == RoleEnum::Dispatcher->value || auth()->user()->role == RoleEnum::DevTeam->value)
        {
            $transcripts = TranscriptRequest::query()->where('payment_status',1)->latest();
        }
        elseif(auth()->user()->role == RoleEnum::Handler->value)
        {
            $transcripts = TranscriptRequest::query()->where('payment_status',1)->where('handler',auth()->user()->id)->latest();
        }
        return $transcripts;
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
                        return TranscriptRequest::where(['status'=>false,'payment_status'=>1])->count();
                    }
                    elseif(auth()->user()->role == RoleEnum::Handler->value)
                    {
                        return TranscriptRequest::where(['status'=>false,'payment_status'=>1,'handler'=>auth()->user()->id])->count();
                    }
            }),
            'Completed Requests' => Tab::make()
                ->icon('heroicon-o-shield-check')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status',true))
                ->badge(function(){
                    if(auth()->user()->role == RoleEnum::Admin->value || auth()->user()->role == RoleEnum::Dispatcher->value || auth()->user()->role == RoleEnum::DevTeam->value)
                    {
                        return TranscriptRequest::where(['status'=>true,'payment_status'=>1])->count();
                    }
                    elseif(auth()->user()->role == RoleEnum::Handler->value)
                    {
                        return TranscriptRequest::where(['status'=>true,'payment_status'=>1,'handler'=>auth()->user()->id])->count();
                    }
                })
            
        ];

    }
}
