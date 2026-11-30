<?php

namespace App\Repositories\Contracts;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Collection;

interface TestimonialRepositoryInterface
{
    public function getAll(bool $onlyPublished = false): Collection;
    public function findById(int $id): ?Testimonial;
    public function create(array $data): Testimonial;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
