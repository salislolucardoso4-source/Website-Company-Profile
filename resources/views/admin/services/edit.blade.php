@extends('layouts.admin')

@section('title', 'Edit Service')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Edit Service #{{ $service->id }}</h3>
        <p class="text-muted small mb-0">{{ $service->title_en }}</p>
    </div>
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary text-white">
        &larr; Back to Services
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

<form action="{{ route('admin.services.update', $service->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row g-4">
        <!-- Left: Multilingual Info -->
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary pb-3">
                    <h5 class="text-white fw-bold mb-0">Multilingual Details</h5>
                    <div class="form-check form-switch">
                        <input class="form-check-input bg-primary border-0" type="checkbox" name="auto_translate" id="autoTranslate" value="1">
                        <label class="form-check-label text-info small fw-bold" for="autoTranslate">
                            <i class="bi bi-translate me-1"></i> Auto-fill empty languages with Google Translate
                        </label>
                    </div>
                </div>

                <ul class="nav nav-pills mb-4" id="langTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="tab-en" data-bs-toggle="pill" data-bs-target="#content-en" type="button">
                            🇺🇸 English (Default)
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="tab-tet" data-bs-toggle="pill" data-bs-target="#content-tet" type="button">
                            🇹🇱 Tetun
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="tab-pt" data-bs-toggle="pill" data-bs-target="#content-pt" type="button">
                            🇵🇹 Português
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="tab-id" data-bs-toggle="pill" data-bs-target="#content-id" type="button">
                            🇮🇩 Bahasa Indonesia
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- English Tab -->
                    <div class="tab-pane fade show active" id="content-en">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Service Title (EN) *</label>
                            <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $service->title_en) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Short Summary (EN) *</label>
                            <textarea name="summary_en" rows="2" class="form-control" required>{{ old('summary_en', $service->summary_en) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Full Architecture Description (EN) *</label>
                            <textarea name="description_en" rows="6" class="form-control" required>{{ old('description_en', $service->description_en) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Key Capabilities / Deliverables (EN, one per line)</label>
                            <textarea name="features_en_raw" rows="4" class="form-control">@if(!empty($service->features_en) && is_array($service->features_en)){{ implode("\n", $service->features_en) }}@endif</textarea>
                        </div>
                    </div>

                    <!-- Tetum Tab -->
                    <div class="tab-pane fade" id="content-tet">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Service Title (Tetun)</label>
                            <input type="text" name="title_tet" class="form-control" value="{{ old('title_tet', $service->title_tet) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Short Summary (Tetun)</label>
                            <textarea name="summary_tet" rows="2" class="form-control">{{ old('summary_tet', $service->summary_tet) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Full Description (Tetun)</label>
                            <textarea name="description_tet" rows="6" class="form-control">{{ old('description_tet', $service->description_tet) }}</textarea>
                        </div>
                    </div>

                    <!-- Portuguese Tab -->
                    <div class="tab-pane fade" id="content-pt">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Service Title (Português)</label>
                            <input type="text" name="title_pt" class="form-control" value="{{ old('title_pt', $service->title_pt) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Short Summary (Português)</label>
                            <textarea name="summary_pt" rows="2" class="form-control">{{ old('summary_pt', $service->summary_pt) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Full Description (Português)</label>
                            <textarea name="description_pt" rows="6" class="form-control">{{ old('description_pt', $service->description_pt) }}</textarea>
                        </div>
                    </div>

                    <!-- Indonesian Tab -->
                    <div class="tab-pane fade" id="content-id">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Service Title (Bahasa Indonesia)</label>
                            <input type="text" name="title_id" class="form-control" value="{{ old('title_id', $service->title_id) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Short Summary (Bahasa Indonesia)</label>
                            <textarea name="summary_id" rows="2" class="form-control">{{ old('summary_id', $service->summary_id) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Full Description (Bahasa Indonesia)</label>
                            <textarea name="description_id" rows="6" class="form-control">{{ old('description_id', $service->description_id) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Technical & Financial Settings -->
        <div class="col-lg-4">
            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3">Classification & Branding</h5>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Brand Division *</label>
                    <select name="brand_focus" class="form-select" required>
                        <option value="Lolucloud" {{ $service->brand_focus === 'Lolucloud' ? 'selected' : '' }}>Lolucloud (Cloud & Hosting)</option>
                        <option value="CS Networking Specialist" {{ $service->brand_focus === 'CS Networking Specialist' ? 'selected' : '' }}>CS Networking Specialist (Security & SD-WAN)</option>
                        <option value="Salis IT Consulting" {{ $service->brand_focus === 'Salis IT Consulting' ? 'selected' : '' }}>Salis IT Consulting (Software & Advisory)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Service Category *</label>
                    <select name="category" class="form-select" required>
                        <option value="cloud" {{ $service->category === 'cloud' ? 'selected' : '' }}>Cloud Computing & Infrastructure</option>
                        <option value="cybersecurity" {{ $service->category === 'cybersecurity' ? 'selected' : '' }}>Cybersecurity & Pen-Testing</option>
                        <option value="software" {{ $service->category === 'software' ? 'selected' : '' }}>Software Engineering & SaaS</option>
                        <option value="networking" {{ $service->category === 'networking' ? 'selected' : '' }}>Enterprise SD-WAN & Hardware</option>
                        <option value="consulting" {{ $service->category === 'consulting' ? 'selected' : '' }}>IT Governance & Digital Transformation</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Icon (Bootstrap Icon class)</label>
                    <input type="text" name="icon" class="form-control" value="{{ old('icon', $service->icon) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Custom Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $service->slug) }}">
                </div>
            </div>

            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3">Tech Stack & Financials</h5>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Tech Stack (comma separated)</label>
                    <input type="text" name="tech_stack_raw" class="form-control" value="{{ old('tech_stack_raw', !empty($service->tech_stack) ? implode(', ', $service->tech_stack) : '') }}">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-7">
                        <label class="form-label text-light small fw-bold">Starting Price (USD)</label>
                        <input type="number" step="0.01" name="price_starting" class="form-control" value="{{ old('price_starting', $service->price_starting) }}">
                    </div>
                    <div class="col-5">
                        <label class="form-label text-light small fw-bold">Price Unit</label>
                        <input type="text" name="price_unit" class="form-control" value="{{ old('price_unit', $service->price_unit) }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Featured Badge Text</label>
                    <input type="text" name="featured_badge" class="form-control" value="{{ old('featured_badge', $service->featured_badge) }}">
                </div>
            </div>

            <div class="admin-card">
                <h5 class="text-white fw-bold mb-3">Publication Status</h5>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input bg-primary border-0" type="checkbox" name="is_featured" id="isFeatured" value="1" {{ $service->is_featured ? 'checked' : '' }}>
                    <label class="form-check-label text-light small fw-bold" for="isFeatured">Display on Homepage</label>
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input bg-primary border-0" type="checkbox" name="is_active" id="isActive" value="1" {{ $service->is_active ? 'checked' : '' }}>
                    <label class="form-check-label text-light small fw-bold" for="isActive">Published / Active</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-check-lg me-1"></i> Update Service
                </button>
            </div>
        </div>
    </div>
</form>
@endsection
