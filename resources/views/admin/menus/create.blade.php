@extends('layouts.admin')

@section('title', 'Add New Navigation Menu')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">
            <i class="bi bi-plus-circle text-primary me-2"></i> Add Navigation Menu
        </h3>
        <p class="text-muted small mb-0">Create a new top-level main menu or nested submenu with multilingual labels.</p>
    </div>
    <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Menus
    </a>
</div>

<form action="{{ route('admin.menus.store') }}" method="POST">
    @csrf
    <input type="hidden" name="location" value="{{ $location ?? 'header' }}">

    <div class="row g-4">
        <!-- Left Column: Menu Hierarchy & Link Settings -->
        <div class="col-lg-6">
            <!-- 1. Menu Hierarchy (Main Menu vs Submenu) -->
            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">
                    <i class="bi bi-diagram-3 text-info me-2"></i> Menu Type & Hierarchy
                </h5>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Select Menu Position *</label>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="d-flex align-items-start gap-2 p-3 rounded-3 border border-secondary cursor-pointer bg-dark menu-type-label" style="cursor: pointer;">
                                <input class="form-check-input mt-1" type="radio" name="menu_type" id="typeMainMenu" value="main" {{ empty($preselectedParentId) ? 'checked' : '' }} onchange="toggleParentSelect()">
                                <div>
                                    <div class="fw-bold text-white"><i class="bi bi-layout-text-window text-primary me-1"></i> Main Menu</div>
                                    <small class="text-muted d-block" style="font-size: 0.78rem;">Level 1 top bar item displayed directly on navbar</small>
                                </div>
                            </label>
                        </div>
                        <div class="col-sm-6">
                            <label class="d-flex align-items-start gap-2 p-3 rounded-3 border border-secondary cursor-pointer bg-dark menu-type-label" style="cursor: pointer;">
                                <input class="form-check-input mt-1" type="radio" name="menu_type" id="typeSubMenu" value="sub" {{ !empty($preselectedParentId) ? 'checked' : '' }} onchange="toggleParentSelect()">
                                <div>
                                    <div class="fw-bold text-white"><i class="bi bi-arrow-return-right text-warning me-1"></i> Sub Menu</div>
                                    <small class="text-muted d-block" style="font-size: 0.78rem;">Nested item inside a dropdown under a Main Menu</small>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Parent Menu Selector (Visible when Sub Menu selected) -->
                <div class="mb-3" id="parentMenuContainer" style="{{ !empty($preselectedParentId) ? '' : 'display: none;' }}">
                    <label class="form-label text-light small fw-bold">Parent Main Menu *</label>
                    <select name="parent_id" id="parentIdSelect" class="form-select @error('parent_id') is-invalid @enderror">
                        <option value="">-- Choose Parent Menu --</option>
                        @foreach($parentMenus as $parent)
                            <option value="{{ $parent->id }}" {{ (old('parent_id', $preselectedParentId) == $parent->id) ? 'selected' : '' }}>
                                {{ $parent->title_en }} ({{ $parent->url }})
                            </option>
                        @endforeach
                    </select>
                    @error('parent_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">This submenu will appear in the dropdown menu of the chosen parent item.</small>
                </div>

                <!-- URL / Destination -->
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Link URL / Path *</label>
                    <input type="text" name="url" id="menuUrlInput" class="form-control @error('url') is-invalid @enderror" value="{{ old('url') }}" required placeholder="e.g. /services or https://example.com">
                    @error('url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    
                    <!-- Quick URL Preset Chips -->
                    <div class="mt-2">
                        <small class="text-muted d-block mb-1">Quick presets:</small>
                        <div class="d-flex flex-wrap gap-1">
                            <button type="button" class="btn btn-sm btn-dark border border-secondary text-info py-0 px-2" style="font-size: 0.75rem;" onclick="setUrl('/')">Home (/)</button>
                            <button type="button" class="btn btn-sm btn-dark border border-secondary text-info py-0 px-2" style="font-size: 0.75rem;" onclick="setUrl('/about')">About (/about)</button>
                            <button type="button" class="btn btn-sm btn-dark border border-secondary text-info py-0 px-2" style="font-size: 0.75rem;" onclick="setUrl('/services')">Services (/services)</button>
                            <button type="button" class="btn btn-sm btn-dark border border-secondary text-info py-0 px-2" style="font-size: 0.75rem;" onclick="setUrl('/portfolio')">Portfolio (/portfolio)</button>
                            <button type="button" class="btn btn-sm btn-dark border border-secondary text-info py-0 px-2" style="font-size: 0.75rem;" onclick="setUrl('/team')">Team (/team)</button>
                            <button type="button" class="btn btn-sm btn-dark border border-secondary text-info py-0 px-2" style="font-size: 0.75rem;" onclick="setUrl('/#clients')">Clients (/#clients)</button>
                            <button type="button" class="btn btn-sm btn-dark border border-secondary text-info py-0 px-2" style="font-size: 0.75rem;" onclick="setUrl('/#testimonials')">Testimonials (/#testimonials)</button>
                            <button type="button" class="btn btn-sm btn-dark border border-secondary text-info py-0 px-2" style="font-size: 0.75rem;" onclick="setUrl('/contact')">Contact (/contact)</button>
                            <button type="button" class="btn btn-sm btn-dark border border-secondary text-info py-0 px-2" style="font-size: 0.75rem;" onclick="setUrl('#')">Placeholder (#)</button>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-2">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Open Target</label>
                        <select name="target" class="form-select">
                            <option value="_self" {{ old('target', '_self') === '_self' ? 'selected' : '' }}>Same Window (_self)</option>
                            <option value="_blank" {{ old('target') === '_blank' ? 'selected' : '' }}>New Tab (_blank)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $maxOrder + 1) }}" min="0">
                        <small class="text-muted">Ascending order (1, 2, 3...)</small>
                    </div>
                </div>
            </div>

            <!-- 2. Icon & Display Settings -->
            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">
                    <i class="bi bi-star text-warning me-2"></i> Icon & Visibility
                </h5>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Bootstrap Icon Class (Optional)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary text-info" id="iconPreview">
                            <i class="{{ old('icon', 'bi bi-link-45deg') }}"></i>
                        </span>
                        <input type="text" name="icon" id="iconInput" class="form-control" value="{{ old('icon') }}" placeholder="e.g. bi bi-cpu or bi bi-cloud-check" oninput="updateIconPreview(this.value)">
                    </div>
                    <!-- Common Icon Chips -->
                    <div class="mt-2 d-flex flex-wrap gap-1">
                        <span class="badge bg-dark border border-secondary text-light cursor-pointer" style="cursor: pointer;" onclick="setIcon('bi bi-house-door')"><i class="bi bi-house-door me-1"></i>House</span>
                        <span class="badge bg-dark border border-secondary text-light cursor-pointer" style="cursor: pointer;" onclick="setIcon('bi bi-info-circle')"><i class="bi bi-info-circle me-1"></i>Info</span>
                        <span class="badge bg-dark border border-secondary text-light cursor-pointer" style="cursor: pointer;" onclick="setIcon('bi bi-cpu')"><i class="bi bi-cpu me-1"></i>CPU</span>
                        <span class="badge bg-dark border border-secondary text-light cursor-pointer" style="cursor: pointer;" onclick="setIcon('bi bi-cloud-check')"><i class="bi bi-cloud-check me-1"></i>Cloud</span>
                        <span class="badge bg-dark border border-secondary text-light cursor-pointer" style="cursor: pointer;" onclick="setIcon('bi bi-shield-check')"><i class="bi bi-shield-check me-1"></i>Security</span>
                        <span class="badge bg-dark border border-secondary text-light cursor-pointer" style="cursor: pointer;" onclick="setIcon('bi bi-code-slash')"><i class="bi bi-code-slash me-1"></i>Code</span>
                        <span class="badge bg-dark border border-secondary text-light cursor-pointer" style="cursor: pointer;" onclick="setIcon('bi bi-people')"><i class="bi bi-people me-1"></i>People</span>
                        <span class="badge bg-dark border border-secondary text-light cursor-pointer" style="cursor: pointer;" onclick="setIcon('bi bi-envelope')"><i class="bi bi-envelope me-1"></i>Envelope</span>
                    </div>
                </div>

                <div class="form-check form-switch mt-3">
                    <input class="form-check-input" type="checkbox" name="is_active" id="isActiveSwitch" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <label class="form-check-label text-light fw-semibold" for="isActiveSwitch">
                        Active & Visible on Website
                    </label>
                </div>
            </div>
        </div>

        <!-- Right Column: Multilingual Labels -->
        <div class="col-lg-6">
            <div class="admin-card mb-4">
                <div class="d-flex align-items-center justify-content-between border-bottom border-secondary pb-2 mb-3">
                    <h5 class="text-white fw-bold mb-0">
                        <i class="bi bi-translate text-success me-2"></i> Multilingual Menu Titles
                    </h5>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="auto_translate" id="autoTranslate" value="1" checked>
                        <label class="form-check-label text-muted small" for="autoTranslate">Auto-translate</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">
                        <span class="badge bg-primary me-1">EN</span> English Title *
                    </label>
                    <input type="text" name="title_en" class="form-control @error('title_en') is-invalid @enderror" value="{{ old('title_en') }}" required placeholder="e.g. Services or Cloud Infrastructure">
                    @error('title_en')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">
                        <span class="badge bg-info text-dark me-1">TET</span> Tetun Title
                    </label>
                    <input type="text" name="title_tet" class="form-control" value="{{ old('title_tet') }}" placeholder="e.g. Servisu Sira (Leave blank to auto-translate)">
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">
                        <span class="badge bg-success me-1">PT</span> Português Title
                    </label>
                    <input type="text" name="title_pt" class="form-control" value="{{ old('title_pt') }}" placeholder="e.g. Serviços (Leave blank to auto-translate)">
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">
                        <span class="badge bg-warning text-dark me-1">ID</span> Bahasa Indonesia Title
                    </label>
                    <input type="text" name="title_id" class="form-control" value="{{ old('title_id') }}" placeholder="e.g. Layanan (Leave blank to auto-translate)">
                </div>

                <div class="p-3 rounded-3 bg-dark border border-secondary text-muted small">
                    <i class="bi bi-lightbulb text-warning me-1"></i> When Auto-translate is enabled, empty Tetun, Portuguese, and Indonesian fields will be translated automatically from the English title using Google Translation API.
                </div>
            </div>

            <!-- Submit Button Card -->
            <div class="admin-card text-end">
                <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary me-2">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check2-circle me-1"></i> Save Menu Item
                </button>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    function toggleParentSelect() {
        const isSubMenu = document.getElementById('typeSubMenu').checked;
        const container = document.getElementById('parentMenuContainer');
        const select = document.getElementById('parentIdSelect');

        if (isSubMenu) {
            container.style.display = 'block';
            select.setAttribute('required', 'required');
        } else {
            container.style.display = 'none';
            select.removeAttribute('required');
            select.value = '';
        }
    }

    function setUrl(path) {
        document.getElementById('menuUrlInput').value = path;
    }

    function setIcon(iconClass) {
        document.getElementById('iconInput').value = iconClass;
        updateIconPreview(iconClass);
    }

    function updateIconPreview(cls) {
        const preview = document.getElementById('iconPreview');
        if (cls && cls.trim() !== '') {
            preview.innerHTML = `<i class="${cls}"></i>`;
        } else {
            preview.innerHTML = `<i class="bi bi-link-45deg"></i>`;
        }
    }
</script>
@endpush
@endsection
