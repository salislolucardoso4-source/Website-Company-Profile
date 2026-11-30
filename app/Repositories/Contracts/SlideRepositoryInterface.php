<?php

namespace App\Repositories\Contracts;

use App\Models\Slide;
use Illuminate\Database\Eloquent\Collection;

interface SlideRepositoryInterface
{
    public function getAll(bool $onlyActive = false): Collection;
    public function findById(int $id): ?Slide;
    public function create(array $data): Slide;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function reorder(array $orderList): void;
}
