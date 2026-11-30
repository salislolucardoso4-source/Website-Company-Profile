<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use App\Services\ChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function __construct(
        protected ChatService $chatService
    ) {}

    public function index(Request $request)
    {
        $status = $request->get('status');
        $conversations = $this->chatService->paginateConversations(15, $status);

        return view('admin.chat.index', compact('conversations', 'status'));
    }

    public function show(int $id)
    {
        $conversation = ChatConversation::with('messages')->find($id);
        if (!$conversation) {
            return redirect()->route('admin.chat.index')->with('error', 'Conversation not found.');
        }

        // Mark visitor messages as read
        $conversation->messages()->where('sender_type', 'visitor')->where('is_read', false)->update(['is_read' => true]);

        return view('admin.chat.show', compact('conversation'));
    }

    public function reply(Request $request, int $id)
    {
        $request->validate([
            'message' => 'required|string|min:1',
        ]);

        $agentName = Auth::user()->name ?? 'Support Specialist';
        $this->chatService->adminReplyMessage($id, $request->input('message'), $agentName);

        return redirect()->route('admin.chat.show', $id)->with('success', 'Reply sent successfully.');
    }

    public function close(int $id)
    {
        $this->chatService->closeConversation($id);
        return redirect()->route('admin.chat.index')->with('success', 'Conversation closed.');
    }

    public function pollMessages(int $id)
    {
        $conversation = ChatConversation::with('messages')->find($id);
        if (!$conversation) {
            return response()->json(['status' => 'error', 'message' => 'Not found'], 404);
        }

        // Mark visitor messages as read
        $conversation->messages()->where('sender_type', 'visitor')->where('is_read', false)->update(['is_read' => true]);

        return response()->json([
            'status' => 'success',
            'conversation_status' => $conversation->status,
            'messages' => $conversation->messages->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'sender_type' => $msg->sender_type,
                    'sender_name' => $msg->sender_name ?: ucfirst($msg->sender_type),
                    'message' => $msg->message,
                    'time' => $msg->created_at->format('H:i'),
                ];
            }),
        ]);
    }
}
