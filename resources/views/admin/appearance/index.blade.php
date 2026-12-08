@extends('layouts.admin')

@section('title', 'Website Appearance & Branding')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Appearance & Branding</h3>
        <p class="text-muted small mb-0">Manage website identity, upload custom logos, browser favicons, and global site titles.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.appearance.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- 0. DYNAMIC WEBSITE THEME COLOR PICKER -->
    <div class="admin-card mb-4" style="border-left: 4px solid var(--primary);">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 border-bottom border-secondary pb-2">
            <div>
                <h5 class="text-white fw-bold mb-0">
                    <i class="bi bi-palette2 text-primary me-2"></i> Website Theme Colors
                </h5>
                <small class="text-muted">Pilih preset 1-klik atau atur warna kustom untuk mengubah warna Frontpage & Admin Panel secara langsung.</small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="applyThemePreset('#f97316','#ea580c','#9a3412','#fff7ed','#ffffff','#1c1917')">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Orange Default
            </button>
        </div>

        <!-- 1-Click Color Presets -->
        <div class="mb-4">
            <label class="form-label text-light small fw-bold d-block mb-2">Preset Tema Cepat (1-Klik)</label>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2 px-3 py-2" onclick="applyThemePreset('#f97316','#ea580c','#9a3412','#fff7ed','#ffffff','#1c1917')">
                    <span class="rounded-circle d-inline-block" style="width:14px;height:14px;background:#f97316;"></span> Orange &amp; White
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2 px-3 py-2" onclick="applyThemePreset('#0284c7','#2563eb','#0b2545','#f0f9ff','#f9f9f6','#071830')">
                    <span class="rounded-circle d-inline-block" style="width:14px;height:14px;background:#0284c7;"></span> Corporate Blue
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2 px-3 py-2" onclick="applyThemePreset('#16a34a','#15803d','#14532d','#f0fdf4','#ffffff','#052e16')">
                    <span class="rounded-circle d-inline-block" style="width:14px;height:14px;background:#16a34a;"></span> Emerald Green
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2 px-3 py-2" onclick="applyThemePreset('#4f46e5','#4338ca','#1e1b4b','#eef2ff','#ffffff','#0f172a')">
                    <span class="rounded-circle d-inline-block" style="width:14px;height:14px;background:#4f46e5;"></span> Royal Indigo
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2 px-3 py-2" onclick="applyThemePreset('#dc2626','#b91c1c','#7f1d1d','#fef2f2','#ffffff','#1c1917')">
                    <span class="rounded-circle d-inline-block" style="width:14px;height:14px;background:#dc2626;"></span> Crimson Red
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2 px-3 py-2" onclick="applyThemePreset('#0d9488','#0f766e','#134e4a','#f0fdfa','#ffffff','#042f2e')">
                    <span class="rounded-circle d-inline-block" style="width:14px;height:14px;background:#0d9488;"></span> Teal Cyber
                </button>
            </div>
        </div>

        <!-- 6 Color Pickers -->
        <div class="row g-3 mb-3">
            <div class="col-md-4 col-sm-6">
                <label class="form-label text-light small fw-bold">Primary Color (Warna Utama)</label>
                <div class="input-group">
                    <input type="color" id="picker_theme_primary" class="form-control form-control-color" value="{{ old('theme_primary', $settings['theme_primary']) }}" oninput="syncColorHex('theme_primary', this.value)" style="max-width: 54px; padding: 4px;">
                    <input type="text" name="theme_primary" id="hex_theme_primary" class="form-control font-monospace" value="{{ old('theme_primary', $settings['theme_primary']) }}" oninput="syncColorPicker('theme_primary', this.value)">
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <label class="form-label text-light small fw-bold">Secondary / Hover Color</label>
                <div class="input-group">
                    <input type="color" id="picker_theme_secondary" class="form-control form-control-color" value="{{ old('theme_secondary', $settings['theme_secondary']) }}" oninput="syncColorHex('theme_secondary', this.value)" style="max-width: 54px; padding: 4px;">
                    <input type="text" name="theme_secondary" id="hex_theme_secondary" class="form-control font-monospace" value="{{ old('theme_secondary', $settings['theme_secondary']) }}" oninput="syncColorPicker('theme_secondary', this.value)">
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <label class="form-label text-light small fw-bold">Dark Accent (Topbar &amp; Hero)</label>
                <div class="input-group">
                    <input type="color" id="picker_theme_dark" class="form-control form-control-color" value="{{ old('theme_dark', $settings['theme_dark']) }}" oninput="syncColorHex('theme_dark', this.value)" style="max-width: 54px; padding: 4px;">
                    <input type="text" name="theme_dark" id="hex_theme_dark" class="form-control font-monospace" value="{{ old('theme_dark', $settings['theme_dark']) }}" oninput="syncColorPicker('theme_dark', this.value)">
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <label class="form-label text-light small fw-bold">Soft Accent Tint</label>
                <div class="input-group">
                    <input type="color" id="picker_theme_soft" class="form-control form-control-color" value="{{ old('theme_soft', $settings['theme_soft']) }}" oninput="syncColorHex('theme_soft', this.value)" style="max-width: 54px; padding: 4px;">
                    <input type="text" name="theme_soft" id="hex_theme_soft" class="form-control font-monospace" value="{{ old('theme_soft', $settings['theme_soft']) }}" oninput="syncColorPicker('theme_soft', this.value)">
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <label class="form-label text-light small fw-bold">Page Background Color</label>
                <div class="input-group">
                    <input type="color" id="picker_theme_bg" class="form-control form-control-color" value="{{ old('theme_bg', $settings['theme_bg']) }}" oninput="syncColorHex('theme_bg', this.value)" style="max-width: 54px; padding: 4px;">
                    <input type="text" name="theme_bg" id="hex_theme_bg" class="form-control font-monospace" value="{{ old('theme_bg', $settings['theme_bg']) }}" oninput="syncColorPicker('theme_bg', this.value)">
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <label class="form-label text-light small fw-bold">Footer Background Color</label>
                <div class="input-group">
                    <input type="color" id="picker_theme_footer_bg" class="form-control form-control-color" value="{{ old('theme_footer_bg', $settings['theme_footer_bg']) }}" oninput="syncColorHex('theme_footer_bg', this.value)" style="max-width: 54px; padding: 4px;">
                    <input type="text" name="theme_footer_bg" id="hex_theme_footer_bg" class="form-control font-monospace" value="{{ old('theme_footer_bg', $settings['theme_footer_bg']) }}" oninput="syncColorPicker('theme_footer_bg', this.value)">
                </div>
            </div>
        </div>

        <!-- Live Color Preview Strip -->
        <div id="themeLivePreview" class="p-3 rounded-3 d-flex flex-wrap align-items-center justify-content-between gap-3" style="background: linear-gradient(135deg, {{ $settings['theme_dark'] }} 0%, {{ $settings['theme_secondary'] }} 50%, {{ $settings['theme_primary'] }} 100%); color: #ffffff;">
            <div>
                <div class="fw-bold small"><i class="bi bi-stars me-1"></i> Live Theme Gradient Preview</div>
                <div class="opacity-75" style="font-size: 0.76rem;">Klik "Save Appearance Changes" di bawah untuk menerapkan warna ke seluruh website.</div>
            </div>
            <span class="badge bg-white px-3 py-2 fw-bold" id="themePreviewBadge" style="color: {{ $settings['theme_secondary'] }};">
                Active Theme
            </span>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left: Logo & Favicon Management -->
        <div class="col-lg-6">
            <!-- 1. Logo Management Card -->
            <div class="admin-card mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary pb-2">
                    <h5 class="text-white fw-bold mb-0">
                        <i class="bi bi-image text-primary me-2"></i> Website Main Logo
                    </h5>
                    <span class="badge bg-primary bg-opacity-20 text-info">Navbar & Footer</span>
                </div>

                <div class="mb-3 text-center p-3 rounded-3" style="background: rgba(15, 23, 42, 0.6); border: 1px dashed var(--border-color);">
                    @if(!empty($settings['site_logo']))
                        <img src="{{ str_starts_with($settings['site_logo'], 'http') ? $settings['site_logo'] : asset(ltrim($settings['site_logo'], '/')) }}" alt="Current Logo" class="img-fluid mb-2" style="max-height: 70px; object-fit: contain;">
                        <div class="small text-success"><i class="bi bi-check-circle me-1"></i> Active custom logo loaded</div>
                        <div class="form-check d-inline-block mt-2">
                            <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="removeLogo">
                            <label class="form-check-label text-danger small" for="removeLogo">
                                Reset to default vector brand icon
                            </label>
                        </div>
                    @else
                        <div class="d-flex align-items-center justify-content-center gap-2 py-3 text-muted">
                            <div class="rounded-3 p-2 bg-primary bg-opacity-20 text-primary fs-3">
                                <i class="bi bi-cpu-fill"></i>
                            </div>
                            <span class="small">Default Glowing CPU Vector Icon active</span>
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Upload New Logo File</label>
                    <input type="file" name="logo_file" class="form-control" accept="image/png,image/jpeg,image/svg+xml,image/webp">
                    <small class="text-muted d-block mt-1">Recommended: Transparent PNG or SVG. Max 3MB.</small>
                </div>

                <div class="mb-2">
                    <label class="form-label text-light small fw-bold">Or Logo Direct URL</label>
                    <input type="text" name="site_logo_url" class="form-control" value="{{ $settings['site_logo'] }}" placeholder="https://example.com/logo.png">
                </div>
            </div>

            <!-- 2. Favicon Management Card -->
            <div class="admin-card">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary pb-2">
                    <h5 class="text-white fw-bold mb-0">
                        <i class="bi bi-browser-chrome text-warning me-2"></i> Browser Tab Favicon
                    </h5>
                    <span class="badge bg-warning bg-opacity-20 text-warning">Browser Tab</span>
                </div>

                <div class="mb-3 text-center p-3 rounded-3" style="background: rgba(15, 23, 42, 0.6); border: 1px dashed var(--border-color);">
                    @if(!empty($settings['site_favicon']))
                        <img src="{{ str_starts_with($settings['site_favicon'], 'http') ? $settings['site_favicon'] : asset(ltrim($settings['site_favicon'], '/')) }}" alt="Current Favicon" class="mb-2" style="width: 40px; height: 40px; object-fit: contain;">
                        <div class="small text-success"><i class="bi bi-check-circle me-1"></i> Active custom favicon loaded</div>
                        <div class="form-check d-inline-block mt-2">
                            <input class="form-check-input" type="checkbox" name="remove_favicon" value="1" id="removeFavicon">
                            <label class="form-check-label text-danger small" for="removeFavicon">
                                Reset to standard favicon
                            </label>
                        </div>
                    @else
                        <div class="d-flex align-items-center justify-content-center gap-2 py-3 text-muted">
                            <i class="bi bi-square fs-3 text-secondary"></i>
                            <span class="small">Default browser icon active</span>
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Upload Favicon (.ico, .png, .svg)</label>
                    <input type="file" name="favicon_file" class="form-control" accept=".ico,image/png,image/svg+xml">
                    <small class="text-muted d-block mt-1">Recommended size: 32x32px or 64x64px square.</small>
                </div>

                <div class="mb-2">
                    <label class="form-label text-light small fw-bold">Or Favicon Direct URL</label>
                    <input type="text" name="site_favicon_url" class="form-control" value="{{ $settings['site_favicon'] }}" placeholder="https://example.com/favicon.ico">
                </div>
            </div>
        </div>

        <!-- Right: Website Title & Administration Identity -->
        <div class="col-lg-6">
            <!-- 3. Title & Tagline -->
            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">
                    <i class="bi bi-type-h1 text-info me-2"></i> Website Title & Tagline
                </h5>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Website Title (Browser & Brand) *</label>
                    <input type="text" name="site_title" class="form-control" value="{{ old('site_title', $settings['site_title']) }}" required placeholder="e.g. Lolucloud Technologies">
                    <small class="text-muted">Displays in the browser tab title and the frontpage navbar header.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Corporate Tagline / Subtitle</label>
                    <textarea name="site_tagline" rows="2" class="form-control" placeholder="e.g. Enterprise Software, Cybersecurity & Cloud Infrastructure">{{ old('site_tagline', $settings['site_tagline']) }}</textarea>
                </div>

                <div class="mb-2">
                    <label class="form-label text-light small fw-bold">Footer Copyright Text</label>
                    <input type="text" name="footer_copyright" class="form-control" value="{{ old('footer_copyright', $settings['footer_copyright']) }}" placeholder="© 2026 Lolucloud Technologies. All rights reserved.">
                </div>
            </div>

            <!-- 4. Admin Portal Identity -->
            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">
                    <i class="bi bi-shield-lock text-success me-2"></i> Admin Sidebar Branding
                </h5>

                <div class="row g-3 mb-2">
                    <div class="col-md-7">
                        <label class="form-label text-light small fw-bold">Sidebar Brand Title</label>
                        <input type="text" name="admin_brand_name" class="form-control" value="{{ old('admin_brand_name', $settings['admin_brand_name']) }}" placeholder="e.g. LOLUCLOUD">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label text-light small fw-bold">Sidebar Subtitle</label>
                        <input type="text" name="admin_brand_subtitle" class="form-control" value="{{ old('admin_brand_subtitle', $settings['admin_brand_subtitle']) }}" placeholder="e.g. ADMIN CONSOLE">
                    </div>
                </div>
            </div>

            <!-- 5. Social Media Channels -->
            <div class="admin-card mb-4">
                <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">
                    <i class="bi bi-share text-info me-2"></i> Social Media Links (Top Bar & Footer)
                </h5>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold"><i class="bi bi-facebook text-primary me-1"></i> Facebook URL</label>
                    <input type="url" name="social_facebook" class="form-control" value="{{ old('social_facebook', $settings['social_facebook']) }}" placeholder="https://facebook.com/lolucloud">
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold"><i class="bi bi-instagram text-danger me-1"></i> Instagram URL</label>
                    <input type="url" name="social_instagram" class="form-control" value="{{ old('social_instagram', $settings['social_instagram']) }}" placeholder="https://instagram.com/lolucloud">
                </div>

                <div class="mb-2">
                    <label class="form-label text-light small fw-bold"><i class="bi bi-youtube text-danger me-1"></i> YouTube URL</label>
                    <input type="url" name="social_youtube" class="form-control" value="{{ old('social_youtube', $settings['social_youtube']) }}" placeholder="https://youtube.com/@lolucloud">
                </div>
            </div>

            <!-- Submit Button -->
            <div class="admin-card text-end">
                <button type="submit" class="btn btn-primary px-4 py-2">
                    <i class="bi bi-check2-circle me-1"></i> Save Appearance Changes
                </button>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    function syncColorHex(key, val) {
        document.getElementById('hex_' + key).value = val;
        updateThemePreview();
    }
    function syncColorPicker(key, val) {
        if (/^#[0-9a-fA-F]{6}$/.test(val)) {
            document.getElementById('picker_' + key).value = val;
            updateThemePreview();
        }
    }
    function applyThemePreset(primary, secondary, dark, soft, bg, footerBg) {
        const map = {
            theme_primary: primary,
            theme_secondary: secondary,
            theme_dark: dark,
            theme_soft: soft,
            theme_bg: bg,
            theme_footer_bg: footerBg
        };
        Object.entries(map).forEach(([k, v]) => {
            document.getElementById('picker_' + k).value = v;
            document.getElementById('hex_' + k).value = v;
        });
        updateThemePreview();
    }
    function updateThemePreview() {
        const p = document.getElementById('hex_theme_primary').value;
        const s = document.getElementById('hex_theme_secondary').value;
        const d = document.getElementById('hex_theme_dark').value;
        const box = document.getElementById('themeLivePreview');
        const badge = document.getElementById('themePreviewBadge');
        if (box) box.style.background = `linear-gradient(135deg, ${d} 0%, ${s} 50%, ${p} 100%)`;
        if (badge) badge.style.color = s;
    }
</script>
@endpush
@endsection
