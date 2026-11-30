@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">User Management</h3>
        <p class="text-muted small mb-0">Control administrative access, staff credentials, roles, and security permissions.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-1"></i> Add New User
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Search & Filter Card -->
<div class="admin-card mb-4 p-3">
    <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-dark border-secondary text-muted"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Search by name or email..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="role" class="form-select form-select-sm">
                <option value="">All Roles</option>
                <option value="superadmin" {{ request('role') == 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="analyst" {{ request('role') == 'analyst' ? 'selected' : '' }}>Security Analyst</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-outline-info">Filter</button>
            @if(request('search') || request('role'))
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary text-white">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- Users Table -->
<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark-custom align-middle">
            <thead>
                <tr>
                    <th style="width: 60px;">Avatar</th>
                    <th>User Profile</th>
                    <th>Role & Permissions</th>
                    <th>Last Active</th>
                    <th>Created</th>
                    <th style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <img src="{{ $user->avatar ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80' }}" 
                                 alt="{{ $user->name }}" 
                                 class="rounded-circle border border-secondary"
                                 style="width: 44px; height: 44px; object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-bold text-white d-flex align-items-center gap-2">
                                {{ $user->name }}
                                @if(auth()->id() === $user->id)
                                    <span class="badge bg-info text-dark" style="font-size: 0.65rem;">YOU</span>
                                @endif
                            </div>
                            <small class="text-muted">{{ $user->email }}</small>
                        </td>
                        <td>
                            @if($user->role === 'superadmin')
                                <span class="badge bg-danger"><i class="bi bi-shield-fill-check me-1"></i> SUPERADMIN</span>
                            @elseif($user->role === 'admin')
                                <span class="badge bg-primary"><i class="bi bi-person-check me-1"></i> ADMINISTRATOR</span>
                            @else
                                <span class="badge bg-secondary"><i class="bi bi-shield me-1"></i> ANALYST</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-light">
                                {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never logged in' }}
                            </small>
                        </td>
                        <td>
                            <small class="text-muted">{{ $user->created_at->format('M d, Y') }}</small>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-info" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Delete user {{ $user->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-outline-secondary opacity-50" disabled title="Cannot delete self">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-people display-6 d-block mb-2 opacity-50"></i>
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
