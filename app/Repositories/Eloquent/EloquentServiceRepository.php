<?php

namespace App\Repositories\Eloquent;

use App\Models\Service;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentServiceRepository implements ServiceRepositoryInterface
{
    public function getAll(bool $onlyActive = false): Collection
    {
        $query = Service::query();
        if ($onlyActive) {
            $query->where('is_active', true);
        }
        return $query->orderBy('sort_order', 'asc')->get();
    }

    public function getFeatured(int $limit = 6): Collection
    {
        return Service::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order', 'asc')
            ->limit($limit)
            ->get();
    }

    public function getByCategory(string $category): Collection
    {
        return Service::where('is_active', true)
            ->where('category', $category)
            ->orderBy('sort_order', 'asc')
            ->get();
    }

    public function findById(int $id): ?Service
    {
        return Service::find($id);
    }

    public function findBySlug(string $slug): ?Service
    {
        return Service::where('slug', $slug)->first();
    }

    public function paginate(int $perPage = 10, ?string $search = null, ?string $category = null): LengthAwarePaginator
    {
        $query = Service::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title_en', 'like', "%{$search}%")
                  ->orWhere('title_id', 'like', "%{$search}%")
                  ->orWhere('summary_en', 'like', "%{$search}%")
                  ->orWhere('brand_focus', 'like', "%{$search}%");
            });
        }

        if (!empty($category)) {
            $query->where('category', $category);
        }

        return $query->orderBy('sort_order', 'asc')->paginate($perPage);
    }

    public function create(array $data): Service
    {
        return Service::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $service = $this->findById($id);
        return $service ? $service->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $service = $this->findById($id);
        return $service ? (bool) $service->delete() : false;
    }
}
