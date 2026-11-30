<?php

namespace App\Repositories\Contracts;

use App\Models\Partnership;
use Illuminate\Database\Eloquent\Collection;

interface PartnershipRepositoryInterface
{
    public function getAll(bool $onlyActive = false): Collection;
    public function findById(int $id): ?Partnership;
    public function create(array $data): Partnership;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
