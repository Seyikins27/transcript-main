<?php

namespace App\Filament\Registry\Widgets;

use App\Enums\RoleEnum;
use App\Models\TranscriptRequest;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class TasksStatsOvervew extends BaseWidget
{

    public static function canView(): bool
    {
        return auth()->user()->role == RoleEnum::Handler->value;
    }
    protected function getStats(): array
    {
        return [
            Stat::make('Assigned Pending Transcripts',TranscriptRequest::where(['handler'=>auth()->user()->id,'status'=>false])->count())
                ->description('UnCompleted Assigned Requests')
                ->descriptionIcon('heroicon-o-shield-exclamation')
                ->color('warning'),
            Stat::make('Total Completed Transcripts', TranscriptRequest::where(['handler'=>auth()->user()->id,'status'=>true])->count())
                ->description('Completed Assigned Requests')
                ->descriptionIcon('heroicon-o-shield-check')
                ->color('success')
                
        ];
    }
}
