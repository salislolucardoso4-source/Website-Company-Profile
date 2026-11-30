@extends('layouts.admin')

@section('title', 'Add New User')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Create Admin User</h3>
        <p class="text-muted small mb-0">Grant administrative access, configure role permissions, and setup security credentials.</p>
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
            <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Full Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Maria Da Costa">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Email Address *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="maria@lolucloud.com">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Password *</label>
                        <input type="password" name="password" class="form-control" required placeholder="Minimum 8 characters">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Confirm Password *</label>
                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Repeat password">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-light small fw-bold">Administrative Role *</label>
                    <select name="role" class="form-select" required>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator (Manage Content & Messages)</option>
                        <option value="superadmin" {{ old('role') == 'superadmin' ? 'selected' : '' }}>Super Administrator (Full System & User Control)</option>
                        <option value="analyst" {{ old('role') == 'analyst' ? 'selected' : '' }}>Security Analyst (Read & Operations Support)</option>
                    </select>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Upload Avatar Photo</label>
                        <input type="file" name="avatar_file" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Or Avatar Image URL</label>
                        <input type="text" name="avatar_url" class="form-control" value="{{ old('avatar_url') }}" placeholder="https://images.unsplash.com/...">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top border-secondary pt-3">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary text-white">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Create User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
