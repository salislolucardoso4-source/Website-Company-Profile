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
                        <img src="{{ $settings['site_logo'] }}" alt="Current Logo" class="img-fluid mb-2" style="max-height: 65px; object-fit: contain;">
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
                        <img src="{{ $settings['site_favicon'] }}" alt="Current Favicon" class="mb-2" style="width: 36px; height: 36px; object-fit: contain;">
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
@endsection
