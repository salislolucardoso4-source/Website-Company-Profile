@extends('layouts.admin')

@section('title', 'Add New Service')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Create Service</h3>
        <p class="text-muted small mb-0">Define capability scopes, financial pricing, brand division, and multilingual content.</p>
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

<form action="{{ route('admin.services.store') }}" method="POST">
    @csrf

    <div class="row g-4">
        <!-- Left: Multilingual Info -->
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary pb-3">
                    <h5 class="text-white fw-bold mb-0">Multilingual Details</h5>
                    <div class="form-check form-switch">
                        <input class="form-check-input bg-primary border-0" type="checkbox" name="auto_translate" id="autoTranslate" value="1" checked>
                        <label class="form-check-label text-info small fw-bold" for="autoTranslate">
                            <i class="bi bi-translate me-1"></i> Auto-translate into Tetum, Portuguese & Indonesian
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
                            <input type="text" name="title_en" class="form-control" value="{{ old('title_en') }}" required placeholder="e.g. Cloud Infrastructure & Managed Hosting">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Short Summary (EN) *</label>
                            <textarea name="summary_en" rows="2" class="form-control" required placeholder="Brief 1-2 sentence overview for cards...">{{ old('summary_en') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Full Architecture Description (EN) *</label>
                            <textarea name="description_en" rows="6" class="form-control" required placeholder="Comprehensive scope, technical architecture, and methodologies...">{{ old('description_en') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Key Capabilities / Deliverables (EN, one per line)</label>
                            <textarea name="features_en_raw" rows="4" class="form-control" placeholder="Multi-Zone Kubernetes Clusters&#10;Automated Daily Encrypted Backups&#10;DDoS Protection up to 2.5 Tbps&#10;99.99% SLA Uptime Guarantee">{{ old('features_en_raw') }}</textarea>
                        </div>
                    </div>

                    <!-- Tetum Tab -->
                    <div class="tab-pane fade" id="content-tet">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Service Title (Tetun)</label>
                            <input type="text" name="title_tet" class="form-control" value="{{ old('title_tet') }}" placeholder="Auto-generated if left blank">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Short Summary (Tetun)</label>
                            <textarea name="summary_tet" rows="2" class="form-control">{{ old('summary_tet') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Full Description (Tetun)</label>
                            <textarea name="description_tet" rows="6" class="form-control">{{ old('description_tet') }}</textarea>
                        </div>
                    </div>

                    <!-- Portuguese Tab -->
                    <div class="tab-pane fade" id="content-pt">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Service Title (Português)</label>
                            <input type="text" name="title_pt" class="form-control" value="{{ old('title_pt') }}" placeholder="Auto-generated if left blank">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Short Summary (Português)</label>
                            <textarea name="summary_pt" rows="2" class="form-control">{{ old('summary_pt') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Full Description (Português)</label>
                            <textarea name="description_pt" rows="6" class="form-control">{{ old('description_pt') }}</textarea>
                        </div>
                    </div>

                    <!-- Indonesian Tab -->
                    <div class="tab-pane fade" id="content-id">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Service Title (Bahasa Indonesia)</label>
                            <input type="text" name="title_id" class="form-control" value="{{ old('title_id') }}" placeholder="Auto-generated if left blank">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Short Summary (Bahasa Indonesia)</label>
                            <textarea name="summary_id" rows="2" class="form-control">{{ old('summary_id') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Full Description (Bahasa Indonesia)</label>
                            <textarea name="description_id" rows="6" class="form-control">{{ old('description_id') }}</textarea>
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
                        <option value="Lolucloud">Lolucloud (Cloud & Hosting)</option>
                        <option value="CS Networking Specialist">CS Networking Specialist (Security & SD-WAN)</option>
                        <option value="Salis IT Consulting">Salis IT Consulting (Software & Advisory)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Service Category *</label>
                    <select name="category" class="form-select" required>
                        <option value="cloud">Cloud Computing & Infrastructure</option>
                        <option value="cybersecurity">Cybersecurity & Pen-Testing</option>
                        <option value="software">Software Engineering & SaaS</option>
                        <option value="networking">Enterprise SD-WAN & Hardware</option>
                        <option value="consulting">IT Governance & Digital Transformation</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Icon (Bootstrap Icon class)</label>
                    <input type="text" name="icon" class="form-control" value="{{ old('icon', 'bi-cpu') }}" placeholder="bi-clouds-fill, bi-shield-lock-fill, bi-code-slash">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Custom Slug (optional)</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" placeholder="auto-generated-from-title">
                </div>
            </div>

            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3">Tech Stack & Financials</h5>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Tech Stack (comma separated)</label>
                    <input type="text" name="tech_stack_raw" class="form-control" value="{{ old('tech_stack_raw', 'Kubernetes, Docker, Terraform, Prometheus') }}" placeholder="Docker, Kubernetes, AWS, Fortinet">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-7">
                        <label class="form-label text-light small fw-bold">Starting Price (USD)</label>
                        <input type="number" step="0.01" name="price_starting" class="form-control" value="{{ old('price_starting', '250.00') }}" placeholder="250.00">
                    </div>
                    <div class="col-5">
                        <label class="form-label text-light small fw-bold">Price Unit</label>
                        <input type="text" name="price_unit" class="form-control" value="{{ old('price_unit', '/month') }}" placeholder="/month, /audit">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Featured Badge Text</label>
                    <input type="text" name="featured_badge" class="form-control" value="{{ old('featured_badge', 'Enterprise Ready') }}" placeholder="e.g. High Performance, ISO Ready">
                </div>
            </div>

            <div class="admin-card">
                <h5 class="text-white fw-bold mb-3">Publication Status</h5>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input bg-primary border-0" type="checkbox" name="is_featured" id="isFeatured" value="1" checked>
                    <label class="form-check-label text-light small fw-bold" for="isFeatured">Display on Homepage</label>
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input bg-primary border-0" type="checkbox" name="is_active" id="isActive" value="1" checked>
                    <label class="form-check-label text-light small fw-bold" for="isActive">Published / Active</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-check-lg me-1"></i> Save Service
                </button>
            </div>
        </div>
    </div>
</form>
@endsection
