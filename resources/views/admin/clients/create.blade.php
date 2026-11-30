@extends('layouts.admin')

@section('title', 'Add Client')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Add Enterprise Client</h3>
        <p class="text-muted small mb-0">Record a new client for the homepage trust grid.</p>
    </div>
    <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary text-white">
        &larr; Back to Clients
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="admin-card">
            <form action="{{ route('admin.clients.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Client / Company Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Banco Nacional do Comércio">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Industry Sector</label>
                    <input type="text" name="industry" class="form-control" value="{{ old('industry') }}" placeholder="Banking, Government, Telecom, Logistics">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Logo Image URL</label>
                    <input type="text" name="logo_url" class="form-control" value="{{ old('logo_url') }}" placeholder="https://...">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Website URL</label>
                    <input type="text" name="website_url" class="form-control" value="{{ old('website_url') }}" placeholder="https://example.com">
                </div>
                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <label class="form-label text-light small fw-bold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 1) }}">
                    </div>
                    <div class="col-6 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input bg-primary border-0" type="checkbox" name="is_active" id="isActive" value="1" checked>
                            <label class="form-check-label text-light small fw-bold" for="isActive">Active</label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-check-lg me-1"></i> Save Client
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
