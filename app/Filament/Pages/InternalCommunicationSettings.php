<?php

namespace App\Filament\Pages;

use App\Enums\RoleEnum;
use App\Models\BucommsSetting;
use App\Models\OfficePosition;
use App\Services\BucommsService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Throwable;

class InternalCommunicationSettings extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationLabel = 'Internal Comm (BUCOMMS)';

    protected static ?string $title = 'Internal Communication Configuration';

    protected static string | \UnitEnum | null $navigationGroup = 'System Configurations';

    protected static ?int $navigationSort = 10;

    protected string $view = 'filament.pages.internal-communication-settings';

    public ?array $data = [];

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
        $setting = BucommsSetting::current();

        $this->form->fill([
            'enabled' => $setting?->enabled ?? (bool) config('services.bucomms.enabled', true),
            'base_url' => $setting?->base_url ?: (string) config('services.bucomms.base_url', ''),
            'auth_url' => $setting?->auth_url ?: (string) config('services.bucomms.auth_url', ''),
            'email' => $setting?->email ?: (string) config('services.bucomms.email', ''),
            'password' => '',
            'device_name' => $setting?->device_name ?: (string) config('services.bucomms.device_name', 'transcript-portal'),
            'office_position_id' => $setting?->office_position_id ?? config('services.bucomms.office_position_id'),
            'memo_template_id' => $setting?->memo_template_id ?? config('services.bucomms.memo_template_id'),
            'default_to' => $setting?->default_to ?: (string) config('services.bucomms.default_to', ''),
            'priority' => $setting?->priority ?: (string) config('services.bucomms.priority', 'normal'),
            'timeout' => $setting?->timeout ?? (int) config('services.bucomms.timeout', 15),
            'status_cache_ttl' => $setting?->status_cache_ttl ?? (int) config('services.bucomms.status_cache_ttl', 30),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $hasStoredPassword = ! empty(BucommsSetting::current()?->password) || ! empty(config('services.bucomms.password'));

        return $schema
            ->statePath('data')
            ->components([
                Section::make('BUCOMMS API Connection & Authentication')
                    ->description('Configure the endpoint and service account credentials used to connect to Babcock University Internal Communication (BUCOMMS).')
                    ->schema([
                        Toggle::make('enabled')
                            ->label('Enable Internal Communication Integration')
                            ->helperText('Turn off to temporarily pause memo dispatches and status sync without clearing saved credentials.')
                            ->columnSpanFull(),
                        TextInput::make('base_url')
                            ->label('BUCOMMS Base URL')
                            ->url()
                            ->placeholder('https://bucomms.babcock.edu.ng')
                            ->helperText('Root URL of the BUCOMMS server (e.g. https://bucomms.babcock.edu.ng).')
                            ->required(fn (callable $get): bool => (bool) $get('enabled')),
                        TextInput::make('auth_url')
                            ->label('Custom Authentication URL (Optional)')
                            ->url()
                            ->placeholder('https://bucomms.babcock.edu.ng/api/v1/auth/login')
                            ->helperText('Leave blank to automatically use {Base URL}/api/v1/auth/login.'),
                        TextInput::make('email')
                            ->label('Service Account Email')
                            ->email()
                            ->placeholder('transcript@babcock.edu.ng')
                            ->required(fn (callable $get): bool => (bool) $get('enabled')),
                        TextInput::make('password')
                            ->label('Service Account Password')
                            ->password()
                            ->revealable()
                            ->placeholder($hasStoredPassword ? '•••••••••••• (leave blank to keep current password)' : 'Enter service account password')
                            ->helperText($hasStoredPassword ? 'A password is currently configured. Leave blank to keep it unchanged.' : 'Enter the BUCOMMS service account password.')
                            ->required(fn (callable $get): bool => (bool) $get('enabled') && ! $hasStoredPassword),
                        TextInput::make('device_name')
                            ->label('Client Device Identifier')
                            ->default('transcript-portal')
                            ->maxLength(100)
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Memo Routing & Workflow Defaults')
                    ->description('Default sender office, template, recipient fallback, and memo priority used when dispatching transcript requests.')
                    ->schema([
                        Select::make('office_position_id')
                            ->label('Sender Office Position')
                            ->searchable()
                            ->options(fn () => OfficePosition::orderBy('title')->pluck('title', 'id')->toArray())
                            ->placeholder('Personal Capacity / None Selected')
                            ->helperText('Use "Sync Office Positions" above to populate positions from BUCOMMS.'),
                        TextInput::make('memo_template_id')
                            ->label('Default Memo Template ID (Optional)')
                            ->numeric()
                            ->placeholder('e.g. 12')
                            ->helperText('Fallback BUCOMMS memo template ID when a Transcript Type has no specific template set.'),
                        TextInput::make('default_to')
                            ->label('Fallback Recipient (Default To)')
                            ->placeholder('App\\Models\\OfficePosition:1')
                            ->helperText('Comma-separated BUCOMMS recipient identifiers used if a Transcript Type has no approval steps configured.'),
                        Select::make('priority')
                            ->label('Default Memo Priority')
                            ->options([
                                'low' => 'Low',
                                'normal' => 'Normal',
                                'high' => 'High',
                                'urgent' => 'Urgent',
                            ])
                            ->default('normal')
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Timeouts & Status Sync Caching')
                    ->schema([
                        TextInput::make('timeout')
                            ->label('HTTP Request Timeout (Seconds)')
                            ->numeric()
                            ->minValue(3)
                            ->maxValue(120)
                            ->default(15)
                            ->required(),
                        TextInput::make('status_cache_ttl')
                            ->label('Tracking Status Cache TTL (Seconds)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(3600)
                            ->default(30)
                            ->helperText('Set to 0 to always poll BUCOMMS live on every view.')
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('test_connection')
                ->label('Test Connection')
                ->icon('heroicon-o-signal')
                ->color('success')
                ->action(function (): void {
                    $setting = $this->persistSettings(showNotification: false);
                    $result = app(BucommsService::class)->testConnection();

                    $setting->update([
                        'last_tested_at' => now(),
                        'last_test_status' => $result['status'] ? 'success' : 'failed',
                        'last_test_message' => $result['message'] ?? null,
                    ]);

                    if ($result['status']) {
                        Notification::make()
                            ->title('BUCOMMS Connection Successful')
                            ->body($result['message'])
                            ->success()
                            ->send();
                    } else {
                        Notification::make()
                            ->title('BUCOMMS Connection Failed')
                            ->body($result['message'] ?? 'Unable to connect to BUCOMMS.')
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('sync_office_positions')
                ->label('Sync Office Positions')
                ->icon('heroicon-o-arrow-path')
                ->color('primary')
                ->action(function (): void {
                    $this->persistSettings(showNotification: false);

                    try {
                        $positions = app(BucommsService::class)->getOfficePositions();
                        if (empty($positions)) {
                            Notification::make()
                                ->title('No Office Positions Returned')
                                ->body('BUCOMMS returned an empty office positions list.')
                                ->warning()
                                ->send();

                            return;
                        }

                        $count = 0;
                        foreach ($positions as $pos) {
                            if (empty($pos['id'])) {
                                continue;
                            }
                            OfficePosition::updateOrCreate(
                                ['id' => $pos['id']],
                                ['id' => $pos['id'], 'title' => $pos['name'] ?? $pos['title'] ?? 'Office Position #' . $pos['id']]
                            );
                            $count++;
                        }

                        Notification::make()
                            ->title('Office Positions Synchronized')
                            ->body("{$count} office position(s) synchronized from BUCOMMS.")
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('Sync Failed')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('select_template')
                ->label('Browse BUCOMMS Templates')
                ->icon('heroicon-o-document-duplicate')
                ->color('gray')
                ->schema([
                    Select::make('template_id')
                        ->label('Available BUCOMMS Templates')
                        ->searchable()
                        ->options(function (): array {
                            $this->persistSettings(showNotification: false);
                            try {
                                $templates = app(BucommsService::class)->getTemplates();

                                return collect($templates)
                                    ->filter(fn ($t) => ! empty($t['id']))
                                    ->mapWithKeys(fn ($t) => [
                                        $t['id'] => sprintf('#%s — %s', $t['id'], $t['title'] ?? $t['name'] ?? 'Template'),
                                    ])
                                    ->toArray();
                            } catch (Throwable) {
                                return [];
                            }
                        })
                        ->placeholder('Select a template to set as default')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $this->data['memo_template_id'] = $data['template_id'];
                    $this->persistSettings(showNotification: false);

                    Notification::make()
                        ->title('Default Template Updated')
                        ->body('Default BUCOMMS memo template set to #' . $data['template_id'] . '.')
                        ->success()
                        ->send();
                }),

            Action::make('clear_token_cache')
                ->label('Clear Token Cache')
                ->icon('heroicon-o-trash')
                ->color('warning')
                ->requiresConfirmation()
                ->action(function (): void {
                    app(BucommsService::class)->forgetTokenCache();

                    Notification::make()
                        ->title('Token Cache Cleared')
                        ->body('The cached BUCOMMS bearer token has been cleared.')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function save(): void
    {
        $this->persistSettings(showNotification: true);
    }

    protected function persistSettings(bool $showNotification = true): BucommsSetting
    {
        $state = $this->form->getState();
        $existing = BucommsSetting::current();

        $attributes = [
            'enabled' => (bool) ($state['enabled'] ?? true),
            'base_url' => ! empty($state['base_url']) ? rtrim(trim((string) $state['base_url']), '/') : null,
            'auth_url' => ! empty($state['auth_url']) ? trim((string) $state['auth_url']) : null,
            'email' => ! empty($state['email']) ? trim((string) $state['email']) : null,
            'device_name' => ! empty($state['device_name']) ? trim((string) $state['device_name']) : 'transcript-portal',
            'office_position_id' => ! empty($state['office_position_id']) ? (int) $state['office_position_id'] : null,
            'memo_template_id' => ! empty($state['memo_template_id']) ? (int) $state['memo_template_id'] : null,
            'default_to' => ! empty($state['default_to']) ? trim((string) $state['default_to']) : null,
            'priority' => $state['priority'] ?? 'normal',
            'timeout' => (int) ($state['timeout'] ?? 15),
            'status_cache_ttl' => (int) ($state['status_cache_ttl'] ?? 30),
            'updated_by' => auth()->id(),
        ];

        if (! empty($state['password'])) {
            $attributes['password'] = $state['password'];
        } elseif ($existing?->password) {
            $attributes['password'] = $existing->password;
        }

        if ($existing) {
            $existing->update($attributes);
            $setting = $existing->fresh();
        } else {
            $setting = BucommsSetting::create($attributes);
        }

        BucommsSetting::applyToConfig($setting);
        app(BucommsService::class)->forgetTokenCache();
        $this->data['password'] = '';

        if ($showNotification) {
            Notification::make()
                ->title('Configuration Saved')
                ->body('Internal communication settings have been saved and applied.')
                ->success()
                ->send();
        }

        return $setting;
    }

    /**
     * Summary diagnostics exposed to the Blade view.
     *
     * @return array<string, mixed>
     */
    public function getDiagnosticsProperty(): array
    {
        $service = app(BucommsService::class);
        $setting = BucommsSetting::current();

        return [
            'is_configured' => $service->isConfigured(),
            'enabled' => (bool) config('services.bucomms.enabled', true),
            'root_url' => $service->resolveRootUrl() ?? 'Not configured',
            'auth_url' => $service->authUrl() ?? 'Not configured',
            'has_password' => ! empty($setting?->password) || ! empty(config('services.bucomms.password')),
            'last_tested_at' => $setting?->last_tested_at,
            'last_test_status' => $setting?->last_test_status,
            'last_test_message' => $setting?->last_test_message,
        ];
    }
}
