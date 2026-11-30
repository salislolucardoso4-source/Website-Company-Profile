@extends('layouts.admin')

@section('title', 'Add Testimonial')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Add Client Testimonial</h3>
        <p class="text-muted small mb-0">Record executive endorsement and satisfaction feedback.</p>
    </div>
    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary text-white">
        &larr; Back to Testimonials
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <form action="{{ route('admin.testimonials.store') }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Client Leader Name *</label>
                        <input type="text" name="client_name" class="form-control" value="{{ old('client_name') }}" required placeholder="e.g. Eng. Domingos da Costa">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Role / Title *</label>
                        <input type="text" name="client_role" class="form-control" value="{{ old('client_role') }}" required placeholder="e.g. Chief Information Officer (CIO)">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Company / Institution *</label>
                        <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}" required placeholder="e.g. Banco Nacional do Comércio">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Rating (Stars)</label>
                        <select name="rating" class="form-select">
                            <option value="5">5 Stars (Excellent)</option>
                            <option value="4">4 Stars (Very Good)</option>
                            <option value="3">3 Stars (Good)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Avatar Image URL</label>
                    <input type="text" name="avatar_url" class="form-control" value="{{ old('avatar_url') }}" placeholder="https://...">
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Testimonial Quote (EN) *</label>
                    <textarea name="quote_en" rows="4" class="form-control" required placeholder="What did the client say about Lolucloud / CS Networking / Salis Consulting?">{{ old('quote_en') }}</textarea>
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <label class="form-label text-light small fw-bold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 1) }}">
                    </div>
                    <div class="col-6 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input bg-primary border-0" type="checkbox" name="is_published" id="isPublished" value="1" checked>
                            <label class="form-check-label text-light small fw-bold" for="isPublished">Publish on Homepage</label>
                        </div>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input bg-primary border-0" type="checkbox" name="auto_translate" id="autoTranslate" value="1" checked>
                    <label class="form-check-label text-info small fw-bold" for="autoTranslate">
                        Auto-translate quote into Tetum, Portuguese & Indonesian
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-check-lg me-1"></i> Save Testimonial
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
