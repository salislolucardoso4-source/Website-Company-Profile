<?php

namespace App\Repositories\Eloquent;

use App\Models\Client;
use App\Repositories\Contracts\ClientRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentClientRepository implements ClientRepositoryInterface
{
    public function getAll(bool $onlyActive = false): Collection
    {
        $query = Client::query();
        if ($onlyActive) {
            $query->where('is_active', true);
        }
        return $query->orderBy('sort_order', 'asc')->get();
    }

    public function findById(int $id): ?Client
    {
        return Client::find($id);
    }

    public function create(array $data): Client
    {
        return Client::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $client = $this->findById($id);
        return $client ? $client->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $client = $this->findById($id);
        return $client ? (bool) $client->delete() : false;
    }
}
