<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\AuditLogService;
use App\Services\ContactMessageService;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function __construct(
        protected ContactMessageService $contactService,
        protected AuditLogService $auditLog
    ) {}

    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');

        $query = ContactMessage::query();
        if (!empty($status)) {
            $query->where('status', $status);
        }
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $messages = $query->latest()->paginate(15);

        return view('admin.messages.index', compact('messages', 'status', 'search'));
    }

    public function create()
    {
        return view('admin.messages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'company' => ['nullable', 'string', 'max:255'],
            'service_interest' => ['nullable', 'string', 'max:255'],
            'budget_range' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string'],
            'status' => ['required', 'string', 'in:new,read,replied,archived'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $validated['ip_address'] = $request->ip();

        $message = ContactMessage::create($validated);

        $this->auditLog->log('create', 'contact_messages', "Manually logged inquiry from {$message->name} ({$message->email})", ContactMessage::class, $message->id);

        return redirect()->route('admin.messages.index')->with('success', "Inquiry from '{$message->name}' saved successfully.");
    }

    public function show(int $id)
    {
        $message = $this->contactService->getMessageById($id);
        if (!$message) {
            return redirect()->route('admin.messages.index')->with('error', 'Message not found.');
        }

        // Mark as read if new
        if ($message->status === 'new') {
            $this->contactService->updateStatus($id, 'read');
            $message->status = 'read';
        }

        return view('admin.messages.show', compact('message'));
    }

    public function edit(int $id)
    {
        $message = ContactMessage::findOrFail($id);
        return view('admin.messages.edit', compact('message'));
    }

    public function update(Request $request, int $id)
    {
        $message = ContactMessage::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'company' => ['nullable', 'string', 'max:255'],
            'service_interest' => ['nullable', 'string', 'max:255'],
            'budget_range' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string'],
            'status' => ['required', 'string', 'in:new,read,replied,archived'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $message->update($validated);

        $this->auditLog->log('update', 'contact_messages', "Updated inquiry #{$id} from {$message->name}", ContactMessage::class, $id);

        return redirect()->route('admin.messages.show', $id)->with('success', 'Inquiry updated successfully.');
    }

    public function updateStatus(Request $request, int $id)
    {
        $status = $request->input('status', 'read');
        $notes = $request->input('admin_notes');

        $this->contactService->updateStatus($id, $status, $notes);

        return redirect()->back()->with('success', 'Message status updated.');
    }

    public function destroy(int $id)
    {
        $this->contactService->deleteMessage($id);
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted successfully.');
    }
}
