<?php

namespace App\Services;

use App\Models\Setting;
use App\Repositories\Contracts\SettingRepositoryInterface;

class SettingService
{
    public function __construct(
        protected SettingRepositoryInterface $settingRepo,
        protected AuditLogService $auditLog
    ) {}

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->settingRepo->get($key, $default);
    }

    public function set(string $key, mixed $value, string $group = 'general'): void
    {
        $this->settingRepo->set($key, $value, $group);
        $this->auditLog->log('update', 'settings', "Updated setting: {$key}", Setting::class);
    }

    public function getAllGrouped(): array
    {
        return $this->settingRepo->getAllGrouped();
    }

    public function updateGroup(string $group, array $settings): void
    {
        $this->settingRepo->updateBulk($settings, $group);
        $this->auditLog->log('update', 'settings', "Bulk updated settings group: {$group}");
    }
}
