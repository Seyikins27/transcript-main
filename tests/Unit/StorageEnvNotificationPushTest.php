<?php

namespace Tests\Unit;

use App\Enums\RoleEnum;
use App\Filament\Pages\NotificationSettings;
use App\Filament\Pages\SystemEnvironmentSettings;
use App\Models\NotificationSetting;
use App\Models\Requester;
use App\Models\SystemSetting;
use App\Models\User;
use App\Notifications\Channels\WebPushChannel;
use App\Notifications\PortalActivityNotification;
use App\Services\EnvFileService;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;
use Minishlink\WebPush\VAPID;
use Tests\TestCase;

class StorageEnvNotificationPushTest extends TestCase
{
    public function test_flysystem_aws_s3_v3_and_universal_storage_helpers_work(): void
    {
        $this->assertTrue(class_exists(AwsS3V3Adapter::class));

        config([
            'filesystems.default' => 'public',
            'filament.default_filesystem_disk' => 'public',
        ]);
        $this->assertSame('public', portal_storage_disk());
        $this->assertStringContainsString('/storage/courier-images/logo.png', portal_storage_url('courier-images/logo.png'));

        config([
            'filesystems.default' => 'local',
            'filament.default_filesystem_disk' => 'local',
        ]);
        $this->assertSame('local', portal_storage_disk());
        $this->assertStringContainsString('/portal-files/courier-images/logo.png', portal_storage_url('courier-images/logo.png'));

        config([
            'filesystems.default' => 's3',
            'filament.default_filesystem_disk' => 's3',
            'filesystems.disks.s3.url' => 'https://cdn.example.com',
            'filesystems.disks.s3.bucket' => 'test-bucket',
            'filesystems.disks.s3.region' => 'us-east-1',
        ]);
        $this->assertSame('s3', portal_storage_disk());
        $this->assertSame('https://cdn.example.com/courier-images/logo.png', portal_storage_url('courier-images/logo.png'));
    }

    public function test_system_setting_apply_to_config_updates_storage_mail_and_vapid(): void
    {
        $setting = new SystemSetting([
            'app_name' => 'BU Transcript Portal',
            'app_env' => 'staging',
            'app_debug' => false,
            'app_url' => 'https://transcript.example.edu.ng',
            'filesystem_disk' => 's3',
            'aws_default_region' => 'eu-west-1',
            'aws_bucket' => 'bu-transcripts',
            'aws_url' => 'https://s3.example.edu.ng',
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.example.edu.ng',
            'mail_port' => 465,
            'mail_encryption' => 'ssl',
            'mail_username' => 'noreply@example.edu.ng',
            'mail_from_address' => 'noreply@example.edu.ng',
            'mail_from_name' => 'Babcock Registry',
            'vapid_public_key' => 'test-public-vapid',
            'vapid_subject' => 'mailto:info@babcock.edu.ng',
        ]);

        SystemSetting::applyToConfig($setting);

        $this->assertSame('s3', portal_storage_disk());
        $this->assertSame('s3', config('filesystems.default'));
        $this->assertSame('eu-west-1', config('filesystems.disks.s3.region'));
        $this->assertSame('smtp', config('mail.default'));
        $this->assertSame('smtp.example.edu.ng', config('mail.mailers.smtp.host'));
        $this->assertSame(465, config('mail.mailers.smtp.port'));
        $this->assertSame('noreply@example.edu.ng', config('mail.from.address'));
        $this->assertSame('test-public-vapid', config('services.webpush.vapid_public_key'));
    }

    public function test_env_file_service_updates_and_preserves_comments_and_app_key(): void
    {
        $tmpEnv = tempnam(sys_get_temp_dir(), 'envtest_');
        file_put_contents($tmpEnv, "# Header comment\nAPP_KEY=base64:keepme\nAPP_NAME=OldApp\nFILESYSTEM_DISK=local\n");

        try {
            $service = new EnvFileService($tmpEnv);
            $service->setMany([
                'APP_KEY' => 'should-never-overwrite',
                'APP_NAME' => 'Babcock Transcript Portal',
                'FILESYSTEM_DISK' => 's3',
                'MAIL_HOST' => 'smtp.babcock.edu.ng',
            ]);

            $parsed = $service->readAll();
            $this->assertSame('base64:keepme', $parsed['APP_KEY']);
            $this->assertSame('Babcock Transcript Portal', $parsed['APP_NAME']);
            $this->assertSame('s3', $parsed['FILESYSTEM_DISK']);
            $this->assertSame('smtp.babcock.edu.ng', $parsed['MAIL_HOST']);
            $this->assertStringContainsString('# Header comment', file_get_contents($tmpEnv));
        } finally {
            @unlink($tmpEnv);
        }
    }

    public function test_super_admin_only_can_access_system_environment_settings(): void
    {
        $superAdmin = new User(['role' => RoleEnum::DevTeam->value, 'is_superadmin' => true]);
        $admin = new User(['role' => RoleEnum::Admin->value, 'is_superadmin' => false]);
        $devTeam = new User(['role' => RoleEnum::DevTeam->value, 'is_superadmin' => false]);
        $handler = new User(['role' => RoleEnum::Handler->value, 'is_superadmin' => false]);

        $this->be($superAdmin);
        $this->assertTrue(SystemEnvironmentSettings::canAccess());
        $this->assertTrue(NotificationSettings::canAccess());

        $this->be($admin);
        $this->assertFalse(SystemEnvironmentSettings::canAccess());
        $this->assertTrue(NotificationSettings::canAccess());

        $this->be($devTeam);
        $this->assertFalse(SystemEnvironmentSettings::canAccess());
        $this->assertTrue(NotificationSettings::canAccess());

        $this->be($handler);
        $this->assertFalse(SystemEnvironmentSettings::canAccess());
        $this->assertFalse(NotificationSettings::canAccess());
    }

    public function test_notification_settings_defaults_and_portal_activity_push_payload(): void
    {
        $defaults = collect(NotificationSetting::defaultDefinitions());
        $this->assertTrue($defaults->contains('action_key', 'requester_verified'));
        $this->assertTrue($defaults->contains('action_key', 'payment_confirmed'));
        $this->assertTrue($defaults->contains('action_key', 'handler_message_received'));

        $requester = new Requester(['first_name' => 'Ada', 'last_name' => 'Lovelace', 'email' => 'ada@example.com']);
        $notification = new PortalActivityNotification(
            'payment_confirmed',
            'Payment Confirmed',
            'Your transcript payment succeeded.',
            'https://portal.test/requests/1',
            'View Request'
        );

        $channels = $notification->via($requester);
        $this->assertContains('database', $channels);
        $this->assertContains('mail', $channels);
        $this->assertContains(WebPushChannel::class, $channels);

        $pushPayload = $notification->toWebPush($requester);
        $this->assertSame('Payment Confirmed', $pushPayload['title']);
        $this->assertSame('payment_confirmed', $pushPayload['tag']);

        $vapidKeys = VAPID::createVapidKeys();
        $this->assertNotEmpty($vapidKeys['publicKey']);
        $this->assertNotEmpty($vapidKeys['privateKey']);
    }
}
