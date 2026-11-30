@extends('layouts.admin')

@section('title', 'Inquiry Details')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Inquiry #{{ $message->id }} Details</h3>
        <p class="text-muted small mb-0">From: {{ $message->name }} &bull; {{ $message->email }}</p>
    </div>
    <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary text-white">
        &larr; Back to Inquiries
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card mb-4">
            <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-3">Consultation Scope & Message</h5>
            <div class="p-3 rounded bg-dark border border-secondary text-light mb-4" style="line-height: 1.8; font-size: 1rem; white-space: pre-wrap;">{{ $message->message }}</div>

            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted d-block">Requested Division / Service</small>
                    <div class="text-info fw-bold">{{ $message->service_interest ?: 'General Consultation' }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">Budget Range</small>
                    <div class="text-light fw-bold">{{ $message->budget_range ?: 'Not specified' }}</div>
                </div>
            </div>
        </div>

        <!-- Admin Response & Notes -->
        <div class="admin-card">
            <h5 class="text-white fw-bold mb-3">Internal Status & Admin Notes</h5>
            <form action="{{ route('admin.messages.status', $message->id) }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Update Inquiry Status</label>
                        <select name="status" class="form-select">
                            <option value="new" {{ $message->status === 'new' ? 'selected' : '' }}>New (Unread)</option>
                            <option value="read" {{ $message->status === 'read' ? 'selected' : '' }}>Read (Under Review)</option>
                            <option value="replied" {{ $message->status === 'replied' ? 'selected' : '' }}>Replied / In Progress</option>
                            <option value="archived" {{ $message->status === 'archived' ? 'selected' : '' }}>Archived / Resolved</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-light small fw-bold">Admin Follow-up Notes</label>
                        <textarea name="admin_notes" rows="3" class="form-control" placeholder="Internal notes for directors (e.g. Assigned to Cloud Architect, sent initial quote draft)...">{{ $message->admin_notes }}</textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> Update Status & Save Notes
                </button>
            </form>
        </div>
    </div>

    <!-- Right: Sender Profile -->
    <div class="col-lg-4">
        <div class="admin-card mb-4">
            <h5 class="text-white fw-bold mb-3">Sender Profile</h5>
            <div class="mb-3">
                <small class="text-muted d-block">Contact Name</small>
                <div class="text-white fw-bold">{{ $message->name }}</div>
            </div>
            <div class="mb-3">
                <small class="text-muted d-block">Corporate Email</small>
                <a href="mailto:{{ $message->email }}" class="text-info text-decoration-none">
                    <i class="bi bi-envelope me-1"></i> {{ $message->email }}
                </a>
            </div>
            <div class="mb-3">
                <small class="text-muted d-block">Phone / WhatsApp</small>
                <div class="text-light">
                    @if($message->phone)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $message->phone) }}" target="_blank" class="text-success text-decoration-none">
                            <i class="bi bi-whatsapp me-1"></i> {{ $message->phone }}
                        </a>
                    @else
                        <span class="text-muted">Not provided</span>
                    @endif
                </div>
            </div>
            <div class="mb-3">
                <small class="text-muted d-block">Organization / Company</small>
                <div class="text-light">{{ $message->company ?: '-' }}</div>
            </div>
            <div class="border-top border-secondary pt-3 mt-3">
                <small class="text-muted d-block">Submitted At</small>
                <div class="text-light small">{{ $message->created_at->format('Y-m-d H:i:s') }}</div>
                <small class="text-muted d-block mt-2">Sender IP Address</small>
                <div class="text-light font-monospace small">{{ $message->ip_address }}</div>
            </div>
        </div>

        <div class="admin-card">
            <h6 class="text-white fw-bold mb-3">Quick Actions</h6>
            <a href="mailto:{{ $message->email }}?subject={{ urlencode('Regarding your consultation with Lolucloud Technologies') }}" class="btn btn-outline-info w-100 mb-2">
                <i class="bi bi-reply-fill me-1"></i> Reply via Corporate Email
            </a>
            @if($message->phone)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $message->phone) }}" target="_blank" class="btn btn-outline-success w-100 mb-2">
                    <i class="bi bi-whatsapp me-1"></i> Chat on WhatsApp
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
