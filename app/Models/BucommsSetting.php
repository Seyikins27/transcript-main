<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;
use Throwable;

class BucommsSetting extends Model
{
    protected $guarded = [];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'password' => 'encrypted',
            'office_position_id' => 'integer',
            'memo_template_id' => 'integer',
            'timeout' => 'integer',
            'status_cache_ttl' => 'integer',
            'last_tested_at' => 'datetime',
        ];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function current(): ?self
    {
        try {
            if (! Schema::hasTable('bucomms_settings')) {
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

        $overrides = [
            'services.bucomms.enabled' => (bool) $record->enabled,
        ];

        $stringFields = [
            'base_url',
            'auth_url',
            'email',
            'password',
            'device_name',
            'default_to',
            'priority',
        ];

        foreach ($stringFields as $field) {
            $value = $record->getAttribute($field);
            if ($value !== null && $value !== '') {
                $overrides["services.bucomms.{$field}"] = $value;
            }
        }

        if ($record->office_position_id !== null) {
            $overrides['services.bucomms.office_position_id'] = (int) $record->office_position_id;
        }

        if ($record->memo_template_id !== null) {
            $overrides['services.bucomms.memo_template_id'] = (int) $record->memo_template_id;
        }

        if ($record->timeout !== null) {
            $overrides['services.bucomms.timeout'] = max(1, (int) $record->timeout);
        }

        if ($record->status_cache_ttl !== null) {
            $overrides['services.bucomms.status_cache_ttl'] = max(0, (int) $record->status_cache_ttl);
        }

        config($overrides);
    }
}
