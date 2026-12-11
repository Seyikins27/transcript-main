<?php

namespace Tests\Unit;

use App\Enums\RoleEnum;
use App\Filament\Pages\InternalCommunicationSettings;
use App\Models\BucommsSetting;
use App\Models\User;
use App\Services\BucommsService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BucommsSettingsTest extends TestCase
{
    public function test_bucomms_setting_apply_to_config_updates_runtime_configuration(): void
    {
        $setting = new BucommsSetting([
            'enabled' => true,
            'base_url' => 'https://bucomms.test.edu.ng',
            'email' => 'service@test.edu.ng',
            'password' => 'secret-pass',
            'device_name' => 'portal-unit',
            'office_position_id' => 7,
            'memo_template_id' => 14,
            'default_to' => 'App\\Models\\OfficePosition:1',
            'priority' => 'high',
            'timeout' => 20,
            'status_cache_ttl' => 45,
        ]);

        BucommsSetting::applyToConfig($setting);

        $service = app(BucommsService::class);

        $this->assertTrue($service->isConfigured());
        $this->assertSame('https://bucomms.test.edu.ng', $service->resolveRootUrl());
        $this->assertSame('https://bucomms.test.edu.ng/api/v1/auth/login', $service->authUrl());
        $this->assertSame(7, config('services.bucomms.office_position_id'));
        $this->assertSame(14, config('services.bucomms.memo_template_id'));
        $this->assertSame('high', config('services.bucomms.priority'));

        $setting->enabled = false;
        BucommsSetting::applyToConfig($setting);
        $this->assertFalse($service->isConfigured());
    }

    public function test_bucomms_service_test_connection_succeeds_with_valid_api_responses(): void
    {
        config([
            'services.bucomms.enabled' => true,
            'services.bucomms.base_url' => 'https://bucomms.test.edu.ng',
            'services.bucomms.auth_url' => null,
            'services.bucomms.email' => 'service@test.edu.ng',
            'services.bucomms.password' => 'secret-pass',
            'services.bucomms.device_name' => 'portal-unit',
        ]);

        Http::fake([
            'https://bucomms.test.edu.ng/api/v1/auth/login' => Http::response(['token' => 'fake-bearer-token'], 200),
            'https://bucomms.test.edu.ng/api/v1/office-positions' => Http::response([
                'data' => [
                    ['id' => 1, 'name' => 'Registrar'],
                    ['id' => 2, 'name' => 'Transcript Unit'],
                ],
            ], 200),
            'https://bucomms.test.edu.ng/api/v1/templates' => Http::response([
                'data' => [
                    ['id' => 10, 'title' => 'Official Transcript Memo'],
                ],
            ], 200),
        ]);

        $result = app(BucommsService::class)->testConnection();

        $this->assertTrue($result['status']);
        $this->assertSame(2, $result['office_positions_count']);
        $this->assertSame(1, $result['templates_count']);
        $this->assertStringContainsString('Connected to BUCOMMS', $result['message']);
    }

    public function test_only_admin_dev_team_or_superadmin_can_access_internal_communication_settings(): void
    {
        $admin = new User(['role' => RoleEnum::Admin->value, 'is_superadmin' => false]);
        $devTeam = new User(['role' => RoleEnum::DevTeam->value, 'is_superadmin' => false]);
        $superAdmin = new User(['role' => RoleEnum::Handler->value, 'is_superadmin' => true]);
        $handler = new User(['role' => RoleEnum::Handler->value, 'is_superadmin' => false]);
        $dispatcher = new User(['role' => RoleEnum::Dispatcher->value, 'is_superadmin' => false]);

        $this->be($admin);
        $this->assertTrue(InternalCommunicationSettings::canAccess());

        $this->be($devTeam);
        $this->assertTrue(InternalCommunicationSettings::canAccess());

        $this->be($superAdmin);
        $this->assertTrue(InternalCommunicationSettings::canAccess());

        $this->be($handler);
        $this->assertFalse(InternalCommunicationSettings::canAccess());

        $this->be($dispatcher);
        $this->assertFalse(InternalCommunicationSettings::canAccess());
    }
}
