<?php

namespace App\Filament\Pages;

use App\Models\SystemSetting;
use App\Services\EnvFileService;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Minishlink\WebPush\VAPID;
use Throwable;

class SystemEnvironmentSettings extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Environment & Email';

    protected static ?string $title = 'Environment, Storage & Email Configuration';

    protected static string | \UnitEnum | null $navigationGroup = 'System Configurations';

    protected static ?int $navigationSort = 11;

    protected string $view = 'filament.pages.system-environment-settings';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->is_superadmin;
    }

    public function mount(): void
    {
        $setting = SystemSetting::current();
        $envVars = app(EnvFileService::class)->readAll();

        $managedKeys = [
            'APP_KEY', 'APP_NAME', 'APP_ENV', 'APP_DEBUG', 'APP_URL', 'APP_TIMEZONE',
            'FILESYSTEM_DISK', 'FILAMENT_FILESYSTEM_DISK',
            'AWS_ACCESS_KEY_ID', 'AWS_SECRET_ACCESS_KEY', 'AWS_DEFAULT_REGION', 'AWS_BUCKET', 'AWS_URL', 'AWS_ENDPOINT', 'AWS_USE_PATH_STYLE_ENDPOINT',
            'MAIL_MAILER', 'MAIL_HOST', 'MAIL_PORT', 'MAIL_ENCRYPTION', 'MAIL_USERNAME', 'MAIL_PASSWORD', 'MAIL_FROM_ADDRESS', 'MAIL_FROM_NAME',
            'VAPID_PUBLIC_KEY', 'VAPID_PRIVATE_KEY', 'VAPID_SUBJECT',
        ];

        $customEnvRows = collect($envVars)
            ->reject(fn ($val, $key) => in_array($key, $managedKeys, true))
            ->map(function ($val, $key) {
                $isSensitive = EnvFileService::isSensitiveKey($key);

                return [
                    'key' => $key,
                    'value' => $isSensitive && $val !== '' ? '' : $val,
                    'is_sensitive' => $isSensitive,
                ];
            })
            ->values()
            ->all();

        $this->form->fill([
            'app_name' => $setting?->app_name ?: (string) config('app.name', 'Laravel'),
            'app_env' => $setting?->app_env ?: (string) config('app.env', 'local'),
            'app_debug' => $setting?->app_debug ?? (bool) config('app.debug', false),
            'app_url' => $setting?->app_url ?: (string) config('app.url', ''),
            'app_timezone' => $setting?->app_timezone ?: (string) config('app.timezone', 'UTC'),

            'filesystem_disk' => $setting?->filesystem_disk ?: portal_storage_disk(),
            'aws_access_key_id' => '',
            'aws_secret_access_key' => '',
            'aws_default_region' => $setting?->aws_default_region ?: (string) config('filesystems.disks.s3.region', 'us-east-1'),
            'aws_bucket' => $setting?->aws_bucket ?: (string) config('filesystems.disks.s3.bucket', ''),
            'aws_url' => $setting?->aws_url ?: (string) config('filesystems.disks.s3.url', ''),
            'aws_endpoint' => $setting?->aws_endpoint ?: (string) config('filesystems.disks.s3.endpoint', ''),
            'aws_use_path_style_endpoint' => $setting?->aws_use_path_style_endpoint ?? (bool) config('filesystems.disks.s3.use_path_style_endpoint', false),

            'mail_mailer' => $setting?->mail_mailer ?: (string) config('mail.default', 'smtp'),
            'mail_host' => $setting?->mail_host ?: (string) config('mail.mailers.smtp.host', ''),
            'mail_port' => $setting?->mail_port ?? (int) config('mail.mailers.smtp.port', 587),
            'mail_encryption' => $setting?->mail_encryption ?: (string) (config('mail.mailers.smtp.encryption') ?: 'tls'),
            'mail_username' => $setting?->mail_username ?: (string) config('mail.mailers.smtp.username', ''),
            'mail_password' => '',
            'mail_from_address' => $setting?->mail_from_address ?: (string) config('mail.from.address', ''),
            'mail_from_name' => $setting?->mail_from_name ?: (string) config('mail.from.name', ''),

            'vapid_public_key' => $setting?->vapid_public_key ?: (string) config('services.webpush.vapid_public_key', ''),
            'vapid_private_key' => '',
            'vapid_subject' => $setting?->vapid_subject ?: (string) config('services.webpush.vapid_subject', config('app.url')),

            'sync_to_env' => true,
            'env_variables' => $customEnvRows,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $setting = SystemSetting::current();
        $hasMailPassword = ! empty($setting?->mail_password) || ! empty(config('mail.mailers.smtp.password'));
        $hasAwsKey = ! empty($setting?->aws_access_key_id) || ! empty(config('filesystems.disks.s3.key'));
        $hasAwsSecret = ! empty($setting?->aws_secret_access_key) || ! empty(config('filesystems.disks.s3.secret'));
        $hasVapidPrivate = ! empty($setting?->vapid_private_key) || ! empty(config('services.webpush.vapid_private_key'));

        return $schema
            ->statePath('data')
            ->components([
                Section::make('Application Environment (APP_*)')
                    ->description('Core runtime identity and environment settings for the portal.')
                    ->schema([
                        TextInput::make('app_name')->label('Application Name')->required(),
                        Select::make('app_env')
                            ->label('Environment')
                            ->options([
                                'local' => 'Local',
                                'staging' => 'Staging',
                                'production' => 'Production',
                            ])
                            ->required(),
                        TextInput::make('app_url')->label('Application URL')->url()->required(),
                        TextInput::make('app_timezone')->label('Timezone')->default('UTC')->required(),
                        Toggle::make('app_debug')->label('Debug Mode (APP_DEBUG)')->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Storage & Filesystem (FILESYSTEM_DISK)')
                    ->description('Select the active storage disk used across all uploads and media rendering (public, local, or Amazon S3 / S3-compatible).')
                    ->schema([
                        Select::make('filesystem_disk')
                            ->label('Active Storage Disk')
                            ->options([
                                'public' => 'Public Disk (storage/app/public)',
                                'local' => 'Local Private Disk (storage/app)',
                                's3' => 'Amazon S3 / S3-Compatible Object Storage',
                            ])
                            ->live()
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('aws_access_key_id')
                            ->label('AWS Access Key ID')
                            ->password()
                            ->revealable()
                            ->placeholder($hasAwsKey ? '•••••••• (configured — leave blank to keep)' : 'AKIA...')
                            ->visible(fn (callable $get) => $get('filesystem_disk') === 's3'),
                        TextInput::make('aws_secret_access_key')
                            ->label('AWS Secret Access Key')
                            ->password()
                            ->revealable()
                            ->placeholder($hasAwsSecret ? '•••••••• (configured — leave blank to keep)' : 'Enter secret key')
                            ->visible(fn (callable $get) => $get('filesystem_disk') === 's3'),
                        TextInput::make('aws_default_region')
                            ->label('AWS Region')
                            ->placeholder('us-east-1')
                            ->visible(fn (callable $get) => $get('filesystem_disk') === 's3'),
                        TextInput::make('aws_bucket')
                            ->label('S3 Bucket Name')
                            ->placeholder('babcock-transcripts')
                            ->visible(fn (callable $get) => $get('filesystem_disk') === 's3'),
                        TextInput::make('aws_url')
                            ->label('S3 Public / CDN URL (Optional)')
                            ->url()
                            ->visible(fn (callable $get) => $get('filesystem_disk') === 's3'),
                        TextInput::make('aws_endpoint')
                            ->label('Custom S3 Endpoint (Optional, e.g. MinIO/R2)')
                            ->url()
                            ->visible(fn (callable $get) => $get('filesystem_disk') === 's3'),
                        Toggle::make('aws_use_path_style_endpoint')
                            ->label('Use Path-Style Endpoint')
                            ->visible(fn (callable $get) => $get('filesystem_disk') === 's3')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Email & SMTP Configuration (MAIL_*)')
                    ->description('Configure outgoing email transport and sender details used for notifications, receipts, and password resets.')
                    ->schema([
                        Select::make('mail_mailer')
                            ->label('Mail Driver')
                            ->options([
                                'smtp' => 'SMTP',
                                'sendmail' => 'Sendmail',
                                'ses' => 'Amazon SES',
                                'postmark' => 'Postmark',
                                'resend' => 'Resend',
                                'log' => 'Log (Development)',
                                'failover' => 'Failover (SMTP -> Log)',
                            ])
                            ->live()
                            ->required(),
                        Select::make('mail_encryption')
                            ->label('Encryption')
                            ->options([
                                'tls' => 'TLS',
                                'ssl' => 'SSL',
                                'none' => 'None',
                            ])
                            ->default('tls'),
                        TextInput::make('mail_host')->label('SMTP Host')->placeholder('smtp.mailtrap.io'),
                        TextInput::make('mail_port')->label('SMTP Port')->numeric()->placeholder('587'),
                        TextInput::make('mail_username')->label('SMTP Username'),
                        TextInput::make('mail_password')
                            ->label('SMTP Password')
                            ->password()
                            ->revealable()
                            ->placeholder($hasMailPassword ? '•••••••• (configured — leave blank to keep)' : 'Enter SMTP password'),
                        TextInput::make('mail_from_address')->label('From Email Address')->email()->required(),
                        TextInput::make('mail_from_name')->label('From Display Name')->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Web Push Notifications (VAPID Keys)')
                    ->description('Used to sign browser push notifications sent to verified and active requesters.')
                    ->schema([
                        TextInput::make('vapid_public_key')->label('VAPID Public Key')->columnSpanFull(),
                        TextInput::make('vapid_private_key')
                            ->label('VAPID Private Key')
                            ->password()
                            ->revealable()
                            ->placeholder($hasVapidPrivate ? '•••••••• (configured — leave blank to keep)' : 'Generate or paste VAPID private key'),
                        TextInput::make('vapid_subject')
                            ->label('VAPID Subject (mailto: or URL)')
                            ->placeholder('mailto:info@babcock.edu.ng'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Environment (.env) Variables & Sync')
                    ->description('Persist managed settings to .env and inspect/update additional environment variables. Sensitive keys remain masked until replaced.')
                    ->schema([
                        Toggle::make('sync_to_env')
                            ->label('Write managed configuration changes to .env file on save')
                            ->default(true)
                            ->columnSpanFull(),
                        Repeater::make('env_variables')
                            ->label('Additional .env Variables')
                            ->schema([
                                TextInput::make('key')->label('Variable Name')->required(),
                                TextInput::make('value')
                                    ->label('Value')
                                    ->password(fn (callable $get) => (bool) $get('is_sensitive'))
                                    ->revealable(fn (callable $get) => (bool) $get('is_sensitive'))
                                    ->placeholder(fn (callable $get) => $get('is_sensitive') ? 'Masked — enter value only to overwrite' : ''),
                            ])
                            ->columns(2)
                            ->collapsed()
                            ->itemLabel(fn (array $state): ?string => $state['key'] ?? null)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('test_storage')
                ->label('Test Storage Disk')
                ->icon('heroicon-o-circle-stack')
                ->color('primary')
                ->action(function (): void {
                    $this->persist(showNotification: false);
                    $disk = portal_storage_disk();
                    $probePath = 'healthchecks/storage-probe-' . now()->timestamp . '.txt';

                    try {
                        $storage = Storage::disk($disk);
                        $written = $storage->put($probePath, 'storage-ok-' . now()->toIso8601String());
                        if (! $written || ! $storage->exists($probePath)) {
                            throw new \RuntimeException("Unable to verify written probe file on [{$disk}] disk.");
                        }
                        $storage->delete($probePath);

                        Notification::make()
                            ->title('Storage Disk Healthy')
                            ->body("Successfully wrote, verified, and cleaned up a test file on [{$disk}] disk.")
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('Storage Test Failed')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('send_test_email')
                ->label('Send Test Email')
                ->icon('heroicon-o-envelope')
                ->color('success')
                ->schema([
                    TextInput::make('recipient')
                        ->label('Recipient Email Address')
                        ->email()
                        ->default(fn () => auth()->user()?->email)
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $this->persist(showNotification: false);

                    try {
                        Mail::raw(
                            'This is a test email from the Babcock University Transcript Portal confirming your mail configuration works.',
                            function ($message) use ($data) {
                                $message->to($data['recipient'])
                                    ->subject('Test Email — Babcock University Transcript Portal');
                            }
                        );

                        Notification::make()
                            ->title('Test Email Sent')
                            ->body("A test email was dispatched to {$data['recipient']} using [" . config('mail.default') . '] mailer.')
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('Test Email Failed')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('generate_vapid')
                ->label('Generate VAPID Keys')
                ->icon('heroicon-o-key')
                ->color('warning')
                ->requiresConfirmation()
                ->modalDescription('Generating new VAPID keys will require existing push subscribers to re-subscribe in their browsers.')
                ->action(function (): void {
                    $keys = VAPID::createVapidKeys();
                    $this->data['vapid_public_key'] = $keys['publicKey'];
                    $this->data['vapid_private_key'] = $keys['privateKey'];

                    $this->persist(showNotification: false);

                    Notification::make()
                        ->title('VAPID Keys Generated')
                        ->body('New Web Push VAPID keys have been generated and saved.')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function save(): void
    {
        $this->persist(showNotification: true);
    }

    protected function persist(bool $showNotification = true): SystemSetting
    {
        $state = $this->form->getState();
        $existing = SystemSetting::current();

        $attributes = [
            'app_name' => trim((string) ($state['app_name'] ?? config('app.name'))),
            'app_env' => $state['app_env'] ?? 'local',
            'app_debug' => (bool) ($state['app_debug'] ?? false),
            'app_url' => rtrim(trim((string) ($state['app_url'] ?? config('app.url'))), '/'),
            'app_timezone' => trim((string) ($state['app_timezone'] ?? 'UTC')),
            'filesystem_disk' => $state['filesystem_disk'] ?? 'public',
            'aws_default_region' => $state['aws_default_region'] ?? null,
            'aws_bucket' => $state['aws_bucket'] ?? null,
            'aws_url' => $state['aws_url'] ?? null,
            'aws_endpoint' => $state['aws_endpoint'] ?? null,
            'aws_use_path_style_endpoint' => (bool) ($state['aws_use_path_style_endpoint'] ?? false),
            'mail_mailer' => $state['mail_mailer'] ?? 'smtp',
            'mail_host' => $state['mail_host'] ?? null,
            'mail_port' => ! empty($state['mail_port']) ? (int) $state['mail_port'] : null,
            'mail_encryption' => $state['mail_encryption'] ?? 'tls',
            'mail_username' => $state['mail_username'] ?? null,
            'mail_from_address' => $state['mail_from_address'] ?? null,
            'mail_from_name' => $state['mail_from_name'] ?? null,
            'vapid_public_key' => $state['vapid_public_key'] ?? null,
            'vapid_subject' => $state['vapid_subject'] ?? null,
            'updated_by' => auth()->id(),
        ];

        $secretFields = [
            'aws_access_key_id',
            'aws_secret_access_key',
            'mail_password',
            'vapid_private_key',
        ];
        foreach ($secretFields as $secretField) {
            if (! empty($state[$secretField])) {
                $attributes[$secretField] = $state[$secretField];
            } elseif ($existing?->getAttribute($secretField)) {
                $attributes[$secretField] = $existing->getAttribute($secretField);
            }
        }

        if ($existing) {
            $existing->update($attributes);
            $setting = $existing->fresh();
        } else {
            $setting = SystemSetting::create($attributes);
        }

        SystemSetting::applyToConfig($setting);

        if (! empty($state['sync_to_env'])) {
            $envUpdates = [
                'APP_NAME' => $setting->app_name,
                'APP_ENV' => $setting->app_env,
                'APP_DEBUG' => $setting->app_debug,
                'APP_URL' => $setting->app_url,
                'APP_TIMEZONE' => $setting->app_timezone,
                'FILESYSTEM_DISK' => $setting->filesystem_disk,
                'FILAMENT_FILESYSTEM_DISK' => $setting->filesystem_disk,
                'AWS_DEFAULT_REGION' => $setting->aws_default_region,
                'AWS_BUCKET' => $setting->aws_bucket,
                'AWS_URL' => $setting->aws_url,
                'AWS_ENDPOINT' => $setting->aws_endpoint,
                'AWS_USE_PATH_STYLE_ENDPOINT' => $setting->aws_use_path_style_endpoint,
                'MAIL_MAILER' => $setting->mail_mailer,
                'MAIL_HOST' => $setting->mail_host,
                'MAIL_PORT' => $setting->mail_port,
                'MAIL_ENCRYPTION' => $setting->mail_encryption === 'none' ? '' : $setting->mail_encryption,
                'MAIL_USERNAME' => $setting->mail_username,
                'MAIL_FROM_ADDRESS' => $setting->mail_from_address,
                'MAIL_FROM_NAME' => $setting->mail_from_name,
                'VAPID_PUBLIC_KEY' => $setting->vapid_public_key,
                'VAPID_SUBJECT' => $setting->vapid_subject,
            ];

            if (! empty($state['aws_access_key_id'])) {
                $envUpdates['AWS_ACCESS_KEY_ID'] = $state['aws_access_key_id'];
            }
            if (! empty($state['aws_secret_access_key'])) {
                $envUpdates['AWS_SECRET_ACCESS_KEY'] = $state['aws_secret_access_key'];
            }
            if (! empty($state['mail_password'])) {
                $envUpdates['MAIL_PASSWORD'] = $state['mail_password'];
            }
            if (! empty($state['vapid_private_key'])) {
                $envUpdates['VAPID_PRIVATE_KEY'] = $state['vapid_private_key'];
            }

            foreach ((array) ($state['env_variables'] ?? []) as $row) {
                $k = trim((string) ($row['key'] ?? ''));
                if ($k === '' || strtoupper($k) === 'APP_KEY') {
                    continue;
                }
                if (EnvFileService::isSensitiveKey($k) && ($row['value'] ?? '') === '') {
                    continue;
                }
                $envUpdates[strtoupper($k)] = $row['value'] ?? '';
            }

            try {
                app(EnvFileService::class)->setMany($envUpdates);
                Artisan::call('config:clear');
            } catch (Throwable $e) {
                Notification::make()
                    ->title('Saved to DB, but .env Sync Failed')
                    ->body($e->getMessage())
                    ->warning()
                    ->send();
            }
        }

        foreach ($secretFields as $secretField) {
            $this->data[$secretField] = '';
        }

        if ($showNotification) {
            Notification::make()
                ->title('Environment & Email Settings Saved')
                ->body('System configuration has been updated successfully.')
                ->success()
                ->send();
        }

        return $setting;
    }
}
