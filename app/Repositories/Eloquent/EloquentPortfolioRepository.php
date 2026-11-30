<?php

namespace App\Repositories\Eloquent;

use App\Models\Portfolio;
use App\Repositories\Contracts\PortfolioRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentPortfolioRepository implements PortfolioRepositoryInterface
{
    public function getAll(bool $onlyActive = false): Collection
    {
        $query = Portfolio::query();
        if ($onlyActive) {
            $query->where('is_active', true);
        }
        return $query->orderBy('sort_order', 'asc')->get();
    }

    public function getFeatured(int $limit = 6): Collection
    {
        return Portfolio::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order', 'asc')
            ->limit($limit)
            ->get();
    }

    public function getByCategory(string $category): Collection
    {
        return Portfolio::where('is_active', true)
            ->where('category', $category)
            ->orderBy('sort_order', 'asc')
            ->get();
    }

    public function findById(int $id): ?Portfolio
    {
        return Portfolio::find($id);
    }

    public function findBySlug(string $slug): ?Portfolio
    {
        return Portfolio::where('slug', $slug)->first();
    }

    public function paginate(int $perPage = 10, ?string $search = null, ?string $category = null): LengthAwarePaginator
    {
        $query = Portfolio::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title_en', 'like', "%{$search}%")
                  ->orWhere('title_id', 'like', "%{$search}%")
                  ->orWhere('client_name', 'like', "%{$search}%")
                  ->orWhere('client_industry', 'like', "%{$search}%");
            });
        }

        if (!empty($category)) {
            $query->where('category', $category);
        }

        return $query->orderBy('sort_order', 'asc')->paginate($perPage);
    }

    public function create(array $data): Portfolio
    {
        return Portfolio::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $portfolio = $this->findById($id);
        return $portfolio ? $portfolio->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $portfolio = $this->findById($id);
        return $portfolio ? (bool) $portfolio->delete() : false;
    }
}
