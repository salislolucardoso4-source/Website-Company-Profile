@extends('layouts.admin')

@section('title', 'Edit Client')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Edit Client #{{ $client->id }}</h3>
        <p class="text-muted small mb-0">{{ $client->name }}</p>
    </div>
    <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary text-white">
        &larr; Back to Clients
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="admin-card">
            <form action="{{ route('admin.clients.update', $client->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Client / Company Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $client->name) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Industry Sector</label>
                    <input type="text" name="industry" class="form-control" value="{{ old('industry', $client->industry) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Logo Image URL</label>
                    <input type="text" name="logo_url" class="form-control" value="{{ old('logo_url', $client->logo_url) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Website URL</label>
                    <input type="text" name="website_url" class="form-control" value="{{ old('website_url', $client->website_url) }}">
                </div>
                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <label class="form-label text-light small fw-bold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $client->sort_order) }}">
                    </div>
                    <div class="col-6 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input bg-primary border-0" type="checkbox" name="is_active" id="isActive" value="1" {{ $client->is_active ? 'checked' : '' }}>
                            <label class="form-check-label text-light small fw-bold" for="isActive">Active</label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-check-lg me-1"></i> Update Client
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
