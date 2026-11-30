<?php

namespace App\Repositories\Contracts;

use App\Models\Portfolio;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface PortfolioRepositoryInterface
{
    public function getAll(bool $onlyActive = false): Collection;
    public function getFeatured(int $limit = 6): Collection;
    public function getByCategory(string $category): Collection;
    public function findById(int $id): ?Portfolio;
    public function findBySlug(string $slug): ?Portfolio;
    public function paginate(int $perPage = 10, ?string $search = null, ?string $category = null): LengthAwarePaginator;
    public function create(array $data): Portfolio;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
