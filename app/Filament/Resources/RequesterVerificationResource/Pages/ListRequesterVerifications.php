<?php

namespace App\Filament\Resources\RequesterVerificationResource\Pages;

use App\Enums\VerificationStatus;
use App\Filament\Resources\RequesterVerificationResource;
use App\Models\Requester;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListRequesterVerifications extends ListRecords
{
    protected static string $resource = RequesterVerificationResource::class;

    public function getTabs(): array
    {
        return [
            'pending' => Tab::make('Pending Verification')
                ->badge(Requester::where('verification_status', VerificationStatus::Pending->value)->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('verification_status', VerificationStatus::Pending->value)),
            'pending_degrees' => Tab::make('Pending Extra Degrees')
                ->badge(Requester::where('verification_status', VerificationStatus::Verified->value)->whereHas('schoolDetails', fn (Builder $q) => $q->where('verification_status', VerificationStatus::Pending->value))->count())
                ->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('verification_status', VerificationStatus::Verified->value)->whereHas('schoolDetails', fn (Builder $q) => $q->where('verification_status', VerificationStatus::Pending->value))),
            'verified' => Tab::make('Verified')
                ->badge(Requester::where('verification_status', VerificationStatus::Verified->value)->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('verification_status', VerificationStatus::Verified->value)),
            'rejected' => Tab::make('Rejected')
                ->badge(Requester::where('verification_status', VerificationStatus::Rejected->value)->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('verification_status', VerificationStatus::Rejected->value)),
            'all' => Tab::make('All Requesters'),
        ];
    }
}
