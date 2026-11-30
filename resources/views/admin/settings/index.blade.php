@extends('layouts.admin')

@section('title', 'System Settings')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Global System Settings</h3>
        <p class="text-muted small mb-0">Configure company profiles, multi-department WhatsApp numbers, live chat behavior, and Google Translate API.</p>
    </div>
</div>

<div class="row g-4">
    <!-- 1. General & Brand Profiles -->
    <div class="col-lg-6">
        <div class="admin-card">
            <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">
                <i class="bi bi-buildings text-primary me-2"></i> Company & Brand Ecosystem
            </h5>
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <input type="hidden" name="group" value="general">

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Company Name</label>
                    <input type="text" name="settings[site_name]" class="form-control" value="{{ $settings['general']['site_name'] ?? 'Lolucloud Technologies' }}">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Corporate Tagline</label>
                    <input type="text" name="settings[site_tagline]" class="form-control" value="{{ $settings['general']['site_tagline'] ?? '' }}">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label text-light small fw-bold">Contact Email</label>
                        <input type="email" name="settings[site_email]" class="form-control" value="{{ $settings['general']['site_email'] ?? 'contact@lolucloud.com' }}">
                    </div>
                    <div class="col-6">
                        <label class="form-label text-light small fw-bold">Contact Phone</label>
                        <input type="text" name="settings[site_phone]" class="form-control" value="{{ $settings['general']['site_phone'] ?? '+670 7700 8899' }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Office Address</label>
                    <input type="text" name="settings[site_address]" class="form-control" value="{{ $settings['general']['site_address'] ?? 'Dili, Timor-Leste / Jakarta, Indonesia' }}">
                </div>

                <h6 class="text-info fw-bold mt-4 mb-2 small text-uppercase">Brand Division Names</h6>
                <div class="row g-2 mb-4">
                    <div class="col-4">
                        <label class="form-label text-light small">Cloud</label>
                        <input type="text" name="settings[brand_cloud]" class="form-control form-control-sm" value="{{ $settings['general']['brand_cloud'] ?? 'Lolucloud' }}">
                    </div>
                    <div class="col-4">
                        <label class="form-label text-light small">Security</label>
                        <input type="text" name="settings[brand_security]" class="form-control form-control-sm" value="{{ $settings['general']['brand_security'] ?? 'CS Networking Specialist' }}">
                    </div>
                    <div class="col-4">
                        <label class="form-label text-light small">Software</label>
                        <input type="text" name="settings[brand_software]" class="form-control form-control-sm" value="{{ $settings['general']['brand_software'] ?? 'Salis IT Consulting' }}">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-check-lg me-1"></i> Save Company Settings
                </button>
            </form>
        </div>
    </div>

    <!-- 2. WhatsApp Multi-Department Configuration -->
    <div class="col-lg-6">
        <div class="admin-card">
            <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">
                <i class="bi bi-whatsapp text-success me-2"></i> WhatsApp Support Routing Numbers
            </h5>
            <p class="text-muted small mb-3">Format: International format without plus sign (e.g. <code>67077008899</code> for Timor-Leste or <code>628123456789</code> for Indonesia).</p>

            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <input type="hidden" name="group" value="whatsapp">

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">General Inquiries WhatsApp</label>
                    <input type="text" name="settings[whatsapp_number_general]" class="form-control" value="{{ $settings['whatsapp']['whatsapp_number_general'] ?? '67077008899' }}">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Cloud & Managed Hosting Desk (Lolucloud)</label>
                    <input type="text" name="settings[whatsapp_number_cloud]" class="form-control" value="{{ $settings['whatsapp']['whatsapp_number_cloud'] ?? '67077112233' }}">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Cybersecurity & SOC Desk (CS Networking)</label>
                    <input type="text" name="settings[whatsapp_number_security]" class="form-control" value="{{ $settings['whatsapp']['whatsapp_number_security'] ?? '67077445566' }}">
                </div>
                <div class="mb-4">
                    <label class="form-label text-light small fw-bold">Enterprise Software & Consulting Desk (Salis IT)</label>
                    <input type="text" name="settings[whatsapp_number_software]" class="form-control" value="{{ $settings['whatsapp']['whatsapp_number_software'] ?? '67077889900' }}">
                </div>

                <button type="submit" class="btn btn-success btn-sm">
                    <i class="bi bi-check-lg me-1"></i> Save WhatsApp Numbers
                </button>
            </form>
        </div>
    </div>

    <!-- 3. Google Translation API & Multi-Language Settings -->
    <div class="col-lg-6">
        <div class="admin-card">
            <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">
                <i class="bi bi-translate text-info me-2"></i> Google Cloud Translation API & Locales
            </h5>
            <p class="text-muted small mb-3">Google Cloud Translation API translates dynamic articles and slides into Tetum, Portuguese, and Indonesian automatically with database caching.</p>

            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <input type="hidden" name="group" value="translation">

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Google Cloud Translation API Key</label>
                    <input type="password" name="settings[google_translate_api_key]" class="form-control" value="{{ $settings['translation']['google_translate_api_key'] ?? env('GOOGLE_TRANSLATE_API_KEY', '') }}" placeholder="AIzaSy...">
                    <small class="text-muted">Stored securely in MySQL & .env. Cached permanently in database to eliminate redundant API billing.</small>
                </div>
                <div class="mb-4">
                    <label class="form-label text-light small fw-bold">Default System Language</label>
                    <select name="settings[default_locale]" class="form-select">
                        <option value="en" selected>English (en) - Default</option>
                        <option value="tet">Tetun (tet)</option>
                        <option value="pt">Português (pt)</option>
                        <option value="id">Bahasa Indonesia (id)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-info btn-sm">
                    <i class="bi bi-check-lg me-1"></i> Save Translation Settings
                </button>
            </form>
        </div>
    </div>

    <!-- 4. SEO & Social Meta Defaults -->
    <div class="col-lg-6">
        <div class="admin-card">
            <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">
                <i class="bi bi-search text-warning me-2"></i> Search Engine Optimization (SEO)
            </h5>
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <input type="hidden" name="group" value="seo">

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Meta Title Default</label>
                    <input type="text" name="settings[seo_title]" class="form-control" value="{{ $settings['seo']['seo_title'] ?? '' }}">
                </div>
                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Meta Description</label>
                    <textarea name="settings[seo_description]" rows="2" class="form-control">{{ $settings['seo']['seo_description'] ?? '' }}</textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label text-light small fw-bold">Meta Keywords</label>
                    <input type="text" name="settings[seo_keywords]" class="form-control" value="{{ $settings['seo']['seo_keywords'] ?? '' }}">
                </div>

                <button type="submit" class="btn btn-warning btn-sm">
                    <i class="bi bi-check-lg me-1"></i> Save SEO Defaults
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
