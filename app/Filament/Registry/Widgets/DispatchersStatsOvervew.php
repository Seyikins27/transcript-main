<?php

namespace App\Filament\Registry\Widgets;

use App\Enums\RoleEnum;
use App\Models\TranscriptRequest;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class DispatchersStatsOvervew extends BaseWidget
{
    public static function canView(): bool
    {
        return auth()->user()->role == RoleEnum::Dispatcher->value;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total Uncompleted Transcripts',TranscriptRequest::where(['status'=>false])->count())
                ->description('Pending Requests')
                ->descriptionIcon('heroicon-o-shield-exclamation')
                ->color('warning'),
            Stat::make('Total Completed Requests',TranscriptRequest::where(['status'=>true])->count())
                ->description('Completed Requests')
                ->descriptionIcon('heroicon-o-shield-check')
                ->color('success'),
        ];
    }
}
