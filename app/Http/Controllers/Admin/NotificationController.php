<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(
        protected AuditLogService $auditLog
    ) {}

    public function index(Request $request)
    {
        $status = $request->get('status');
        $type = $request->get('type');
        $search = $request->get('search');

        $query = Notification::with('user');

        if ($status === 'unread') {
            $query->unread();
        } elseif ($status === 'read') {
            $query->read();
        }

        if (!empty($type)) {
            $query->where('type', $type);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $notifications = $query->latest()->paginate(15);
        $unreadCount = Notification::unread()->count();

        return view('admin.notifications.index', compact('notifications', 'status', 'type', 'search', 'unreadCount'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.notifications.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'type' => ['required', 'string', 'in:info,success,warning,danger'],
            'icon' => ['nullable', 'string', 'max:100'],
            'action_url' => ['nullable', 'string', 'max:500'],
            'user_id' => ['nullable', 'exists:users,id'],
        ]);

        $notification = Notification::create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'type' => $validated['type'],
            'icon' => $validated['icon'] ?: match ($validated['type']) {
                'success' => 'bi-check-circle-fill',
                'warning' => 'bi-exclamation-triangle-fill',
                'danger' => 'bi-exclamation-octagon-fill',
                default => 'bi-bell-fill',
            },
            'action_url' => $validated['action_url'] ?? null,
            'user_id' => $validated['user_id'] ?? null,
            'is_read' => false,
        ]);

        $this->auditLog->log('create', 'notifications', "Dispatched notification: {$notification->title}", Notification::class, $notification->id);

        return redirect()->route('admin.notifications.index')->with('success', "Notification '{$notification->title}' published.");
    }

    public function show(int $id)
    {
        $notification = Notification::findOrFail($id);
        if (!$notification->is_read) {
            $notification->markAsRead();
        }

        if (!empty($notification->action_url)) {
            return redirect($notification->action_url);
        }

        return redirect()->route('admin.notifications.index');
    }

    public function edit(int $id)
    {
        $notification = Notification::findOrFail($id);
        $users = User::all();
        return view('admin.notifications.edit', compact('notification', 'users'));
    }

    public function update(Request $request, int $id)
    {
        $notification = Notification::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'type' => ['required', 'string', 'in:info,success,warning,danger'],
            'icon' => ['nullable', 'string', 'max:100'],
            'action_url' => ['nullable', 'string', 'max:500'],
            'user_id' => ['nullable', 'exists:users,id'],
            'is_read' => ['nullable', 'boolean'],
        ]);

        $validated['is_read'] = $request->has('is_read');
        if ($validated['is_read'] && !$notification->read_at) {
            $validated['read_at'] = now();
        }

        $notification->update($validated);

        $this->auditLog->log('update', 'notifications', "Updated notification ID {$id}", Notification::class, $id);

        return redirect()->route('admin.notifications.index')->with('success', 'Notification updated successfully.');
    }

    public function destroy(int $id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        $this->auditLog->log('delete', 'notifications', "Deleted notification ID {$id}", Notification::class, $id);

        return redirect()->route('admin.notifications.index')->with('success', 'Notification deleted successfully.');
    }

    public function markAsRead(int $id)
    {
        $notification = Notification::findOrFail($id);
        $notification->markAsRead();

        return redirect()->back()->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead()
    {
        Notification::unread()->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    public function clearAll()
    {
        Notification::read()->delete();

        return redirect()->back()->with('success', 'All read notifications cleared.');
    }

    public function poll(Request $request)
    {
        $unreadCount = Notification::unread()->count();
        $latestId = Notification::latest()->value('id') ?? 0;
        $latestNotifs = Notification::latest()->take(5)->get();

        return response()->json([
            'status' => 'success',
            'unread_count' => $unreadCount,
            'latest_id' => $latestId,
            'notifications' => $latestNotifs->map(function ($n) {
                return [
                    'id' => $n->id,
                    'title' => $n->title,
                    'message' => $n->message,
                    'type' => $n->type,
                    'icon' => $n->icon ?: 'bi-bell-fill',
                    'is_read' => $n->is_read,
                    'time_ago' => $n->created_at->diffForHumans(),
                    'url' => route('admin.notifications.show', $n->id),
                ];
            }),
        ]);
    }
}
