<?php

namespace App\Filament\Resources\RequesterVerificationResource\Pages;

use App\Enums\VerificationStatus;
use App\Filament\Resources\RequesterVerificationResource;
use App\Models\Requester;
use App\Models\SchoolDetail;
use App\Services\RequesterVerificationService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewRequesterVerification extends ViewRecord
{
    protected static string $resource = RequesterVerificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('verify')
                ->label('Verify Bonafide Record')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Verify Bonafide Academic Record')
                ->modalDescription(fn (Requester $record) => "Confirm that {$record->first_name} {$record->last_name} ({$record->matric_number}) has a bonafide record as a {$record->studentTypeLabel()} and notify the requester.")
                ->schema([
                    Textarea::make('verification_notes')
                        ->label('Verification Remarks (Optional)')
                        ->placeholder('e.g., Confirmed against Registrar academic records.'),
                ])
                ->visible(fn (Requester $record) => ! $record->isVerified())
                ->action(function (Requester $record, array $data) {
                    RequesterVerificationService::verify($record, auth()->user(), $data['verification_notes'] ?? null);

                    Notification::make()
                        ->title('Requester Verified')
                        ->body("{$record->first_name} {$record->last_name} has been verified as a bonafide {$record->studentTypeLabel()} and notified.")
                        ->success()
                        ->send();
                }),

            Action::make('reject')
                ->label('Reject / Request Correction')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->modalHeading('Reject / Request Record Correction')
                ->schema([
                    Textarea::make('verification_notes')
                        ->label('Reason for Rejection / Correction Needed')
                        ->required()
                        ->placeholder('Specify what needs to be corrected.'),
                ])
                ->visible(fn (Requester $record) => $record->verification_status !== VerificationStatus::Rejected->value)
                ->action(function (Requester $record, array $data) {
                    RequesterVerificationService::reject($record, auth()->user(), $data['verification_notes']);

                    Notification::make()
                        ->title('Requester Rejected')
                        ->body('The requester has been notified to review and correct their profile.')
                        ->warning()
                        ->send();
                }),

            Action::make('verify_additional_degrees')
                ->label('Verify Pending Degrees')
                ->icon('heroicon-o-academic-cap')
                ->color('info')
                ->requiresConfirmation()
                ->modalHeading('Verify Additional University Degrees')
                ->modalDescription('Confirm all pending additional university degrees submitted by this requester as bonafide records.')
                ->visible(fn (Requester $record) => $record->isVerified() && $record->schoolDetails()->where('verification_status', VerificationStatus::Pending->value)->exists())
                ->action(function (Requester $record) {
                    $record->schoolDetails()
                        ->where('verification_status', VerificationStatus::Pending->value)
                        ->update([
                            'verification_status' => VerificationStatus::Verified->value,
                            'verified_at' => now(),
                            'verified_by' => auth()->id(),
                        ]);

                    Notification::make()
                        ->title('Additional Degrees Verified')
                        ->body('All pending university degrees for this requester have been verified.')
                        ->success()
                        ->send();
                }),
        ];
    }
}
