<?php

namespace App\Repositories\Eloquent;

use App\Models\Setting;
use App\Repositories\Contracts\SettingRepositoryInterface;

class EloquentSettingRepository implements SettingRepositoryInterface
{
    public function get(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }

    public function set(string $key, mixed $value, string $group = 'general'): void
    {
        Setting::set($key, $value, $group);
    }

    public function getAllGrouped(): array
    {
        return Setting::getAllGrouped();
    }

    public function updateBulk(array $settings, string $group = 'general'): void
    {
        foreach ($settings as $key => $value) {
            Setting::set($key, $value, $group);
        }
    }
}
