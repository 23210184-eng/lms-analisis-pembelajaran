<?php

namespace App\Services;

use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SystemSettingService
{
    public const DEFAULTS = [
        'weak_threshold' => 60,
        'mastered_threshold' => 75,
    ];

    public function getInt(string $key, ?int $default = null): int
    {
        $default ??= self::DEFAULTS[$key] ?? 0;

        $value = SystemSetting::query()
            ->where('key', $key)
            ->value('value');

        return $value === null ? $default : (int) $value;
    }

    public function all(): array
    {
        return [
            'weak_threshold' => $this->getInt('weak_threshold'),
            'mastered_threshold' => $this->getInt('mastered_threshold'),
        ];
    }

    public function save(array $settings, ?User $actor = null): void
    {
        DB::transaction(function () use ($settings, $actor) {
            foreach ($settings as $key => $value) {
                SystemSetting::query()->updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => (string) $value,
                        'updated_by' => $actor?->id,
                    ]
                );
            }
        });
    }

    public function initializeDefaults(): void
    {
        foreach (self::DEFAULTS as $key => $value) {
            SystemSetting::query()->firstOrCreate(
                ['key' => $key],
                ['value' => (string) $value]
            );
        }
    }
}
