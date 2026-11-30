<?php

namespace App\Services;

use App\Models\Partnership;
use App\Repositories\Contracts\PartnershipRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PartnershipService
{
    public function __construct(
        protected PartnershipRepositoryInterface $partnerRepo,
        protected GoogleTranslationService $translationService,
        protected AuditLogService $auditLog
    ) {}

    public function getActivePartnerships(): Collection
    {
        return $this->partnerRepo->getAll(true);
    }

    public function getAllPartnerships(): Collection
    {
        return $this->partnerRepo->getAll(false);
    }

    public function getPartnershipById(int $id): ?Partnership
    {
        return $this->partnerRepo->findById($id);
    }

    public function createPartnership(array $data, bool $autoTranslate = false): Partnership
    {
        if ($autoTranslate && !empty($data['description_en'])) {
            $translations = $this->translationService->autoTranslateFields(['description' => $data['description_en']]);
            foreach ($translations as $col => $val) {
                if (empty($data[$col])) {
                    $data[$col] = $val;
                }
            }
        }

        $partnership = $this->partnerRepo->create($data);
        $this->auditLog->log('create', 'partnerships', "Created partnership: {$partnership->name}", Partnership::class, $partnership->id, $data);
        return $partnership;
    }

    public function updatePartnership(int $id, array $data, bool $autoTranslate = false): bool
    {
        if ($autoTranslate && !empty($data['description_en'])) {
            $translations = $this->translationService->autoTranslateFields(['description' => $data['description_en']]);
            foreach ($translations as $col => $val) {
                if (empty($data[$col])) {
                    $data[$col] = $val;
                }
            }
        }

        $updated = $this->partnerRepo->update($id, $data);
        if ($updated) {
            $this->auditLog->log('update', 'partnerships', "Updated partnership ID {$id}", Partnership::class, $id, $data);
        }
        return $updated;
    }

    public function deletePartnership(int $id): bool
    {
        $partnership = $this->partnerRepo->findById($id);
        $deleted = $this->partnerRepo->delete($id);
        if ($deleted) {
            $this->auditLog->log('delete', 'partnerships', "Deleted partnership: " . ($partnership->name ?? "ID {$id}"), Partnership::class, $id);
        }
        return $deleted;
    }
}
