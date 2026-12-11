<?php

namespace App\Notifications;

use App\Models\NotificationSetting;
use App\Models\Requester;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PortalActivityNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $actionKey,
        public string $title,
        public string $message,
        public ?string $actionUrl = null,
        public string $actionLabel = 'Open Portal',
        public array $extra = [],
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $supportsPush = $notifiable instanceof Requester;

        return NotificationSetting::channelsFor($this->actionKey, $supportsPush);
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->title . ' — Babcock University Transcript Portal')
            ->view('mail.portal-activity-notification', [
                'notifiable' => $notifiable,
                'title' => $this->title,
                'messageText' => $this->message,
                'actionUrl' => $this->actionUrl ?: url('/portal'),
                'actionLabel' => $this->actionLabel,
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return array_merge([
            'action_key' => $this->actionKey,
            'title' => $this->title,
            'message' => $this->message,
            'url' => $this->actionUrl ?: url('/portal'),
        ], $this->extra);
    }

    /**
     * @return array<string, mixed>
     */
    public function toWebPush(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'body' => $this->message,
            'url' => $this->actionUrl ?: url('/portal'),
            'tag' => $this->actionKey,
        ];
    }
}
