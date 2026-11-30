<?php

namespace App\Repositories\Contracts;

use App\Models\ContactMessage;
use Illuminate\Pagination\LengthAwarePaginator;

interface ContactMessageRepositoryInterface
{
    public function paginate(int $perPage = 15, ?string $status = null): LengthAwarePaginator;
    public function findById(int $id): ?ContactMessage;
    public function create(array $data): ContactMessage;
    public function updateStatus(int $id, string $status, ?string $notes = null): bool;
    public function delete(int $id): bool;
    public function getUnreadCount(): int;
}
