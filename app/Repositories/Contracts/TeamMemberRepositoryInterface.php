<?php

namespace App\Repositories\Contracts;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Collection;

interface TeamMemberRepositoryInterface
{
    public function getAll(bool $onlyPublished = false): Collection;
    public function findById(int $id): ?TeamMember;
    public function create(array $data): TeamMember;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
