<?php

namespace App\Repositories\Contracts;

interface SettingRepositoryInterface
{
    public function get(string $key, mixed $default = null): mixed;
    public function set(string $key, mixed $value, string $group = 'general'): void;
    public function getAllGrouped(): array;
    public function updateBulk(array $settings, string $group = 'general'): void;
}
