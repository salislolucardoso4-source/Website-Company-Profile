<?php

namespace App\Repositories\Eloquent;

use App\Models\ContactMessage;
use App\Repositories\Contracts\ContactMessageRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentContactMessageRepository implements ContactMessageRepositoryInterface
{
    public function paginate(int $perPage = 15, ?string $status = null): LengthAwarePaginator
    {
        $query = ContactMessage::query();
        if (!empty($status)) {
            $query->where('status', $status);
        }
        return $query->latest()->paginate($perPage);
    }

    public function findById(int $id): ?ContactMessage
    {
        return ContactMessage::find($id);
    }

    public function create(array $data): ContactMessage
    {
        return ContactMessage::create($data);
    }

    public function updateStatus(int $id, string $status, ?string $notes = null): bool
    {
        $message = $this->findById($id);
        if (!$message) {
            return false;
        }

        $updateData = ['status' => $status];
        if ($notes !== null) {
            $updateData['admin_notes'] = $notes;
        }

        return $message->update($updateData);
    }

    public function delete(int $id): bool
    {
        $message = $this->findById($id);
        return $message ? (bool) $message->delete() : false;
    }

    public function getUnreadCount(): int
    {
        return ContactMessage::where('status', 'new')->count();
    }
}
