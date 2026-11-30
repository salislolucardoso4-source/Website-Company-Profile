@extends('layouts.admin')

@section('title', 'Add Team Member')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Add Team Member</h3>
        <p class="text-muted small mb-0">Add an executive, engineer, cybersecurity expert, or consultant to your team showcase.</p>
    </div>
    <a href="{{ route('admin.teams.index') }}" class="btn btn-outline-secondary text-white">
        &larr; Back to Team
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

<form action="{{ route('admin.teams.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">
        <!-- Left: Details & Multilingual Info -->
        <div class="col-lg-8">
            <!-- Basic Identity -->
            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">Member Identity</h5>
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label text-light small fw-bold">Full Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Dr. Alexandre Da Silva">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label text-light small fw-bold">Department / Division</label>
                        <select name="department" class="form-select">
                            <option value="Executive Leadership" {{ old('department') == 'Executive Leadership' ? 'selected' : '' }}>Executive Leadership</option>
                            <option value="Cloud & Infrastructure" {{ old('department') == 'Cloud & Infrastructure' ? 'selected' : '' }}>Cloud & Infrastructure</option>
                            <option value="Cybersecurity & SOC" {{ old('department') == 'Cybersecurity & SOC' ? 'selected' : '' }}>Cybersecurity & SOC</option>
                            <option value="Software Engineering" {{ old('department') == 'Software Engineering' ? 'selected' : '' }}>Software Engineering</option>
                            <option value="Consulting & Advisory" {{ old('department') == 'Consulting & Advisory' ? 'selected' : '' }}>Consulting & Advisory</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Multilingual Role & Bio -->
            <div class="admin-card">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary pb-3">
                    <h5 class="text-white fw-bold mb-0">Role & Biography (Multilingual)</h5>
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
                            🇮🇩 Indonesia
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="langTabsContent">
                    <!-- English (Primary) -->
                    <div class="tab-pane fade show active" id="content-en" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Job Title / Role (EN) *</label>
                            <input type="text" name="role_en" class="form-control" value="{{ old('role_en') }}" required placeholder="e.g. Chief Executive Officer & Cloud Architect">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Professional Bio (EN)</label>
                            <textarea name="bio_en" rows="4" class="form-control" placeholder="Brief professional background, certifications, achievements, and technical expertise...">{{ old('bio_en') }}</textarea>
                        </div>
                    </div>

                    <!-- Tetun -->
                    <div class="tab-pane fade" id="content-tet" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Pozisaun / Titulu (Tetun)</label>
                            <input type="text" name="role_tet" class="form-control" value="{{ old('role_tet') }}" placeholder="Pozisaun iha lian Tetun (optional)">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Biografia Profisionál (Tetun)</label>
                            <textarea name="bio_tet" rows="4" class="form-control" placeholder="Deskrisaun badak iha lian Tetun...">{{ old('bio_tet') }}</textarea>
                        </div>
                    </div>

                    <!-- Portuguese -->
                    <div class="tab-pane fade" id="content-pt" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Cargo / Função (Português)</label>
                            <input type="text" name="role_pt" class="form-control" value="{{ old('role_pt') }}" placeholder="Cargo em Português (opcional)">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Biografia Profissional (Português)</label>
                            <textarea name="bio_pt" rows="4" class="form-control" placeholder="Biografia profissional em Português...">{{ old('bio_pt') }}</textarea>
                        </div>
                    </div>

                    <!-- Indonesian -->
                    <div class="tab-pane fade" id="content-id" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Jabatan / Peran (Indonesia)</label>
                            <input type="text" name="role_id" class="form-control" value="{{ old('role_id') }}" placeholder="Jabatan dalam Bahasa Indonesia (opsional)">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Biografi Profesional (Indonesia)</label>
                            <textarea name="bio_id" rows="4" class="form-control" placeholder="Biografi profesional dalam Bahasa Indonesia...">{{ old('bio_id') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Photo, Social Contacts & Publishing Settings -->
        <div class="col-lg-4">
            <!-- Photo Upload & URL -->
            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">Profile Photo</h5>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Upload Photo File</label>
                    <input type="file" name="photo_file" class="form-control" accept="image/*">
                    <small class="text-muted d-block mt-1">Recommended: Square format 600x600px. JPG, PNG or WebP.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Or Photo Image URL</label>
                    <input type="text" name="photo_url" class="form-control" value="{{ old('photo_url') }}" placeholder="https://images.unsplash.com/...">
                </div>
            </div>

            <!-- Social Links & Contact -->
            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">Contact & Social Links</h5>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="name@lolucloud.com">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">LinkedIn Profile URL</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary text-info"><i class="bi bi-linkedin"></i></span>
                        <input type="url" name="linkedin_url" class="form-control" value="{{ old('linkedin_url') }}" placeholder="https://linkedin.com/in/username">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">GitHub Profile URL</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary text-light"><i class="bi bi-github"></i></span>
                        <input type="url" name="github_url" class="form-control" value="{{ old('github_url') }}" placeholder="https://github.com/username">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Twitter / X URL</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary text-primary"><i class="bi bi-twitter-x"></i></span>
                        <input type="url" name="twitter_url" class="form-control" value="{{ old('twitter_url') }}" placeholder="https://x.com/username">
                    </div>
                </div>
            </div>

            <!-- Publishing & Order -->
            <div class="admin-card">
                <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">Publishing Status</h5>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 1) }}" min="0">
                    <small class="text-muted">Ascending order (1 appears first).</small>
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input bg-success border-0" type="checkbox" name="is_published" id="isPublished" value="1" checked>
                    <label class="form-check-label text-white" for="isPublished">
                        Display on Public Website
                    </label>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-check-lg me-1"></i> Save Team Member
                </button>
            </div>
        </div>
    </div>
</form>
@endsection
