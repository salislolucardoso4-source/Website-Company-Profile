<?php

namespace App\Services;

use App\Models\Testimonial;
use App\Repositories\Contracts\TestimonialRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TestimonialService
{
    public function __construct(
        protected TestimonialRepositoryInterface $testimonialRepo,
        protected GoogleTranslationService $translationService,
        protected AuditLogService $auditLog
    ) {}

    public function getPublishedTestimonials(): Collection
    {
        return $this->testimonialRepo->getAll(true);
    }

    public function getAllTestimonials(): Collection
    {
        return $this->testimonialRepo->getAll(false);
    }

    public function getTestimonialById(int $id): ?Testimonial
    {
        return $this->testimonialRepo->findById($id);
    }

    public function createTestimonial(array $data, bool $autoTranslate = false): Testimonial
    {
        if ($autoTranslate && !empty($data['quote_en'])) {
            $translations = $this->translationService->autoTranslateFields(['quote' => $data['quote_en']]);
            foreach ($translations as $col => $val) {
                if (empty($data[$col])) {
                    $data[$col] = $val;
                }
            }
        }

        $testimonial = $this->testimonialRepo->create($data);
        $this->auditLog->log('create', 'testimonials', "Created testimonial for: {$testimonial->client_name}", Testimonial::class, $testimonial->id, $data);
        return $testimonial;
    }

    public function updateTestimonial(int $id, array $data, bool $autoTranslate = false): bool
    {
        if ($autoTranslate && !empty($data['quote_en'])) {
            $translations = $this->translationService->autoTranslateFields(['quote' => $data['quote_en']]);
            foreach ($translations as $col => $val) {
                if (empty($data[$col])) {
                    $data[$col] = $val;
                }
            }
        }

        $updated = $this->testimonialRepo->update($id, $data);
        if ($updated) {
            $this->auditLog->log('update', 'testimonials', "Updated testimonial ID {$id}", Testimonial::class, $id, $data);
        }
        return $updated;
    }

    public function deleteTestimonial(int $id): bool
    {
        $testimonial = $this->testimonialRepo->findById($id);
        $deleted = $this->testimonialRepo->delete($id);
        if ($deleted) {
            $this->auditLog->log('delete', 'testimonials', "Deleted testimonial: " . ($testimonial->client_name ?? "ID {$id}"), Testimonial::class, $id);
        }
        return $deleted;
    }
}
