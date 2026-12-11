<?php

namespace App\Filament\Requesters\Widgets;

use App\Models\TranscriptRequest;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class RequestsStatsOvervew extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('All Awaiting Approval Transcripts',TranscriptRequest::where(['requester_id'=>auth()->user()->id,'status'=>false])->count())
                ->description('Pending Requests')
                ->descriptionIcon('heroicon-o-shield-exclamation')
                ->color('warning'),
            Stat::make('All Completed Transcripts',TranscriptRequest::where(['requester_id'=>auth()->user()->id,'status'=>true])->count())
                ->description('Completed Requests')
                ->descriptionIcon('heroicon-o-shield-check')
                ->color('success'),

        ];
    }
}
