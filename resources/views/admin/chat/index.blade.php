@extends('layouts.admin')

@section('title', 'Live Chat Support Console')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Live Chat Operations</h3>
        <p class="text-muted small mb-0">Monitor active visitor sessions and respond directly from the admin panel.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.chat.index') }}" class="btn btn-sm {{ empty($status) ? 'btn-primary' : 'btn-outline-secondary text-white' }}">All Sessions</a>
        <a href="{{ route('admin.chat.index', ['status' => 'active']) }}" class="btn btn-sm {{ $status === 'active' ? 'btn-success' : 'btn-outline-success' }}">Active</a>
        <a href="{{ route('admin.chat.index', ['status' => 'closed']) }}" class="btn btn-sm {{ $status === 'closed' ? 'btn-secondary' : 'btn-outline-secondary text-white' }}">Closed</a>
    </div>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark-custom align-middle">
            <thead>
                <tr>
                    <th>Visitor</th>
                    <th>Department</th>
                    <th>Latest Message</th>
                    <th>Status</th>
                    <th>Last Active</th>
                    <th style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($conversations as $conv)
                    <tr>
                        <td>
                            <div class="fw-bold text-white">{{ $conv->visitor_name }}</div>
                            <small class="text-muted font-monospace" style="font-size: 0.7rem;">Session: {{ substr($conv->session_token, 0, 12) }}...</small>
                            @if($conv->visitor_email)
                                <div class="text-info small">{{ $conv->visitor_email }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-dark border border-secondary text-info">
                                {{ ucfirst($conv->department) }}
                            </span>
                        </td>
                        <td>
                            @if($conv->latestMessage)
                                <small class="text-light text-truncate d-block" style="max-width: 320px;">
                                    <strong class="text-muted">{{ $conv->latestMessage->sender_type }}:</strong> {{ $conv->latestMessage->message }}
                                </small>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            @if($conv->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Closed</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">{{ $conv->last_activity_at ? $conv->last_activity_at->diffForHumans() : '-' }}</small>
                        </td>
                        <td>
                            <a href="{{ route('admin.chat.show', $conv->id) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-chat-text-fill me-1"></i> Reply
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No live chat sessions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $conversations->links() }}
    </div>
</div>
@endsection
