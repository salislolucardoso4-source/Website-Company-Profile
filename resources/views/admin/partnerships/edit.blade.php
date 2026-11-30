@extends('layouts.admin')

@section('title', 'Edit Partnership')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Edit Partnership #{{ $partnership->id }}</h3>
        <p class="text-muted small mb-0">{{ $partnership->name }}</p>
    </div>
    <a href="{{ route('admin.partnerships.index') }}" class="btn btn-outline-secondary text-white">
        &larr; Back to Partnerships
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <form action="{{ route('admin.partnerships.update', $partnership->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Partner Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $partnership->name) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Partnership Tier *</label>
                    <input type="text" name="tier" class="form-control" value="{{ old('tier', $partnership->tier) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Description (EN) *</label>
                    <textarea name="description_en" rows="3" class="form-control" required>{{ old('description_en', $partnership->description_en) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Website URL</label>
                    <input type="text" name="website_url" class="form-control" value="{{ old('website_url', $partnership->website_url) }}">
                </div>
                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <label class="form-label text-light small fw-bold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $partnership->sort_order) }}">
                    </div>
                    <div class="col-6 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input bg-primary border-0" type="checkbox" name="is_active" id="isActive" value="1" {{ $partnership->is_active ? 'checked' : '' }}>
                            <label class="form-check-label text-light small fw-bold" for="isActive">Active</label>
                        </div>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input bg-primary border-0" type="checkbox" name="auto_translate" id="autoTranslate" value="1">
                    <label class="form-check-label text-info small fw-bold" for="autoTranslate">
                        Auto-fill empty translations with Google Translate
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-check-lg me-1"></i> Update Partnership
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
