@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Edit User Profile</h3>
        <p class="text-muted small mb-0">Update credentials, role privilege, and avatar for {{ $user->name }}.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary text-white">
        &larr; Back to Users
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Full Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Email Address *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">New Password (leave empty to keep current)</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat new password">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-light small fw-bold">Administrative Role *</label>
                    <select name="role" class="form-select" required>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator (Manage Content & Messages)</option>
                        <option value="superadmin" {{ old('role', $user->role) == 'superadmin' ? 'selected' : '' }}>Super Administrator (Full System & User Control)</option>
                        <option value="analyst" {{ old('role', $user->role) == 'analyst' ? 'selected' : '' }}>Security Analyst (Read & Operations Support)</option>
                    </select>
                </div>

                <div class="d-flex align-items-center gap-3 mb-3 p-3 rounded-3" style="background: rgba(15, 23, 42, 0.5);">
                    <img src="{{ $user->avatar ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80' }}" 
                         alt="{{ $user->name }}" 
                         class="rounded-circle border border-secondary"
                         style="width: 50px; height: 50px; object-fit: cover;">
                    <div>
                        <div class="text-white fw-bold small">Current Profile Avatar</div>
                        <small class="text-muted">Upload a new file or input a URL below to change.</small>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Upload New Avatar Photo</label>
                        <input type="file" name="avatar_file" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Or Avatar Image URL</label>
                        <input type="text" name="avatar_url" class="form-control" value="{{ old('avatar_url', $user->avatar) }}">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top border-secondary pt-3">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary text-white">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
