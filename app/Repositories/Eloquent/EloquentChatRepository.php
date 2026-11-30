<?php

namespace App\Repositories\Eloquent;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Repositories\Contracts\ChatRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentChatRepository implements ChatRepositoryInterface
{
    public function findOrCreateSession(string $sessionToken, array $initialData = []): ChatConversation
    {
        return ChatConversation::firstOrCreate(
            ['session_token' => $sessionToken],
            array_merge([
                'visitor_name' => 'Visitor',
                'department' => 'general',
                'status' => 'active',
                'last_activity_at' => now(),
            ], $initialData)
        );
    }

    public function getConversationByToken(string $sessionToken): ?ChatConversation
    {
        return ChatConversation::with('messages')->where('session_token', $sessionToken)->first();
    }

    public function getConversationById(int $id): ?ChatConversation
    {
        return ChatConversation::with('messages')->find($id);
    }

    public function paginateConversations(int $perPage = 15, ?string $status = null): LengthAwarePaginator
    {
        $query = ChatConversation::with(['latestMessage']);
        if (!empty($status)) {
            $query->where('status', $status);
        }
        return $query->orderBy('last_activity_at', 'desc')->paginate($perPage);
    }

    public function addMessage(int $conversationId, array $messageData): ChatMessage
    {
        $message = ChatMessage::create(array_merge($messageData, [
            'conversation_id' => $conversationId,
        ]));

        ChatConversation::where('id', $conversationId)->update([
            'last_activity_at' => now(),
            'status' => 'active',
        ]);

        return $message;
    }

    public function getMessages(int $conversationId): Collection
    {
        return ChatMessage::where('conversation_id', $conversationId)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function markAsRead(int $conversationId, string $senderType = 'visitor'): void
    {
        ChatMessage::where('conversation_id', $conversationId)
            ->where('sender_type', $senderType)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    public function closeConversation(int $id): bool
    {
        $conv = ChatConversation::find($id);
        return $conv ? $conv->update(['status' => 'closed']) : false;
    }
}
