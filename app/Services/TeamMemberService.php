<?php

namespace App\Services;

use App\Models\TeamMember;
use App\Repositories\Contracts\TeamMemberRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TeamMemberService
{
    public function __construct(
        protected TeamMemberRepositoryInterface $teamMemberRepo,
        protected GoogleTranslationService $translationService,
        protected AuditLogService $auditLog
    ) {}

    public function getPublishedTeamMembers(): Collection
    {
        return $this->teamMemberRepo->getAll(true);
    }

    public function getAllTeamMembers(): Collection
    {
        return $this->teamMemberRepo->getAll(false);
    }

    public function getTeamMemberById(int $id): ?TeamMember
    {
        return $this->teamMemberRepo->findById($id);
    }

    public function createTeamMember(array $data, bool $autoTranslate = false): TeamMember
    {
        if ($autoTranslate) {
            $fieldsToTranslate = [];
            if (!empty($data['role_en'])) {
                $fieldsToTranslate['role'] = $data['role_en'];
            }
            if (!empty($data['bio_en'])) {
                $fieldsToTranslate['bio'] = $data['bio_en'];
            }

            if (!empty($fieldsToTranslate)) {
                $translations = $this->translationService->autoTranslateFields($fieldsToTranslate);
                foreach ($translations as $col => $val) {
                    if (empty($data[$col])) {
                        $data[$col] = $val;
                    }
                }
            }
        }

        $member = $this->teamMemberRepo->create($data);
        $this->auditLog->log('create', 'team_members', "Added team member: {$member->name}", TeamMember::class, $member->id, $data);
        return $member;
    }

    public function updateTeamMember(int $id, array $data, bool $autoTranslate = false): bool
    {
        if ($autoTranslate) {
            $fieldsToTranslate = [];
            if (!empty($data['role_en'])) {
                $fieldsToTranslate['role'] = $data['role_en'];
            }
            if (!empty($data['bio_en'])) {
                $fieldsToTranslate['bio'] = $data['bio_en'];
            }

            if (!empty($fieldsToTranslate)) {
                $translations = $this->translationService->autoTranslateFields($fieldsToTranslate);
                foreach ($translations as $col => $val) {
                    if (empty($data[$col])) {
                        $data[$col] = $val;
                    }
                }
            }
        }

        $updated = $this->teamMemberRepo->update($id, $data);
        if ($updated) {
            $this->auditLog->log('update', 'team_members', "Updated team member ID {$id}", TeamMember::class, $id, $data);
        }
        return $updated;
    }

    public function deleteTeamMember(int $id): bool
    {
        $member = $this->teamMemberRepo->findById($id);
        $deleted = $this->teamMemberRepo->delete($id);
        if ($deleted) {
            $this->auditLog->log('delete', 'team_members', "Deleted team member: " . ($member->name ?? "ID {$id}"), TeamMember::class, $id);
        }
        return $deleted;
    }
}
