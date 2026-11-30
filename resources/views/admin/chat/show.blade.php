@extends('layouts.admin')

@section('title', 'Conversation Thread')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Live Chat Session #{{ $conversation->id }}</h3>
        <p class="text-muted small mb-0">Visitor: {{ $conversation->visitor_name }} &bull; Department: {{ ucfirst($conversation->department) }}</p>
    </div>
    <div class="d-flex gap-2">
        @if($conversation->status === 'active')
            <form action="{{ route('admin.chat.close', $conversation->id) }}" method="POST" onsubmit="return confirm('Close this chat conversation?');">
                @csrf
                <button type="submit" class="btn btn-outline-warning btn-sm">
                    <i class="bi bi-x-circle me-1"></i> Close Conversation
                </button>
            </form>
        @else
            <span class="badge bg-secondary align-self-center px-3 py-2">Conversation Closed</span>
        @endif
        <a href="{{ route('admin.chat.index') }}" class="btn btn-outline-secondary text-white btn-sm">
            &larr; Back to Sessions
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card p-0 d-flex flex-column" style="height: 600px;">
            <!-- Header -->
            <div class="p-3 border-bottom border-secondary d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary bg-opacity-20 text-primary p-2">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-white">{{ $conversation->visitor_name }}</div>
                        <small class="text-muted" style="font-size: 0.75rem;">IP: {{ $conversation->ip_address }} &bull; Token: {{ substr($conversation->session_token, 0, 10) }}...</small>
                    </div>
                </div>
                <span class="badge {{ $conversation->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                    {{ ucfirst($conversation->status) }}
                </span>
            </div>

            <!-- Messages Stream -->
            <div class="p-4 flex-1 overflow-y-auto d-flex flex-column gap-3" id="adminChatStream" style="flex: 1; background: #080d1a;">
                @foreach($conversation->messages as $msg)
                    <div class="d-flex flex-column {{ $msg->sender_type === 'agent' ? 'align-items-end' : 'align-items-start' }}">
                        <div class="p-3 rounded-3 {{ $msg->sender_type === 'agent' ? 'bg-primary text-white' : ($msg->sender_type === 'bot' ? 'bg-dark border border-secondary text-info' : 'bg-secondary bg-opacity-50 text-light') }}" 
                             style="max-width: 80%; line-height: 1.5; font-size: 0.92rem;">
                            <div class="d-flex align-items-center justify-content-between gap-3 mb-1" style="font-size: 0.72rem; opacity: 0.85;">
                                <strong>{{ $msg->sender_name ?: ucfirst($msg->sender_type) }}</strong>
                                <span>{{ $msg->created_at->format('H:i') }}</span>
                            </div>
                            <div>{{ $msg->message }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Reply Box -->
            <div class="p-3 border-top border-secondary bg-dark">
                @if($conversation->status === 'active')
                    <form action="{{ route('admin.chat.reply', $conversation->id) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="message" class="form-control" placeholder="Type your response to the visitor..." required autofocus autocomplete="off">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-send-fill me-1"></i> Send
                        </button>
                    </form>
                @else
                    <div class="text-center text-muted small py-2">
                        This session is closed. No further replies can be sent.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right: Visitor Meta Details -->
    <div class="col-lg-4">
        <div class="admin-card">
            <h5 class="text-white fw-bold mb-3">Visitor Information</h5>
            <div class="mb-3">
                <small class="text-muted d-block">Visitor Name</small>
                <div class="text-white fw-bold">{{ $conversation->visitor_name }}</div>
            </div>
            <div class="mb-3">
                <small class="text-muted d-block">Email</small>
                <div class="text-light">{{ $conversation->visitor_email ?: 'Anonymous / Not provided' }}</div>
            </div>
            <div class="mb-3">
                <small class="text-muted d-block">Target Department</small>
                <span class="badge bg-dark border border-secondary text-info">{{ ucfirst($conversation->department) }}</span>
            </div>
            <div class="mb-3">
                <small class="text-muted d-block">IP Address & Browser</small>
                <div class="text-light font-monospace small">{{ $conversation->ip_address }}</div>
                <small class="text-muted text-truncate d-block" style="font-size: 0.7rem;">{{ $conversation->user_agent }}</small>
            </div>
            <div class="mb-3">
                <small class="text-muted d-block">Started At</small>
                <div class="text-light small">{{ $conversation->created_at->format('Y-m-d H:i') }}</div>
            </div>

            <div class="border-top border-secondary pt-3 mt-3">
                <a href="{{ route('chat.whatsapp', ['department' => $conversation->department]) }}" target="_blank" class="btn btn-outline-success w-100">
                    <i class="bi bi-whatsapp me-2"></i> Handoff to WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let chatMsgCount = {{ $conversation->messages->count() }};
    const streamContainer = document.getElementById('adminChatStream');
    if (streamContainer) {
        streamContainer.scrollTop = streamContainer.scrollHeight;
    }

    @if($conversation->status === 'active')
    async function pollVisitorChat() {
        try {
            const res = await fetch('{{ route('admin.chat.poll-messages', $conversation->id) }}');
            if (!res.ok) return;
            const data = await res.json();

            if (data.status === 'success' && data.messages) {
                if (data.messages.length > chatMsgCount) {
                    // Check if new incoming message was from visitor
                    const newMessages = data.messages.slice(chatMsgCount);
                    const hasVisitorMsg = newMessages.some(m => m.sender_type === 'visitor');

                    if (hasVisitorMsg && typeof playNotificationSound === 'function') {
                        playNotificationSound();
                    }

                    // Render updated stream
                    let html = '';
                    data.messages.forEach(msg => {
                        const isAgent = msg.sender_type === 'agent';
                        const isBot = msg.sender_type === 'bot';
                        const bubbleClass = isAgent ? 'bg-primary text-white' : (isBot ? 'bg-dark border border-secondary text-info' : 'bg-secondary bg-opacity-50 text-light');

                        html += `
                            <div class="d-flex flex-column ${isAgent ? 'align-items-end' : 'align-items-start'}">
                                <div class="p-3 rounded-3 ${bubbleClass}" style="max-width: 80%; line-height: 1.5; font-size: 0.92rem;">
                                    <div class="d-flex align-items-center justify-content-between gap-3 mb-1" style="font-size: 0.72rem; opacity: 0.85;">
                                        <strong>${msg.sender_name}</strong>
                                        <span>${msg.time}</span>
                                    </div>
                                    <div>${msg.message}</div>
                                </div>
                            </div>
                        `;
                    });

                    if (streamContainer) {
                        streamContainer.innerHTML = html;
                        streamContainer.scrollTop = streamContainer.scrollHeight;
                    }

                    chatMsgCount = data.messages.length;
                }
            }
        } catch (e) {
            console.warn('Admin chat poll error:', e);
        }
    }

    // Poll chat conversation every 3.5 seconds
    setInterval(pollVisitorChat, 3500);
    @endif
</script>
@endpush
@endsection
