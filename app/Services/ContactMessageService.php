<?php

namespace App\Services;

use App\Models\ContactMessage;
use App\Repositories\Contracts\ContactMessageRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Request;

class ContactMessageService
{
    public function __construct(
        protected ContactMessageRepositoryInterface $contactRepo,
        protected AuditLogService $auditLog
    ) {}

    public function paginateMessages(int $perPage = 15, ?string $status = null): LengthAwarePaginator
    {
        return $this->contactRepo->paginate($perPage, $status);
    }

    public function getMessageById(int $id): ?ContactMessage
    {
        return $this->contactRepo->findById($id);
    }

    public function submitInquiry(array $data): ContactMessage
    {
        // Sanitize
        $data['name'] = strip_tags(trim($data['name']));
        $data['email'] = filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL);
        $data['phone'] = !empty($data['phone']) ? strip_tags(trim($data['phone'])) : null;
        $data['company'] = !empty($data['company']) ? strip_tags(trim($data['company'])) : null;
        $data['message'] = htmlspecialchars(trim($data['message']), ENT_QUOTES, 'UTF-8');
        $data['ip_address'] = Request::ip();
        $data['status'] = 'new';

        $message = $this->contactRepo->create($data);

        return $message;
    }

    public function updateStatus(int $id, string $status, ?string $notes = null): bool
    {
        $updated = $this->contactRepo->updateStatus($id, $status, $notes);
        if ($updated) {
            $this->auditLog->log('update', 'contact_messages', "Updated status of message ID {$id} to {$status}");
        }
        return $updated;
    }

    public function deleteMessage(int $id): bool
    {
        $deleted = $this->contactRepo->delete($id);
        if ($deleted) {
            $this->auditLog->log('delete', 'contact_messages', "Deleted message ID {$id}");
        }
        return $deleted;
    }

    public function getUnreadCount(): int
    {
        return $this->contactRepo->getUnreadCount();
    }
}
