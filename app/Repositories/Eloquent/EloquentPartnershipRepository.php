<?php

namespace App\Repositories\Eloquent;

use App\Models\Partnership;
use App\Repositories\Contracts\PartnershipRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentPartnershipRepository implements PartnershipRepositoryInterface
{
    public function getAll(bool $onlyActive = false): Collection
    {
        $query = Partnership::query();
        if ($onlyActive) {
            $query->where('is_active', true);
        }
        return $query->orderBy('sort_order', 'asc')->get();
    }

    public function findById(int $id): ?Partnership
    {
        return Partnership::find($id);
    }

    public function create(array $data): Partnership
    {
        return Partnership::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $partnership = $this->findById($id);
        return $partnership ? $partnership->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $partnership = $this->findById($id);
        return $partnership ? (bool) $partnership->delete() : false;
    }
}
