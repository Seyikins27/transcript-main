<?php

namespace App\Filament\Pages;

use App\Enums\RoleEnum;
use App\Models\NotificationSetting;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class NotificationSettings extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-bell-alert';

    protected static ?string $navigationLabel = 'Notification Settings';

    protected static ?string $title = 'Action Notification Channels';

    protected static string | \UnitEnum | null $navigationGroup = 'System Configurations';

    protected static ?int $navigationSort = 12;

    protected string $view = 'filament.pages.notification-settings';

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $settings = [];

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        return (bool) (
            $user->is_superadmin
            || in_array((int) $user->role, [RoleEnum::DevTeam->value, RoleEnum::Admin->value], true)
        );
    }

    public function mount(): void
    {
        $this->loadSettings();
    }

    public function loadSettings(): void
    {
        $this->settings = NotificationSetting::ensureDefaults()
            ->map(fn (NotificationSetting $item) => [
                'id' => $item->id,
                'action_key' => $item->action_key,
                'label' => $item->label,
                'description' => $item->description,
                'recipient_type' => $item->recipient_type,
                'in_app_enabled' => (bool) $item->in_app_enabled,
                'email_enabled' => (bool) $item->email_enabled,
                'push_enabled' => (bool) $item->push_enabled,
                'is_active' => (bool) $item->is_active,
            ])
            ->values()
            ->all();
    }

    public function save(): void
    {
        foreach ($this->settings as $row) {
            if (empty($row['action_key'])) {
                continue;
            }

            NotificationSetting::updateOrCreate(
                ['action_key' => $row['action_key']],
                [
                    'label' => $row['label'],
                    'description' => $row['description'],
                    'recipient_type' => $row['recipient_type'],
                    'in_app_enabled' => (bool) ($row['in_app_enabled'] ?? false),
                    'email_enabled' => (bool) ($row['email_enabled'] ?? false),
                    'push_enabled' => $row['recipient_type'] === 'requester'
                        ? (bool) ($row['push_enabled'] ?? false)
                        : false,
                    'is_active' => (bool) ($row['is_active'] ?? true),
                ]
            );
        }

        $this->loadSettings();

        Notification::make()
            ->title('Notification Settings Saved')
            ->body('In-app, email, and push notification preferences have been updated for all portal actions.')
            ->success()
            ->send();
    }
}
