<?php

namespace App\Filament\Courier\Widgets;

use App\Enums\RoleEnum;
use App\Models\User;
use App\Models\TranscriptRequest;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class DeliveryRequestsStatsOvervew extends BaseWidget
{

    protected static ?int $sort = 3;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Pending Deliveries',TranscriptRequest::where(['courier_agent_id'=>auth()->user()->id,'status'=>false,'delivery_method'=>2,'approved_by_registrar'=>true])->count())
                ->description('Pending Requests')
                ->descriptionIcon('heroicon-o-shield-exclamation')
                ->color('warning'),
            Stat::make('Total Completed Deliveries',TranscriptRequest::where(['courier_agent_id'=>auth()->user()->id,'status'=>true,'payment_status'=>true,'delivery_method'=>2,'approved_by_registrar'=>true])->count())
                ->description('Completed Requests')
                ->descriptionIcon('heroicon-o-shield-check')
                ->color('success'),
            Stat::make('Total Awaitng Payment',TranscriptRequest::where(['courier_agent_id'=>auth()->user()->id,'payment_status'=>false,'delivery_method'=>2,'approved_by_registrar'=>true])->count())
                ->description('Pending Payments')
                ->descriptionIcon('heroicon-o-x-circle')
                ->color('warning'),
            Stat::make('Total Paid',TranscriptRequest::where(['courier_agent_id'=>auth()->user()->id,'payment_status'=>true,'delivery_method'=>2,'approved_by_registrar'=>true])->count())
                ->description('Dispatchers in the system')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
        ];
    }
}
