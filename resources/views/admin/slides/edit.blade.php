@extends('layouts.admin')

@section('title', 'Edit Hero Slide')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Edit Hero Slide #{{ $slide->id }}</h3>
        <p class="text-muted small mb-0">{{ $slide->title_en }}</p>
    </div>
    <a href="{{ route('admin.slides.index') }}" class="btn btn-outline-secondary text-white">
        &larr; Back to Slides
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

<form action="{{ route('admin.slides.update', $slide->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row g-4">
        <!-- Left: Multilingual Content (Tabs) -->
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary pb-3">
                    <h5 class="text-white fw-bold mb-0">Multilingual Slide Content</h5>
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
                            <label class="form-label text-light small fw-bold">Badge / Subheading (EN)</label>
                            <input type="text" name="badge_en" class="form-control" value="{{ old('badge_en', $slide->badge_en) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Headline Title (EN) *</label>
                            <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $slide->title_en) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Subtitle / Highlight (EN)</label>
                            <input type="text" name="subtitle_en" class="form-control" value="{{ old('subtitle_en', $slide->subtitle_en) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Description Paragraph (EN)</label>
                            <textarea name="description_en" rows="3" class="form-control">{{ old('description_en', $slide->description_en) }}</textarea>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-light small fw-bold">Primary Button Text (EN)</label>
                                <input type="text" name="button_primary_text_en" class="form-control" value="{{ old('button_primary_text_en', $slide->button_primary_text_en) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-light small fw-bold">Secondary Button Text (EN)</label>
                                <input type="text" name="button_secondary_text_en" class="form-control" value="{{ old('button_secondary_text_en', $slide->button_secondary_text_en) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Tetum Tab -->
                    <div class="tab-pane fade" id="content-tet">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Badge (Tetun)</label>
                            <input type="text" name="badge_tet" class="form-control" value="{{ old('badge_tet', $slide->badge_tet) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Headline Title (Tetun)</label>
                            <input type="text" name="title_tet" class="form-control" value="{{ old('title_tet', $slide->title_tet) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Subtitle (Tetun)</label>
                            <input type="text" name="subtitle_tet" class="form-control" value="{{ old('subtitle_tet', $slide->subtitle_tet) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Description (Tetun)</label>
                            <textarea name="description_tet" rows="3" class="form-control">{{ old('description_tet', $slide->description_tet) }}</textarea>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-light small fw-bold">Primary Button Text (Tetun)</label>
                                <input type="text" name="button_primary_text_tet" class="form-control" value="{{ old('button_primary_text_tet', $slide->button_primary_text_tet) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-light small fw-bold">Secondary Button Text (Tetun)</label>
                                <input type="text" name="button_secondary_text_tet" class="form-control" value="{{ old('button_secondary_text_tet', $slide->button_secondary_text_tet) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Portuguese Tab -->
                    <div class="tab-pane fade" id="content-pt">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Badge (Português)</label>
                            <input type="text" name="badge_pt" class="form-control" value="{{ old('badge_pt', $slide->badge_pt) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Headline Title (Português)</label>
                            <input type="text" name="title_pt" class="form-control" value="{{ old('title_pt', $slide->title_pt) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Subtitle (Português)</label>
                            <input type="text" name="subtitle_pt" class="form-control" value="{{ old('subtitle_pt', $slide->subtitle_pt) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Description (Português)</label>
                            <textarea name="description_pt" rows="3" class="form-control">{{ old('description_pt', $slide->description_pt) }}</textarea>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-light small fw-bold">Primary Button Text (Português)</label>
                                <input type="text" name="button_primary_text_pt" class="form-control" value="{{ old('button_primary_text_pt', $slide->button_primary_text_pt) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-light small fw-bold">Secondary Button Text (Português)</label>
                                <input type="text" name="button_secondary_text_pt" class="form-control" value="{{ old('button_secondary_text_pt', $slide->button_secondary_text_pt) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Indonesian Tab -->
                    <div class="tab-pane fade" id="content-id">
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Badge (Bahasa Indonesia)</label>
                            <input type="text" name="badge_id" class="form-control" value="{{ old('badge_id', $slide->badge_id) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Headline Title (Bahasa Indonesia)</label>
                            <input type="text" name="title_id" class="form-control" value="{{ old('title_id', $slide->title_id) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Subtitle (Bahasa Indonesia)</label>
                            <input type="text" name="subtitle_id" class="form-control" value="{{ old('subtitle_id', $slide->subtitle_id) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light small fw-bold">Description (Bahasa Indonesia)</label>
                            <textarea name="description_id" rows="3" class="form-control">{{ old('description_id', $slide->description_id) }}</textarea>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-light small fw-bold">Primary Button Text (Bahasa Indonesia)</label>
                                <input type="text" name="button_primary_text_id" class="form-control" value="{{ old('button_primary_text_id', $slide->button_primary_text_id) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-light small fw-bold">Secondary Button Text (Bahasa Indonesia)</label>
                                <input type="text" name="button_secondary_text_id" class="form-control" value="{{ old('button_secondary_text_id', $slide->button_secondary_text_id) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Background & Settings -->
        <div class="col-lg-4">
            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3">Links & Action URLs</h5>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Primary Button URL</label>
                    <input type="text" name="button_primary_url" class="form-control" value="{{ old('button_primary_url', $slide->button_primary_url) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Secondary Button URL</label>
                    <input type="text" name="button_secondary_url" class="form-control" value="{{ old('button_secondary_url', $slide->button_secondary_url) }}">
                </div>
            </div>

            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3">Background & Visuals</h5>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Background Image URL</label>
                    <input type="text" name="bg_image" class="form-control" value="{{ old('bg_image', $slide->bg_image) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Gradient Overlay CSS</label>
                    <input type="text" name="bg_gradient" class="form-control" value="{{ old('bg_gradient', $slide->bg_gradient) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Animation Transition Effect</label>
                    <select name="animation_effect" class="form-select">
                        <option value="fade-up" {{ $slide->animation_effect === 'fade-up' ? 'selected' : '' }}>Fade Up</option>
                        <option value="zoom-in" {{ $slide->animation_effect === 'zoom-in' ? 'selected' : '' }}>Zoom In</option>
                        <option value="slide-left" {{ $slide->animation_effect === 'slide-left' ? 'selected' : '' }}>Slide Left</option>
                    </select>
                </div>
            </div>

            <div class="admin-card">
                <h5 class="text-white fw-bold mb-3">Publication & Order</h5>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Sort Order Number</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $slide->sort_order) }}">
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input bg-primary border-0" type="checkbox" name="is_active" id="isActive" value="1" {{ $slide->is_active ? 'checked' : '' }}>
                    <label class="form-check-label text-light small fw-bold" for="isActive">Published / Active</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-check-lg me-1"></i> Update Hero Slide
                </button>
            </div>
        </div>
    </div>
</form>
@endsection
