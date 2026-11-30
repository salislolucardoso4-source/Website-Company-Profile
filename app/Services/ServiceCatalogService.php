<?php

namespace App\Services;

use App\Models\Service;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ServiceCatalogService
{
    public function __construct(
        protected ServiceRepositoryInterface $serviceRepo,
        protected GoogleTranslationService $translationService,
        protected AuditLogService $auditLog
    ) {}

    public function getActiveServices(): Collection
    {
        return $this->serviceRepo->getAll(true);
    }

    public function getFeaturedServices(int $limit = 6): Collection
    {
        return $this->serviceRepo->getFeatured($limit);
    }

    public function getServicesByCategory(string $category): Collection
    {
        return $this->serviceRepo->getByCategory($category);
    }

    public function getServiceBySlug(string $slug): ?Service
    {
        return $this->serviceRepo->findBySlug($slug);
    }

    public function getServiceById(int $id): ?Service
    {
        return $this->serviceRepo->findById($id);
    }

    public function paginateAdmin(int $perPage = 10, ?string $search = null, ?string $category = null): LengthAwarePaginator
    {
        return $this->serviceRepo->paginate($perPage, $search, $category);
    }

    public function createService(array $data, bool $autoTranslate = false): Service
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title_en']);
        }

        // Ensure unique slug
        $data['slug'] = $this->ensureUniqueSlug($data['slug']);

        if ($autoTranslate) {
            $data = $this->applyAutoTranslations($data);
        }

        $service = $this->serviceRepo->create($data);

        $this->auditLog->log('create', 'services', "Created service: {$service->title_en}", Service::class, $service->id, $data);

        return $service;
    }

    public function updateService(int $id, array $data, bool $autoTranslate = false): bool
    {
        if (empty($data['slug']) && !empty($data['title_en'])) {
            $data['slug'] = Str::slug($data['title_en']);
        }

        if (!empty($data['slug'])) {
            $data['slug'] = $this->ensureUniqueSlug($data['slug'], $id);
        }

        if ($autoTranslate) {
            $data = $this->applyAutoTranslations($data);
        }

        $updated = $this->serviceRepo->update($id, $data);

        if ($updated) {
            $this->auditLog->log('update', 'services', "Updated service ID {$id}", Service::class, $id, $data);
        }

        return $updated;
    }

    public function deleteService(int $id): bool
    {
        $service = $this->serviceRepo->findById($id);
        $deleted = $this->serviceRepo->delete($id);

        if ($deleted) {
            $this->auditLog->log('delete', 'services', "Deleted service: " . ($service->title_en ?? "ID {$id}"), Service::class, $id);
        }

        return $deleted;
    }

    protected function ensureUniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $originalSlug = $slug;
        $counter = 1;

        while (true) {
            $query = Service::where('slug', $slug);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
            if (!$query->exists()) {
                break;
            }
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    protected function applyAutoTranslations(array $data): array
    {
        $fieldsToTranslate = [
            'title' => $data['title_en'] ?? '',
            'summary' => $data['summary_en'] ?? '',
            'description' => $data['description_en'] ?? '',
        ];

        $translations = $this->translationService->autoTranslateFields($fieldsToTranslate, ['tet', 'pt', 'id']);

        foreach ($translations as $col => $val) {
            if (empty($data[$col])) {
                $data[$col] = $val;
            }
        }

        // Auto translate features list if present
        if (!empty($data['features_en']) && is_array($data['features_en'])) {
            foreach (['tet', 'pt', 'id'] as $locale) {
                if (empty($data["features_{$locale}"])) {
                    $translatedList = [];
                    foreach ($data['features_en'] as $feature) {
                        $translatedList[] = $this->translationService->translate($feature, $locale, 'en');
                    }
                    $data["features_{$locale}"] = $translatedList;
                }
            }
        }

        return $data;
    }
}
