<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SystemSetting extends Model
{
    protected $guarded = [];

    protected $hidden = [
        'aws_access_key_id',
        'aws_secret_access_key',
        'mail_password',
        'vapid_private_key',
    ];

    protected function casts(): array
    {
        return [
            'app_debug' => 'boolean',
            'aws_access_key_id' => 'encrypted',
            'aws_secret_access_key' => 'encrypted',
            'aws_use_path_style_endpoint' => 'boolean',
            'mail_port' => 'integer',
            'mail_password' => 'encrypted',
            'vapid_private_key' => 'encrypted',
        ];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function current(): ?self
    {
        try {
            if (! Schema::hasTable('system_settings')) {
                return null;
            }

            return static::query()->latest('id')->first();
        } catch (Throwable) {
            return null;
        }
    }

    public static function applyToConfig(?self $setting = null): void
    {
        $record = $setting ?? static::current();
        if (! $record) {
            return;
        }

        $overrides = [];

        if (! empty($record->app_name)) {
            $overrides['app.name'] = $record->app_name;
        }
        if (! empty($record->app_env)) {
            $overrides['app.env'] = $record->app_env;
        }
        if ($record->app_debug !== null) {
            $overrides['app.debug'] = (bool) $record->app_debug;
        }
        if (! empty($record->app_url)) {
            $overrides['app.url'] = rtrim($record->app_url, '/');
            $overrides['filesystems.disks.public.url'] = rtrim($record->app_url, '/') . '/storage';
        }
        if (! empty($record->app_timezone)) {
            $overrides['app.timezone'] = $record->app_timezone;
        }

        if (! empty($record->filesystem_disk)) {
            $overrides['filesystems.default'] = $record->filesystem_disk;
            $overrides['filament.default_filesystem_disk'] = $record->filesystem_disk;
        }

        $s3Map = [
            'aws_access_key_id' => 'filesystems.disks.s3.key',
            'aws_secret_access_key' => 'filesystems.disks.s3.secret',
            'aws_default_region' => 'filesystems.disks.s3.region',
            'aws_bucket' => 'filesystems.disks.s3.bucket',
            'aws_url' => 'filesystems.disks.s3.url',
            'aws_endpoint' => 'filesystems.disks.s3.endpoint',
        ];
        foreach ($s3Map as $attr => $cfgKey) {
            $val = $record->getAttribute($attr);
            if ($val !== null && $val !== '') {
                $overrides[$cfgKey] = $val;
            }
        }
        if ($record->aws_use_path_style_endpoint !== null) {
            $overrides['filesystems.disks.s3.use_path_style_endpoint'] = (bool) $record->aws_use_path_style_endpoint;
        }

        if (! empty($record->mail_mailer)) {
            $overrides['mail.default'] = $record->mail_mailer;
        }
        if (! empty($record->mail_host)) {
            $overrides['mail.mailers.smtp.host'] = $record->mail_host;
        }
        if ($record->mail_port !== null) {
            $overrides['mail.mailers.smtp.port'] = (int) $record->mail_port;
        }
        if ($record->mail_encryption !== null) {
            $overrides['mail.mailers.smtp.encryption'] = $record->mail_encryption === 'none' ? null : $record->mail_encryption;
        }
        if ($record->mail_username !== null && $record->mail_username !== '') {
            $overrides['mail.mailers.smtp.username'] = $record->mail_username;
        }
        if (! empty($record->mail_password)) {
            $overrides['mail.mailers.smtp.password'] = $record->mail_password;
        }
        if (! empty($record->mail_from_address)) {
            $overrides['mail.from.address'] = $record->mail_from_address;
        }
        if (! empty($record->mail_from_name)) {
            $overrides['mail.from.name'] = $record->mail_from_name;
        }

        if (! empty($record->vapid_public_key)) {
            $overrides['services.webpush.vapid_public_key'] = $record->vapid_public_key;
        }
        if (! empty($record->vapid_private_key)) {
            $overrides['services.webpush.vapid_private_key'] = $record->vapid_private_key;
        }
        if (! empty($record->vapid_subject)) {
            $overrides['services.webpush.vapid_subject'] = $record->vapid_subject;
        }

        if (! empty($overrides)) {
            config($overrides);
        }
    }
}
