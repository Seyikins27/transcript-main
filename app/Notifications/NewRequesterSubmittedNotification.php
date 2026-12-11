<?php

namespace App\Notifications;

use App\Models\NotificationSetting;
use App\Models\Requester;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewRequesterSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Requester $requester,
        public bool $isResubmission = false,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return NotificationSetting::channelsFor('requester_registered', false);
    }

    public function toMail(object $notifiable): MailMessage
    {
        $category = $this->requester->studentTypeLabel();

        return (new MailMessage)
            ->subject(($this->isResubmission ? 'Requester Resubmitted' : 'New Requester Awaiting Verification') . ' — Transcript Portal')
            ->view('mail.portal-activity-notification', [
                'notifiable' => $notifiable,
                'title' => $this->isResubmission ? 'Requester Resubmitted for Verification' : 'New Requester Awaiting Verification',
                'messageText' => "{$this->requester->first_name} {$this->requester->last_name} ({$this->requester->matric_number}, {$category}) submitted their profile for Registrar verification.",
                'actionUrl' => url('/admin/requester-verifications'),
                'actionLabel' => 'Review Verification Queue',
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $category = $this->requester->studentTypeLabel();

        return [
            'requester_id' => $this->requester->id,
            'matric_number' => $this->requester->matric_number,
            'student_category' => $category,
            'title' => $this->isResubmission
                ? 'Requester Resubmitted for Verification'
                : 'New Requester Awaiting Verification',
            'message' => "{$this->requester->first_name} {$this->requester->last_name} ({$this->requester->matric_number}, {$category}) submitted their profile for Registrar verification.",
        ];
    }
}
