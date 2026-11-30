@extends('layouts.admin')

@section('title', 'Add Case Study')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Create Case Study</h3>
        <p class="text-muted small mb-0">Record challenges, architectural solutions, and quantified business metrics.</p>
    </div>
    <a href="{{ route('admin.portfolio.index') }}" class="btn btn-outline-secondary text-white">
        &larr; Back to Case Studies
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

<form action="{{ route('admin.portfolio.store') }}" method="POST">
    @csrf

    <div class="row g-4">
        <!-- Left: Multilingual Info -->
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary pb-3">
                    <h5 class="text-white fw-bold mb-0">Multilingual Case Study Details</h5>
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
                            <label class="form-label text-light small fw-bold">Case Study Title (EN) *</label>
                            <input type="text" name="title_en" class="form-control" value="{{ old('title_en') }}" required placeholder="e.g. National Commercial Bank: High-Availability Cloud & Disaster Recovery">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Executive Summary (EN) *</label>
                            <textarea name="summary_en" rows="2" class="form-control" required placeholder="Brief 1-2 sentence overview of the deployment...">{{ old('summary_en') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">1. The Client Challenge & Pain Points (EN) *</label>
                            <textarea name="challenge_en" rows="4" class="form-control" required placeholder="What operational bottleneck or regulatory requirement did the client face?">{{ old('challenge_en') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">2. The Architectural Solution & Strategy (EN) *</label>
                            <textarea name="solution_en" rows="4" class="form-control" required placeholder="How did Lolucloud / CS Networking / Salis Consulting architect the solution?">{{ old('solution_en') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">3. Quantified Results & Business Impact (EN) *</label>
                            <textarea name="results_en" rows="4" class="form-control" required placeholder="What were the measured outcomes? e.g. 99.998% uptime, -68% latency...">{{ old('results_en') }}</textarea>
                        </div>
                    </div>

                    <!-- Tetum Tab -->
                    <div class="tab-pane fade" id="content-tet">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Title (Tetun)</label>
                            <input type="text" name="title_tet" class="form-control" value="{{ old('title_tet') }}" placeholder="Auto-generated if left blank">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Executive Summary (Tetun)</label>
                            <textarea name="summary_tet" rows="2" class="form-control">{{ old('summary_tet') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Challenge (Tetun)</label>
                            <textarea name="challenge_tet" rows="3" class="form-control">{{ old('challenge_tet') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Solution (Tetun)</label>
                            <textarea name="solution_tet" rows="3" class="form-control">{{ old('solution_tet') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Results (Tetun)</label>
                            <textarea name="results_tet" rows="3" class="form-control">{{ old('results_tet') }}</textarea>
                        </div>
                    </div>

                    <!-- Portuguese Tab -->
                    <div class="tab-pane fade" id="content-pt">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Title (Português)</label>
                            <input type="text" name="title_pt" class="form-control" value="{{ old('title_pt') }}" placeholder="Auto-generated if left blank">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Executive Summary (Português)</label>
                            <textarea name="summary_pt" rows="2" class="form-control">{{ old('summary_pt') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Challenge (Português)</label>
                            <textarea name="challenge_pt" rows="3" class="form-control">{{ old('challenge_pt') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Solution (Português)</label>
                            <textarea name="solution_pt" rows="3" class="form-control">{{ old('solution_pt') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Results (Português)</label>
                            <textarea name="results_pt" rows="3" class="form-control">{{ old('results_pt') }}</textarea>
                        </div>
                    </div>

                    <!-- Indonesian Tab -->
                    <div class="tab-pane fade" id="content-id">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Title (Bahasa Indonesia)</label>
                            <input type="text" name="title_id" class="form-control" value="{{ old('title_id') }}" placeholder="Auto-generated if left blank">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Executive Summary (Bahasa Indonesia)</label>
                            <textarea name="summary_id" rows="2" class="form-control">{{ old('summary_id') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Challenge (Bahasa Indonesia)</label>
                            <textarea name="challenge_id" rows="3" class="form-control">{{ old('challenge_id') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Solution (Bahasa Indonesia)</label>
                            <textarea name="solution_id" rows="3" class="form-control">{{ old('solution_id') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Results (Bahasa Indonesia)</label>
                            <textarea name="results_id" rows="3" class="form-control">{{ old('results_id') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Client & Technical Settings -->
        <div class="col-lg-4">
            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3">Client & Industry</h5>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Client / Entity Name *</label>
                    <input type="text" name="client_name" class="form-control" value="{{ old('client_name') }}" required placeholder="e.g. Banco Nacional do Comércio">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Client Industry</label>
                    <input type="text" name="client_industry" class="form-control" value="{{ old('client_industry') }}" placeholder="Banking, Government, Telecom, Logistics">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label text-light small fw-bold">Project Year</label>
                        <input type="text" name="project_year" class="form-control" value="{{ old('project_year', date('Y')) }}">
                    </div>
                    <div class="col-6">
                        <label class="form-label text-light small fw-bold">Category *</label>
                        <select name="category" class="form-select" required>
                            <option value="cloud">Cloud & Infrastructure</option>
                            <option value="cybersecurity">Cybersecurity & Pen-Testing</option>
                            <option value="software">Software & Microservices</option>
                            <option value="consulting">IT Governance & Consulting</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Custom Slug (optional)</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
                </div>
            </div>

            <!-- Key Metrics / KPIs -->
            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3">Quantified Metrics (KPIs)</h5>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <input type="text" name="metrics_labels[]" class="form-control form-control-sm" placeholder="Label: Measured Uptime" value="Measured Uptime">
                    </div>
                    <div class="col-6">
                        <input type="text" name="metrics_values[]" class="form-control form-control-sm" placeholder="Value: 99.998%" value="99.998%">
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <input type="text" name="metrics_labels[]" class="form-control form-control-sm" placeholder="Label: Latency" value="Latency Reduction">
                    </div>
                    <div class="col-6">
                        <input type="text" name="metrics_values[]" class="form-control form-control-sm" placeholder="Value: -68%" value="-68%">
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <input type="text" name="metrics_labels[]" class="form-control form-control-sm" placeholder="Label: Recovery Time" value="RTO Target">
                    </div>
                    <div class="col-6">
                        <input type="text" name="metrics_values[]" class="form-control form-control-sm" placeholder="Value: < 45s" value="< 45s">
                    </div>
                </div>
            </div>

            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3">Visuals & Tech Stack</h5>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Image URL</label>
                    <input type="text" name="image_url" class="form-control" value="{{ old('image_url', 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Tech Stack (comma separated)</label>
                    <input type="text" name="tech_stack_raw" class="form-control" value="{{ old('tech_stack_raw', 'Kubernetes, PostgreSQL HA, Ceph, Prometheus') }}">
                </div>
            </div>

            <div class="admin-card">
                <h5 class="text-white fw-bold mb-3">Publication Status</h5>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input bg-primary border-0" type="checkbox" name="is_featured" id="isFeatured" value="1" checked>
                    <label class="form-check-label text-light small fw-bold" for="isFeatured">Featured on Homepage</label>
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input bg-primary border-0" type="checkbox" name="is_active" id="isActive" value="1" checked>
                    <label class="form-check-label text-light small fw-bold" for="isActive">Published / Active</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-check-lg me-1"></i> Save Case Study
                </button>
            </div>
        </div>
    </div>
</form>
@endsection
