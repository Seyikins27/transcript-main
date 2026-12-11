<?php

namespace App\Notifications\Channels;

use App\Models\Requester;
use App\Models\SystemSetting;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\VAPID;
use Minishlink\WebPush\WebPush;
use Throwable;

class WebPushChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        if (! ($notifiable instanceof Requester) || ! method_exists($notification, 'toWebPush')) {
            return;
        }

        $subscriptions = $notifiable->pushSubscriptions()->get();
        if ($subscriptions->isEmpty()) {
            return;
        }

        $vapid = $this->resolveVapidConfig();
        if (empty($vapid['publicKey']) || empty($vapid['privateKey'])) {
            return;
        }

        $payload = $notification->toWebPush($notifiable);
        $jsonPayload = json_encode([
            'title' => $payload['title'] ?? config('app.name', 'Transcript Portal'),
            'body' => $payload['body'] ?? '',
            'url' => $payload['url'] ?? url('/portal'),
            'icon' => $payload['icon'] ?? asset('assets/images/favicon.png'),
            'tag' => $payload['tag'] ?? 'transcript-portal',
        ]);

        try {
            $webPush = new WebPush(['VAPID' => $vapid]);

            foreach ($subscriptions as $sub) {
                $subscription = Subscription::create([
                    'endpoint' => $sub->endpoint,
                    'publicKey' => $sub->public_key,
                    'authToken' => $sub->auth_token,
                    'contentEncoding' => $sub->content_encoding ?: 'aes128gcm',
                ]);
                $webPush->queueNotification($subscription, $jsonPayload);
            }

            foreach ($webPush->flush() as $report) {
                if (! $report->isSuccess()) {
                    $endpoint = $report->getEndpoint();
                    $response = $report->getResponse();
                    $statusCode = $response ? $response->getStatusCode() : null;

                    if (in_array($statusCode, [404, 410], true)) {
                        $notifiable->pushSubscriptions()->where('endpoint_hash', hash('sha256', $endpoint))->delete();
                    } else {
                        Log::warning('WebPush delivery failed: ' . $report->getReason());
                    }
                }
            }
        } catch (Throwable $e) {
            Log::warning('WebPush channel error: ' . $e->getMessage());
        }
    }

    /**
     * Ensure VAPID keys exist in config or auto-provision once if needed.
     *
     * @return array<string, string>
     */
    public static function ensureVapidKeys(): array
    {
        $publicKey = (string) config('services.webpush.vapid_public_key', '');
        $privateKey = (string) config('services.webpush.vapid_private_key', '');
        $subject = (string) (config('services.webpush.vapid_subject') ?: config('app.url') ?: 'mailto:info@babcock.edu.ng');

        if ($publicKey === '' || $privateKey === '') {
            $keys = VAPID::createVapidKeys();
            $publicKey = $keys['publicKey'];
            $privateKey = $keys['privateKey'];

            $setting = SystemSetting::current();
            if ($setting) {
                $setting->update([
                    'vapid_public_key' => $publicKey,
                    'vapid_private_key' => $privateKey,
                    'vapid_subject' => $subject,
                ]);
            } else {
                SystemSetting::create([
                    'vapid_public_key' => $publicKey,
                    'vapid_private_key' => $privateKey,
                    'vapid_subject' => $subject,
                ]);
            }

            config([
                'services.webpush.vapid_public_key' => $publicKey,
                'services.webpush.vapid_private_key' => $privateKey,
                'services.webpush.vapid_subject' => $subject,
            ]);
        }

        return [
            'subject' => str_starts_with($subject, 'mailto:') || str_starts_with($subject, 'http') ? $subject : 'mailto:info@babcock.edu.ng',
            'publicKey' => $publicKey,
            'privateKey' => $privateKey,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function resolveVapidConfig(): array
    {
        $publicKey = (string) config('services.webpush.vapid_public_key', '');
        $privateKey = (string) config('services.webpush.vapid_private_key', '');
        $subject = (string) (config('services.webpush.vapid_subject') ?: config('app.url') ?: 'mailto:info@babcock.edu.ng');

        if ($publicKey === '' || $privateKey === '') {
            return [];
        }

        return [
            'subject' => str_starts_with($subject, 'mailto:') || str_starts_with($subject, 'http') ? $subject : 'mailto:info@babcock.edu.ng',
            'publicKey' => $publicKey,
            'privateKey' => $privateKey,
        ];
    }
}
