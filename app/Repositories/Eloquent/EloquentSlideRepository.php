<?php

namespace App\Repositories\Eloquent;

use App\Models\Slide;
use App\Repositories\Contracts\SlideRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentSlideRepository implements SlideRepositoryInterface
{
    public function getAll(bool $onlyActive = false): Collection
    {
        $query = Slide::query();
        if ($onlyActive) {
            $query->where('is_active', true);
        }
        return $query->orderBy('sort_order', 'asc')->get();
    }

    public function findById(int $id): ?Slide
    {
        return Slide::find($id);
    }

    public function create(array $data): Slide
    {
        return Slide::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $slide = $this->findById($id);
        return $slide ? $slide->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $slide = $this->findById($id);
        return $slide ? (bool) $slide->delete() : false;
    }

    public function reorder(array $orderList): void
    {
        foreach ($orderList as $order => $id) {
            Slide::where('id', $id)->update(['sort_order' => $order]);
        }
    }
}
