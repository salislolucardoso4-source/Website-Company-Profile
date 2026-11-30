<?php

namespace App\Repositories\Eloquent;

use App\Models\Testimonial;
use App\Repositories\Contracts\TestimonialRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentTestimonialRepository implements TestimonialRepositoryInterface
{
    public function getAll(bool $onlyPublished = false): Collection
    {
        $query = Testimonial::query();
        if ($onlyPublished) {
            $query->where('is_published', true);
        }
        return $query->orderBy('sort_order', 'asc')->get();
    }

    public function findById(int $id): ?Testimonial
    {
        return Testimonial::find($id);
    }

    public function create(array $data): Testimonial
    {
        return Testimonial::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $testimonial = $this->findById($id);
        return $testimonial ? $testimonial->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $testimonial = $this->findById($id);
        return $testimonial ? (bool) $testimonial->delete() : false;
    }
}
