<?php

namespace App\Filament\Widgets;

use App\Enums\RoleEnum;
use App\Models\User;
use App\Models\TranscriptRequest;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class AdminStatsOvervew extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Uncompleted Transcripts',TranscriptRequest::where(['status'=>false])->count())
                ->description('Pending Requests')
                ->descriptionIcon('heroicon-o-shield-exclamation')
                ->color('warning'),
            Stat::make('Total Completed Transcripts',TranscriptRequest::where(['status'=>true])->count())
                ->description('Completed Requests')
                ->descriptionIcon('heroicon-o-shield-check')
                ->color('success'),

            Stat::make('All Dispatcher',User::where(['role'=>RoleEnum::Dispatcher->value])->count())
                ->description('Dispatchers in the system')
                ->descriptionIcon('heroicon-o-users')
                ->color('info'),
            Stat::make('All Handlers',User::where(['role'=>RoleEnum::Handler->value])->count())
                ->description('Handlers in the system')
                ->descriptionIcon('heroicon-o-users')
                ->color('info'),
        
        ];
    }
}
