<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChatMessageRequest;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LiveChatController extends Controller
{
    public function __construct(
        protected ChatService $chatService
    ) {}

    public function init(Request $request): JsonResponse
    {
        $sessionToken = $request->input('session_token');
        $locale = $request->input('locale', app()->getLocale());
        $visitorData = [
            'name' => $request->input('name', 'Visitor'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'department' => $request->input('department', 'general'),
        ];

        $result = $this->chatService->getOrCreateSession($sessionToken, $visitorData, $locale);

        return response()->json([
            'status' => 'success',
            'session_token' => $result['session_token'],
            'conversation' => [
                'id' => $result['conversation']->id,
                'visitor_name' => $result['conversation']->visitor_name,
                'department' => $result['conversation']->department,
                'status' => $result['conversation']->status,
            ],
            'messages' => $result['messages']->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'sender_type' => $msg->sender_type,
                    'sender_name' => $msg->sender_name,
                    'message' => $msg->message,
                    'created_at' => $msg->created_at->format('H:i'),
                ];
            }),
        ]);
    }

    public function send(StoreChatMessageRequest $request): JsonResponse
    {
        $sessionToken = $request->input('session_token');
        $messageText = $request->input('message');
        $visitorData = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'department' => $request->input('department'),
        ];

        $message = $this->chatService->visitorSendMessage($sessionToken, $messageText, $visitorData);

        return response()->json([
            'status' => 'success',
            'message' => [
                'id' => $message->id,
                'sender_type' => $message->sender_type,
                'sender_name' => $message->sender_name,
                'message' => $message->message,
                'created_at' => $message->created_at->format('H:i'),
            ],
        ]);
    }

    public function getMessages(string $sessionToken): JsonResponse
    {
        $conversationResult = $this->chatService->getOrCreateSession($sessionToken);
        $messages = $conversationResult['messages'];

        return response()->json([
            'status' => 'success',
            'messages' => $messages->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'sender_type' => $msg->sender_type,
                    'sender_name' => $msg->sender_name,
                    'message' => $msg->message,
                    'created_at' => $msg->created_at->format('H:i'),
                ];
            }),
        ]);
    }

    public function whatsappRedirect(Request $request, string $department)
    {
        $locale = $request->get('lang', app()->getLocale());
        $url = $this->chatService->generateWhatsAppLink($department, $locale);

        return redirect()->away($url);
    }
}
