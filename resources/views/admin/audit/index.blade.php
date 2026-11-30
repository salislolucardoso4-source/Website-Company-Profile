@extends('layouts.admin')

@section('title', 'Security Audit Logs')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Security & Admin Activity Audit Logs</h3>
        <p class="text-muted small mb-0">Immutable records of all administrative modifications, authentication events, and configuration updates.</p>
    </div>
</div>

<!-- Filters -->
<div class="admin-card mb-4 p-3">
    <form action="{{ route('admin.audit.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <select name="module" class="form-select form-select-sm">
                <option value="">All Modules</option>
                <option value="slides" {{ request('module') === 'slides' ? 'selected' : '' }}>Hero Slides</option>
                <option value="services" {{ request('module') === 'services' ? 'selected' : '' }}>Services</option>
                <option value="portfolio" {{ request('module') === 'portfolio' ? 'selected' : '' }}>Case Studies</option>
                <option value="settings" {{ request('module') === 'settings' ? 'selected' : '' }}>Settings</option>
                <option value="live_chat" {{ request('module') === 'live_chat' ? 'selected' : '' }}>Live Chat</option>
                <option value="auth" {{ request('module') === 'auth' ? 'selected' : '' }}>Authentication</option>
            </select>
        </div>
        <div class="col-md-4">
            <select name="action" class="form-select form-select-sm">
                <option value="">All Actions</option>
                <option value="create" {{ request('action') === 'create' ? 'selected' : '' }}>Create</option>
                <option value="update" {{ request('action') === 'update' ? 'selected' : '' }}>Update</option>
                <option value="delete" {{ request('action') === 'delete' ? 'selected' : '' }}>Delete</option>
                <option value="login" {{ request('action') === 'login' ? 'selected' : '' }}>Login</option>
                <option value="logout" {{ request('action') === 'logout' ? 'selected' : '' }}>Logout</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-info w-100">Filter Logs</button>
            <a href="{{ route('admin.audit.index') }}" class="btn btn-sm btn-outline-secondary text-white">Reset</a>
        </div>
    </form>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark-custom align-middle">
            <thead>
                <tr>
                    <th style="width: 170px;">Timestamp</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>Description</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td><small class="text-muted">{{ $log->created_at->format('Y-m-d H:i:s') }}</small></td>
                        <td>
                            <div class="fw-semibold text-white small">{{ $log->user->name ?? 'System' }}</div>
                            <small class="text-muted">{{ $log->user->email ?? '' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-dark border border-secondary text-info text-uppercase" style="font-size: 0.7rem;">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ ucfirst($log->module) }}</span>
                        </td>
                        <td>
                            <div class="text-light small">{{ $log->description }}</div>
                        </td>
                        <td>
                            <small class="text-muted font-monospace">{{ $log->ip_address }}</small>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No audit logs matching this criteria.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $logs->links() }}
    </div>
</div>
@endsection
