<?php

namespace App\Services;

use App\Enums\RoleEnum;
use App\Enums\VerificationStatus;
use App\Models\Requester;
use App\Models\User;
use App\Notifications\NewRequesterSubmittedNotification;
use App\Notifications\RequesterVerificationStatusNotification;
use Illuminate\Support\Facades\Log;
use Throwable;

class RequesterVerificationService
{
    public static function verify(Requester $requester, User $verifier, ?string $notes = null): void
    {
        $requester->update([
            'verification_status' => VerificationStatus::Verified->value,
            'verified_at' => now(),
            'verified_by' => $verifier->id,
            'verification_notes' => $notes,
            'active' => true,
            'profile_status' => true,
        ]);

        if ($requester->school) {
            $requester->school->update([
                'verification_status' => VerificationStatus::Verified->value,
                'verified_at' => now(),
                'verified_by' => $verifier->id,
                'verification_notes' => $notes,
            ]);
        }

        $requester->refresh()->loadMissing(['school.program']);
        self::dispatchRequesterNotification($requester, VerificationStatus::Verified, $notes);
    }

    public static function reject(Requester $requester, User $verifier, string $reason): void
    {
        $requester->update([
            'verification_status' => VerificationStatus::Rejected->value,
            'verified_at' => now(),
            'verified_by' => $verifier->id,
            'verification_notes' => $reason,
        ]);

        if ($requester->school) {
            $requester->school->update([
                'verification_status' => VerificationStatus::Rejected->value,
                'verified_at' => now(),
                'verified_by' => $verifier->id,
                'verification_notes' => $reason,
            ]);
        }

        $requester->refresh()->loadMissing(['school.program']);
        self::dispatchRequesterNotification($requester, VerificationStatus::Rejected, $reason);
    }

    public static function notifyVerifiersOfSubmission(Requester $requester, bool $isResubmission = false): void
    {
        $requester->loadMissing(['school']);

        $verifiers = User::query()
            ->where('active', true)
            ->where(function ($query) {
                $query->where('is_registrar', true)
                    ->orWhere('can_verify_requesters', true)
                    ->orWhere('is_superadmin', true)
                    ->orWhereIn('role', [RoleEnum::Admin->value, RoleEnum::DevTeam->value]);
            })
            ->get();

        foreach ($verifiers as $verifier) {
            try {
                $verifier->notify(new NewRequesterSubmittedNotification($requester, $isResubmission));
            } catch (Throwable $e) {
                Log::warning('Failed to notify verifier ID ' . $verifier->id . ': ' . $e->getMessage());
            }
        }
    }

    protected static function dispatchRequesterNotification(
        Requester $requester,
        VerificationStatus $status,
        ?string $notes
    ): void {
        try {
            $requester->notify(new RequesterVerificationStatusNotification($requester, $status, $notes));
        } catch (Throwable $e) {
            Log::warning('Mail channel failed for requester verification notification: ' . $e->getMessage());
            // Ensure database notification is still persisted if mail transport failed mid-dispatch
            if ($requester->notifications()->where('type', RequesterVerificationStatusNotification::class)->where('created_at', '>=', now()->subSeconds(5))->doesntExist()) {
                $notification = new RequesterVerificationStatusNotification($requester, $status, $notes);
                $requester->notifications()->create([
                    'id' => (string) \Illuminate\Support\Str::uuid(),
                    'type' => RequesterVerificationStatusNotification::class,
                    'data' => $notification->toArray($requester),
                ]);
            }
        }
    }
}
