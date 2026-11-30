<?php

namespace App\Services;

use App\Models\Slide;
use App\Repositories\Contracts\SlideRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class SlideService
{
    public function __construct(
        protected SlideRepositoryInterface $slideRepo,
        protected GoogleTranslationService $translationService,
        protected AuditLogService $auditLog
    ) {}

    public function getActiveSlides(): Collection
    {
        return $this->slideRepo->getAll(true);
    }

    public function getAllSlides(): Collection
    {
        return $this->slideRepo->getAll(false);
    }

    public function getSlide(int $id): ?Slide
    {
        return $this->slideRepo->findById($id);
    }

    public function createSlide(array $data, bool $autoTranslate = false): Slide
    {
        if ($autoTranslate) {
            $data = $this->applyAutoTranslations($data);
        }

        $slide = $this->slideRepo->create($data);

        $this->auditLog->log('create', 'slides', "Created slide ID {$slide->id} ({$slide->title_en})", Slide::class, $slide->id, $data);

        return $slide;
    }

    public function updateSlide(int $id, array $data, bool $autoTranslate = false): bool
    {
        if ($autoTranslate) {
            $data = $this->applyAutoTranslations($data);
        }

        $updated = $this->slideRepo->update($id, $data);

        if ($updated) {
            $this->auditLog->log('update', 'slides', "Updated slide ID {$id}", Slide::class, $id, $data);
        }

        return $updated;
    }

    public function deleteSlide(int $id): bool
    {
        $slide = $this->slideRepo->findById($id);
        $deleted = $this->slideRepo->delete($id);

        if ($deleted) {
            $this->auditLog->log('delete', 'slides', "Deleted slide ID {$id} (" . ($slide->title_en ?? '') . ")", Slide::class, $id);
        }

        return $deleted;
    }

    public function reorderSlides(array $orderList): void
    {
        $this->slideRepo->reorder($orderList);
        $this->auditLog->log('update', 'slides', "Reordered hero slides");
    }

    protected function applyAutoTranslations(array $data): array
    {
        $fieldsToTranslate = [
            'badge' => $data['badge_en'] ?? '',
            'title' => $data['title_en'] ?? '',
            'subtitle' => $data['subtitle_en'] ?? '',
            'description' => $data['description_en'] ?? '',
            'button_primary_text' => $data['button_primary_text_en'] ?? '',
            'button_secondary_text' => $data['button_secondary_text_en'] ?? '',
        ];

        $translations = $this->translationService->autoTranslateFields($fieldsToTranslate, ['tet', 'pt', 'id']);

        foreach ($translations as $col => $val) {
            if (empty($data[$col])) {
                $data[$col] = $val;
            }
        }

        return $data;
    }
}
