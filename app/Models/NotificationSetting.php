<?php

namespace App\Models;

use App\Notifications\Channels\WebPushChannel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Throwable;

class NotificationSetting extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'in_app_enabled' => 'boolean',
            'email_enabled' => 'boolean',
            'push_enabled' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Canonical action definitions for portal notifications.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultDefinitions(): array
    {
        return [
            [
                'action_key' => 'requester_registered',
                'label' => 'New Requester Registration',
                'description' => 'Sent to Registrar & designated verifiers when a requester registers or resubmits for verification.',
                'recipient_type' => 'staff',
                'in_app_enabled' => true,
                'email_enabled' => false,
                'push_enabled' => false,
                'is_active' => true,
            ],
            [
                'action_key' => 'requester_verified',
                'label' => 'Requester Verified (Bonafide Record)',
                'description' => 'Sent to the requester once verified by the Registrar as a bonafide student or alumnus.',
                'recipient_type' => 'requester',
                'in_app_enabled' => true,
                'email_enabled' => true,
                'push_enabled' => true,
                'is_active' => true,
            ],
            [
                'action_key' => 'requester_rejected',
                'label' => 'Requester Verification Rejected',
                'description' => 'Sent to the requester when the Registrar requests profile corrections.',
                'recipient_type' => 'requester',
                'in_app_enabled' => true,
                'email_enabled' => true,
                'push_enabled' => true,
                'is_active' => true,
            ],
            [
                'action_key' => 'transcript_request_submitted',
                'label' => 'Transcript Request Submitted',
                'description' => 'Sent to the requester and assigned handler when a new transcript request is created.',
                'recipient_type' => 'requester',
                'in_app_enabled' => true,
                'email_enabled' => true,
                'push_enabled' => true,
                'is_active' => true,
            ],
            [
                'action_key' => 'payment_confirmed',
                'label' => 'Transcript Payment Confirmed',
                'description' => 'Sent to the requester once payment is verified via Flutterwave.',
                'recipient_type' => 'requester',
                'in_app_enabled' => true,
                'email_enabled' => true,
                'push_enabled' => true,
                'is_active' => true,
            ],
            [
                'action_key' => 'handler_message_received',
                'label' => 'New Message from Registry Handler',
                'description' => 'Sent to the requester when a handler posts a new correspondence message.',
                'recipient_type' => 'requester',
                'in_app_enabled' => true,
                'email_enabled' => true,
                'push_enabled' => true,
                'is_active' => true,
            ],
            [
                'action_key' => 'requester_message_received',
                'label' => 'New Message from Requester',
                'description' => 'Sent to the assigned handler when a requester sends correspondence.',
                'recipient_type' => 'staff',
                'in_app_enabled' => true,
                'email_enabled' => false,
                'push_enabled' => false,
                'is_active' => true,
            ],
            [
                'action_key' => 'registrar_approved',
                'label' => 'Transcript Approved by Registrar',
                'description' => 'Sent to the requester when the Registrar gives final approval for a transcript request.',
                'recipient_type' => 'requester',
                'in_app_enabled' => true,
                'email_enabled' => true,
                'push_enabled' => true,
                'is_active' => true,
            ],
            [
                'action_key' => 'request_completed',
                'label' => 'Transcript Request Completed / Dispatched',
                'description' => 'Sent to the requester when the final response/dispatch is recorded.',
                'recipient_type' => 'requester',
                'in_app_enabled' => true,
                'email_enabled' => true,
                'push_enabled' => true,
                'is_active' => true,
            ],
            [
                'action_key' => 'courier_delivery_assigned',
                'label' => 'Courier Delivery Assigned',
                'description' => 'Sent to the courier agent when an approved physical delivery is ready.',
                'recipient_type' => 'courier',
                'in_app_enabled' => false,
                'email_enabled' => true,
                'push_enabled' => false,
                'is_active' => true,
            ],
            [
                'action_key' => 'courier_price_requested',
                'label' => 'Courier Price Notification',
                'description' => 'Sent to courier agents regarding pricing or quotation updates.',
                'recipient_type' => 'courier',
                'in_app_enabled' => false,
                'email_enabled' => true,
                'push_enabled' => false,
                'is_active' => true,
            ],
        ];
    }

    public static function ensureDefaults(): Collection
    {
        try {
            if (! Schema::hasTable('notification_settings')) {
                return collect(static::defaultDefinitions())->map(fn ($d) => new static($d));
            }

            foreach (static::defaultDefinitions() as $def) {
                static::firstOrCreate(
                    ['action_key' => $def['action_key']],
                    $def
                );
            }

            return static::query()->orderBy('id')->get();
        } catch (Throwable) {
            return collect(static::defaultDefinitions())->map(fn ($d) => new static($d));
        }
    }

    public static function forAction(string $actionKey): self
    {
        $fallback = collect(static::defaultDefinitions())->firstWhere('action_key', $actionKey) ?? [
            'action_key' => $actionKey,
            'label' => $actionKey,
            'recipient_type' => 'requester',
            'in_app_enabled' => true,
            'email_enabled' => true,
            'push_enabled' => false,
            'is_active' => true,
        ];

        try {
            if (! Schema::hasTable('notification_settings')) {
                return new static($fallback);
            }

            return static::firstOrCreate(['action_key' => $actionKey], $fallback);
        } catch (Throwable) {
            return new static($fallback);
        }
    }

    /**
     * Resolve enabled Laravel notification channels for an action key.
     *
     * @return array<int, string>
     */
    public static function channelsFor(string $actionKey, bool $supportsPush = false): array
    {
        $setting = static::forAction($actionKey);
        if (! $setting->is_active) {
            return [];
        }

        $channels = [];
        if ($setting->in_app_enabled) {
            $channels[] = 'database';
        }
        if ($setting->email_enabled) {
            $channels[] = 'mail';
        }
        if ($supportsPush && $setting->push_enabled) {
            $channels[] = WebPushChannel::class;
        }

        return $channels;
    }

    public static function isEmailEnabled(string $actionKey): bool
    {
        $setting = static::forAction($actionKey);

        return $setting->is_active && $setting->email_enabled;
    }
}
