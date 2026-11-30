<?php

namespace App\Repositories\Eloquent;

use App\Models\TeamMember;
use App\Repositories\Contracts\TeamMemberRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentTeamMemberRepository implements TeamMemberRepositoryInterface
{
    public function getAll(bool $onlyPublished = false): Collection
    {
        $query = TeamMember::query();
        if ($onlyPublished) {
            $query->where('is_published', true);
        }
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
    }

    public function findById(int $id): ?TeamMember
    {
        return TeamMember::find($id);
    }

    public function create(array $data): TeamMember
    {
        return TeamMember::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $member = $this->findById($id);
        return $member ? $member->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $member = $this->findById($id);
        return $member ? (bool) $member->delete() : false;
    }
}
