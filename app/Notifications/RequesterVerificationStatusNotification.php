<?php

namespace App\Notifications;

use App\Enums\VerificationStatus;
use App\Models\NotificationSetting;
use App\Models\Requester;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RequesterVerificationStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Requester $requester,
        public VerificationStatus $status,
        public ?string $notes = null,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $actionKey = $this->status === VerificationStatus::Verified
            ? 'requester_verified'
            : 'requester_rejected';

        return NotificationSetting::channelsFor($actionKey, $notifiable instanceof Requester);
    }

    public function toMail(object $notifiable): MailMessage
    {
        $studentCategory = $this->requester->studentTypeLabel();
        $isVerified = $this->status === VerificationStatus::Verified;

        $subject = $isVerified
            ? "Record Verified: Bonafide {$studentCategory} Confirmation — Babcock University"
            : 'Requester Verification Update — Action Required';

        return (new MailMessage)
            ->subject($subject)
            ->view('mail.requester-verification-status', [
                'requester' => $this->requester,
                'status' => $this->status,
                'studentCategory' => $studentCategory,
                'notes' => $this->notes,
                'isVerified' => $isVerified,
                'portalUrl' => url('/portal'),
            ]);
    }

    /**
     * Get the array representation of the notification for database storage.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $studentCategory = $this->requester->studentTypeLabel();
        $isVerified = $this->status === VerificationStatus::Verified;

        return [
            'status' => $this->status->value,
            'student_category' => $studentCategory,
            'title' => $isVerified
                ? "Verified Bonafide {$studentCategory} Record"
                : 'Verification Requires Correction',
            'message' => $isVerified
                ? "Congratulations! Your academic record ({$this->requester->matric_number}) has been verified by the Registrar as a bonafide record as a {$studentCategory}. You can now submit transcript requests."
                : 'Your registration record requires attention before verification could be completed.' . ($this->notes ? " Reason: {$this->notes}" : ''),
            'notes' => $this->notes,
            'verified_at' => optional($this->requester->verified_at)->toDateTimeString(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toWebPush(object $notifiable): array
    {
        $studentCategory = $this->requester->studentTypeLabel();
        $isVerified = $this->status === VerificationStatus::Verified;

        return [
            'title' => $isVerified
                ? "Verified Bonafide {$studentCategory} Record"
                : 'Verification Requires Correction',
            'body' => $isVerified
                ? "Your record ({$this->requester->matric_number}) has been verified as a bonafide {$studentCategory}."
                : 'Your registration record requires correction before verification.',
            'url' => url('/portal'),
            'tag' => $isVerified ? 'requester_verified' : 'requester_rejected',
        ];
    }
}
