<?php

namespace App\Services;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\Setting;
use App\Repositories\Contracts\ChatRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;

class ChatService
{
    public function __construct(
        protected ChatRepositoryInterface $chatRepo,
        protected AuditLogService $auditLog
    ) {}

    public function getOrCreateSession(?string $sessionToken = null, array $visitorData = [], string $locale = 'en'): array
    {
        if (empty($sessionToken)) {
            $sessionToken = (string) Str::uuid();
        }

        $conversation = $this->chatRepo->getConversationByToken($sessionToken);

        $isNew = false;
        if (!$conversation) {
            $conversation = $this->chatRepo->findOrCreateSession($sessionToken, [
                'visitor_name' => $visitorData['name'] ?? 'Visitor',
                'visitor_email' => $visitorData['email'] ?? null,
                'visitor_phone' => $visitorData['phone'] ?? null,
                'department' => $visitorData['department'] ?? 'general',
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
            ]);
            $isNew = true;

            // Send automated greeting in visitor's language
            $greeting = $this->getAutomatedGreeting($conversation->department, $locale);
            $this->chatRepo->addMessage($conversation->id, [
                'sender_type' => 'bot',
                'sender_name' => 'Lolucloud AI Assistant',
                'message' => $greeting,
                'is_read' => true,
            ]);
        }

        $messages = $this->chatRepo->getMessages($conversation->id);

        return [
            'conversation' => $conversation,
            'session_token' => $sessionToken,
            'messages' => $messages,
            'is_new' => $isNew,
        ];
    }

    public function visitorSendMessage(string $sessionToken, string $messageText, array $visitorData = []): ?ChatMessage
    {
        $conversation = $this->chatRepo->getConversationByToken($sessionToken);
        if (!$conversation) {
            $sessionResult = $this->getOrCreateSession($sessionToken, $visitorData);
            $conversation = $sessionResult['conversation'];
        }

        // Update visitor info if provided
        if (!empty($visitorData['name']) || !empty($visitorData['email'])) {
            $conversation->update([
                'visitor_name' => $visitorData['name'] ?? $conversation->visitor_name,
                'visitor_email' => $visitorData['email'] ?? $conversation->visitor_email,
                'visitor_phone' => $visitorData['phone'] ?? $conversation->visitor_phone,
                'department' => $visitorData['department'] ?? $conversation->department,
            ]);
        }

        $cleanMessage = htmlspecialchars(trim($messageText), ENT_QUOTES, 'UTF-8');

        $message = $this->chatRepo->addMessage($conversation->id, [
            'sender_type' => 'visitor',
            'sender_name' => $conversation->visitor_name ?: 'Visitor',
            'message' => $cleanMessage,
            'is_read' => false,
        ]);

        return $message;
    }

    public function adminReplyMessage(int $conversationId, string $messageText, string $agentName = 'Support Specialist'): ChatMessage
    {
        $cleanMessage = htmlspecialchars(trim($messageText), ENT_QUOTES, 'UTF-8');

        $message = $this->chatRepo->addMessage($conversationId, [
            'sender_type' => 'agent',
            'sender_name' => $agentName,
            'message' => $cleanMessage,
            'is_read' => true,
        ]);

        $this->chatRepo->markAsRead($conversationId, 'visitor');

        $this->auditLog->log('create', 'live_chat', "Admin replied to conversation ID {$conversationId}", ChatMessage::class, $message->id);

        return $message;
    }

    public function getConversationMessages(int $conversationId): Collection
    {
        return $this->chatRepo->getMessages($conversationId);
    }

    public function paginateConversations(int $perPage = 15, ?string $status = null): LengthAwarePaginator
    {
        return $this->chatRepo->paginateConversations($perPage, $status);
    }

    public function closeConversation(int $id): bool
    {
        return $this->chatRepo->closeConversation($id);
    }

    public function generateWhatsAppLink(string $department, string $locale = 'en'): string
    {
        // WhatsApp numbers per department from Settings
        $number = match ($department) {
            'cloud' => Setting::get('whatsapp_number_cloud', '67077123456'),
            'security' => Setting::get('whatsapp_number_security', '67077654321'),
            'software' => Setting::get('whatsapp_number_software', '67077987654'),
            default => Setting::get('whatsapp_number_general', '67077000111'),
        };

        // Clean number
        $number = preg_replace('/[^0-9]/', '', $number);

        $greeting = match ($locale) {
            'tet' => "Olá Lolucloud! Ha'u hakarak konsulta kona-ba servisu " . ucfirst($department) . ".",
            'pt' => "Olá Lolucloud! Gostaria de consultar sobre os serviços de " . ucfirst($department) . ".",
            'id' => "Halo Lolucloud! Saya ingin berkonsultasi mengenai layanan " . ucfirst($department) . ".",
            default => "Hello Lolucloud! I would like to inquire about your " . ucfirst($department) . " solutions.",
        };

        return "https://wa.me/{$number}?text=" . urlencode($greeting);
    }

    protected function getAutomatedGreeting(string $department, string $locale): string
    {
        return match ($locale) {
            'tet' => "Benvindu mai Lolucloud Live Support! Ami prontu atu tulun Ita iha área Software Development, Cybersecurity, no Cloud Infrastructure. Favór hakerek Ita-nia pergunta iha ne'e.",
            'pt' => "Bem-vindo ao Suporte ao Vivo da Lolucloud! Estamos prontos para ajudá-lo com Desenvolvimento de Software, Cibersegurança e Infraestrutura em Nuvem. Por favor, envie sua mensagem.",
            'id' => "Selamat datang di Live Support Lolucloud! Spesialis kami di bidang Software Development, Cybersecurity, dan Cloud Infrastructure siap membantu Anda. Silakan sampaikan kebutuhan Anda.",
            default => "Welcome to Lolucloud Enterprise Live Support! Our specialists in Software Development, Cybersecurity, and Cloud Infrastructure are standing by. How can we assist you today?",
        };
    }
}
