<?php

namespace App\Services;

use App\Models\Portfolio;
use App\Repositories\Contracts\PortfolioRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class PortfolioService
{
    public function __construct(
        protected PortfolioRepositoryInterface $portfolioRepo,
        protected GoogleTranslationService $translationService,
        protected AuditLogService $auditLog
    ) {}

    public function getActiveProjects(): Collection
    {
        return $this->portfolioRepo->getAll(true);
    }

    public function getFeaturedProjects(int $limit = 6): Collection
    {
        return $this->portfolioRepo->getFeatured($limit);
    }

    public function getProjectsByCategory(string $category): Collection
    {
        return $this->portfolioRepo->getByCategory($category);
    }

    public function getProjectBySlug(string $slug): ?Portfolio
    {
        return $this->portfolioRepo->findBySlug($slug);
    }

    public function getProjectById(int $id): ?Portfolio
    {
        return $this->portfolioRepo->findById($id);
    }

    public function paginateAdmin(int $perPage = 10, ?string $search = null, ?string $category = null): LengthAwarePaginator
    {
        return $this->portfolioRepo->paginate($perPage, $search, $category);
    }

    public function createProject(array $data, bool $autoTranslate = false): Portfolio
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title_en']);
        }

        $data['slug'] = $this->ensureUniqueSlug($data['slug']);

        if ($autoTranslate) {
            $data = $this->applyAutoTranslations($data);
        }

        $project = $this->portfolioRepo->create($data);

        $this->auditLog->log('create', 'portfolio', "Created case study: {$project->title_en}", Portfolio::class, $project->id, $data);

        return $project;
    }

    public function updateProject(int $id, array $data, bool $autoTranslate = false): bool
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

        $updated = $this->portfolioRepo->update($id, $data);

        if ($updated) {
            $this->auditLog->log('update', 'portfolio', "Updated case study ID {$id}", Portfolio::class, $id, $data);
        }

        return $updated;
    }

    public function deleteProject(int $id): bool
    {
        $project = $this->portfolioRepo->findById($id);
        $deleted = $this->portfolioRepo->delete($id);

        if ($deleted) {
            $this->auditLog->log('delete', 'portfolio', "Deleted case study: " . ($project->title_en ?? "ID {$id}"), Portfolio::class, $id);
        }

        return $deleted;
    }

    protected function ensureUniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $originalSlug = $slug;
        $counter = 1;

        while (true) {
            $query = Portfolio::where('slug', $slug);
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
            'challenge' => $data['challenge_en'] ?? '',
            'solution' => $data['solution_en'] ?? '',
            'results' => $data['results_en'] ?? '',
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
