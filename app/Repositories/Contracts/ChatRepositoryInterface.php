<?php

namespace App\Repositories\Contracts;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ChatRepositoryInterface
{
    public function findOrCreateSession(string $sessionToken, array $initialData = []): ChatConversation;
    public function getConversationByToken(string $sessionToken): ?ChatConversation;
    public function getConversationById(int $id): ?ChatConversation;
    public function paginateConversations(int $perPage = 15, ?string $status = null): LengthAwarePaginator;
    public function addMessage(int $conversationId, array $messageData): ChatMessage;
    public function getMessages(int $conversationId): Collection;
    public function markAsRead(int $conversationId, string $senderType = 'visitor'): void;
    public function closeConversation(int $id): bool;
}
