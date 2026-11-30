@extends('layouts.admin')

@section('title', 'Manajemen Footer')

@push('styles')
<style>
    .footer-preview-card {
        background: #071830;
        border: 1px solid rgba(56, 189, 248, 0.25);
        border-radius: 16px;
        padding: 24px;
        color: #f9f9f6;
    }
    .footer-preview-card h6 {
        color: #ffffff;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 1px;
    }
    .footer-preview-card a {
        color: #94b8e8;
        text-decoration: none;
        font-size: 0.82rem;
    }
    .nav-tabs-custom {
        border-bottom: 1px solid rgba(56, 189, 248, 0.2);
    }
    .nav-tabs-custom .nav-link {
        color: #94b8e8;
        border: none;
        border-bottom: 2px solid transparent;
        padding: 12px 20px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s ease;
    }
    .nav-tabs-custom .nav-link:hover {
        color: #38bdf8;
        border-bottom-color: rgba(56, 189, 248, 0.5);
    }
    .nav-tabs-custom .nav-link.active {
        color: #ffffff;
        background: transparent;
        border-bottom-color: #0284c7;
    }
</style>
@endpush

@section('content')
<!-- HEADER -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">
            <i class="bi bi-layout-sidebar-inset-reverse text-primary me-2"></i> Manajemen Footer
        </h3>
        <p class="text-muted small mb-0">
            Kelola konten 4 kolom footer, navigasi tautan, informasi kantor pusat, media sosial, dan hak cipta.
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('home') }}#footer" target="_blank" class="btn btn-sm btn-outline-info text-white">
            <i class="bi bi-box-arrow-up-right me-1"></i> Preview di Website
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show bg-success bg-opacity-20 border border-success text-white mb-4" role="alert">
        <i class="bi bi-check-circle-fill text-success me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(isset($errors) && $errors->any())
    <div class="alert alert-danger alert-dismissible fade show bg-danger bg-opacity-20 border border-danger text-white mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Mohon periksa kembali input formulir:
        <ul class="mb-0 mt-2 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- INTERACTIVE LIVE PREVIEW MINI BOX -->
<div class="admin-card mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="text-white fw-bold mb-0">
            <i class="bi bi-eye-fill text-info me-2"></i> Live Visual Preview (4 Kolom Footer)
        </h6>
        <span class="badge bg-primary bg-opacity-20 text-info">Real-Time Layout</span>
    </div>

    <div class="footer-preview-card">
        <div class="row g-4">
            <!-- Col 1 Preview -->
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="rounded-2 p-1 bg-primary text-white" style="font-size: 0.9rem;"><i class="bi bi-cpu-fill"></i></div>
                    <span class="fw-bold text-white">{{ $settings['footer_col1_title'] }}</span>
                </div>
                <p class="text-muted small mb-3" style="font-size: 0.78rem; line-height: 1.5;">
                    {{ \Illuminate\Support\Str::limit($settings['footer_col1_desc'], 110) }}
                </p>
                <div class="d-flex flex-wrap gap-1">
                    @if($settings['footer_col1_badge1'])
                        <span class="badge bg-dark border border-secondary text-light" style="font-size: 0.68rem;">{{ $settings['footer_col1_badge1'] }}</span>
                    @endif
                    @if($settings['footer_col1_badge2'])
                        <span class="badge bg-dark border border-secondary text-light" style="font-size: 0.68rem;">{{ $settings['footer_col1_badge2'] }}</span>
                    @endif
                </div>
            </div>

            <!-- Col 2 Preview -->
            <div class="col-md-3">
                <h6 class="text-uppercase mb-2">{{ $settings['footer_col2_title'] }}</h6>
                <ul class="list-unstyled d-flex flex-column gap-1 mb-0" style="font-size: 0.78rem;">
                    @foreach($col2Links->take(4) as $l)
                        <li><i class="bi bi-chevron-right text-primary me-1"></i> <span class="text-muted">{{ $l->title_en }}</span></li>
                    @endforeach
                    @if($col2Links->count() > 4)
                        <li class="text-muted fst-italic">+ {{ $col2Links->count() - 4 }} tautan lainnya...</li>
                    @endif
                </ul>
            </div>

            <!-- Col 3 Preview -->
            <div class="col-md-2">
                <h6 class="text-uppercase mb-2">{{ $settings['footer_col3_title'] }}</h6>
                <ul class="list-unstyled d-flex flex-column gap-1 mb-0" style="font-size: 0.78rem;">
                    @foreach($col3Links->take(4) as $l)
                        <li><i class="bi bi-chevron-right text-primary me-1"></i> <span class="text-muted">{{ $l->title_en }}</span></li>
                    @endforeach
                    @if($col3Links->count() > 4)
                        <li class="text-muted fst-italic">+ {{ $col3Links->count() - 4 }} tautan lainnya...</li>
                    @endif
                </ul>
            </div>

            <!-- Col 4 Preview -->
            <div class="col-md-3">
                <h6 class="text-uppercase mb-2">{{ $settings['footer_col4_title'] }}</h6>
                <div class="d-flex flex-column gap-1 text-muted" style="font-size: 0.78rem;">
                    <div><i class="bi bi-geo-alt-fill text-primary me-1"></i> {{ \Illuminate\Support\Str::limit($settings['company_address'], 35) }}</div>
                    <div><i class="bi bi-envelope-fill text-primary me-1"></i> {{ $settings['company_email'] }}</div>
                    <div><i class="bi bi-telephone-fill text-primary me-1"></i> {{ $settings['company_phone'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TABS NAVIGATION -->
<ul class="nav nav-tabs nav-tabs-custom mb-4" id="footerTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tab-brand-btn" data-bs-toggle="tab" data-bs-target="#tab-brand" type="button" role="tab">
            <i class="bi bi-building me-1"></i> Kolom 1: Profil Brand
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-col2-btn" data-bs-toggle="tab" data-bs-target="#tab-col2" type="button" role="tab">
            <i class="bi bi-cpu me-1"></i> Kolom 2: Core Capabilities ({{ $col2Links->count() }})
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-col3-btn" data-bs-toggle="tab" data-bs-target="#tab-col3" type="button" role="tab">
            <i class="bi bi-compass me-1"></i> Kolom 3: Company Links ({{ $col3Links->count() }})
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-contact-btn" data-bs-toggle="tab" data-bs-target="#tab-contact" type="button" role="tab">
            <i class="bi bi-geo-alt me-1"></i> Kolom 4: Alamat & Kontak
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-bottom-btn" data-bs-toggle="tab" data-bs-target="#tab-bottom" type="button" role="tab">
            <i class="bi bi-shield-check me-1"></i> Bar Hak Cipta & SLA
        </button>
    </li>
</ul>

<!-- FORM SETTINGS WRAPPER -->
<div class="tab-content" id="footerTabContent">

    <!-- ============================================== -->
    <!-- TAB 1: BRAND PROFILE & OVERVIEW (KOLOM 1)      -->
    <!-- ============================================== -->
    <div class="tab-pane fade show active" id="tab-brand" role="tabpanel">
        <div class="admin-card">
            <h5 class="text-white fw-bold mb-3">Kolom 1: Profil Perusahaan & Brand Sub-Divisi</h5>
            <p class="text-muted small mb-4">Atur nama brand utama, deskripsi pengantar, dan lencana sub-divisi yang tampil di kolom kiri paling awal.</p>

            <form action="{{ route('admin.footer.settings.update') }}" method="POST">
                @csrf
                <!-- Hidden fields for other columns to prevent overwrite -->
                <input type="hidden" name="footer_col2_title" value="{{ $settings['footer_col2_title'] }}">
                <input type="hidden" name="footer_col3_title" value="{{ $settings['footer_col3_title'] }}">
                <input type="hidden" name="footer_col4_title" value="{{ $settings['footer_col4_title'] }}">
                <input type="hidden" name="company_address" value="{{ $settings['company_address'] }}">
                <input type="hidden" name="company_email" value="{{ $settings['company_email'] }}">
                <input type="hidden" name="company_phone" value="{{ $settings['company_phone'] }}">
                <input type="hidden" name="company_phone2" value="{{ $settings['company_phone2'] }}">
                <input type="hidden" name="company_website" value="{{ $settings['company_website'] }}">
                <input type="hidden" name="company_website_url" value="{{ $settings['company_website_url'] }}">
                <input type="hidden" name="social_facebook" value="{{ $settings['social_facebook'] }}">
                <input type="hidden" name="social_instagram" value="{{ $settings['social_instagram'] }}">
                <input type="hidden" name="social_youtube" value="{{ $settings['social_youtube'] }}">
                <input type="hidden" name="social_linkedin" value="{{ $settings['social_linkedin'] }}">
                <input type="hidden" name="footer_copyright" value="{{ $settings['footer_copyright'] }}">
                <input type="hidden" name="footer_sla_text" value="{{ $settings['footer_sla_text'] }}">

                <div class="row g-4">
                    <div class="col-md-12">
                        <label class="form-label text-white small fw-bold">Nama Brand / Judul Kolom 1</label>
                        <input type="text" name="footer_col1_title" class="form-control" value="{{ old('footer_col1_title', $settings['footer_col1_title']) }}" required placeholder="Contoh: LOLUCLOUD TECH">
                        <small class="text-muted">Nama brand utama yang tampil di samping logo.</small>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label text-white small fw-bold">Deskripsi Ringkasan Perusahaan</label>
                        <textarea name="footer_col1_desc" rows="4" class="form-control" required placeholder="Tuliskan ringkasan peran dan kapabilitas perusahaan...">{{ old('footer_col1_desc', $settings['footer_col1_desc']) }}</textarea>
                        <small class="text-muted">Paragraf perkenalan singkat di bawah nama brand.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white small fw-bold">Badge Sub-Divisi 1</label>
                        <input type="text" name="footer_col1_badge1" class="form-control" value="{{ old('footer_col1_badge1', $settings['footer_col1_badge1']) }}" placeholder="Contoh: CS Networking Specialist">
                        <input type="text" name="footer_col1_badge1_url" class="form-control mt-2" value="{{ old('footer_col1_badge1_url', $settings['footer_col1_badge1_url']) }}" placeholder="URL Tautan Badge 1 (Opsional, misal /services)">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white small fw-bold">Badge Sub-Divisi 2</label>
                        <input type="text" name="footer_col1_badge2" class="form-control" value="{{ old('footer_col1_badge2', $settings['footer_col1_badge2']) }}" placeholder="Contoh: Salis IT Consulting">
                        <input type="text" name="footer_col1_badge2_url" class="form-control mt-2" value="{{ old('footer_col1_badge2_url', $settings['footer_col1_badge2_url']) }}" placeholder="URL Tautan Badge 2 (Opsional, misal /about)">
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top border-secondary text-end">
                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                        <i class="bi bi-save me-1"></i> Simpan Kolom 1
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- TAB 2: CORE CAPABILITIES (KOLOM 2)            -->
    <!-- ============================================== -->
    <div class="tab-pane fade" id="tab-col2" role="tabpanel">
        <!-- Heading Setting -->
        <div class="admin-card mb-4">
            <form action="{{ route('admin.footer.settings.update') }}" method="POST" class="row g-3 align-items-end">
                @csrf
                <input type="hidden" name="footer_col1_title" value="{{ $settings['footer_col1_title'] }}">
                <input type="hidden" name="footer_col1_desc" value="{{ $settings['footer_col1_desc'] }}">
                <input type="hidden" name="footer_col1_badge1" value="{{ $settings['footer_col1_badge1'] }}">
                <input type="hidden" name="footer_col1_badge1_url" value="{{ $settings['footer_col1_badge1_url'] }}">
                <input type="hidden" name="footer_col1_badge2" value="{{ $settings['footer_col1_badge2'] }}">
                <input type="hidden" name="footer_col1_badge2_url" value="{{ $settings['footer_col1_badge2_url'] }}">
                <input type="hidden" name="footer_col3_title" value="{{ $settings['footer_col3_title'] }}">
                <input type="hidden" name="footer_col4_title" value="{{ $settings['footer_col4_title'] }}">
                <input type="hidden" name="company_address" value="{{ $settings['company_address'] }}">
                <input type="hidden" name="company_email" value="{{ $settings['company_email'] }}">
                <input type="hidden" name="company_phone" value="{{ $settings['company_phone'] }}">
                <input type="hidden" name="company_phone2" value="{{ $settings['company_phone2'] }}">
                <input type="hidden" name="company_website" value="{{ $settings['company_website'] }}">
                <input type="hidden" name="company_website_url" value="{{ $settings['company_website_url'] }}">
                <input type="hidden" name="social_facebook" value="{{ $settings['social_facebook'] }}">
                <input type="hidden" name="social_instagram" value="{{ $settings['social_instagram'] }}">
                <input type="hidden" name="social_youtube" value="{{ $settings['social_youtube'] }}">
                <input type="hidden" name="social_linkedin" value="{{ $settings['social_linkedin'] }}">
                <input type="hidden" name="footer_copyright" value="{{ $settings['footer_copyright'] }}">
                <input type="hidden" name="footer_sla_text" value="{{ $settings['footer_sla_text'] }}">

                <div class="col-md-8">
                    <label class="form-label text-white small fw-bold">Judul Header Kolom 2</label>
                    <input type="text" name="footer_col2_title" class="form-control" value="{{ old('footer_col2_title', $settings['footer_col2_title']) }}" required placeholder="CORE CAPABILITIES">
                </div>
                <div class="col-md-4 text-end">
                    <button type="submit" class="btn btn-primary fw-bold w-100">
                        <i class="bi bi-check-lg me-1"></i> Simpan Judul
                    </button>
                </div>
            </form>
        </div>

        <!-- Links Table & Add Form -->
        <div class="admin-card">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <div>
                    <h5 class="text-white fw-bold mb-1">Daftar Tautan Kolom 2 (Core Capabilities)</h5>
                    <p class="text-muted small mb-0">Kelola item tautan layanan yang ditampilkan di kolom ini.</p>
                </div>
                <div class="d-flex gap-2">
                    <form action="{{ route('admin.footer.sync-services') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengisi otomatis kolom ini dari katalog Layanan aktif?');">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-info text-white">
                            <i class="bi bi-arrow-repeat me-1"></i> Isi Otomatis dari Layanan
                        </button>
                    </form>
                    <button type="button" class="btn btn-sm btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddLinkCol2">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Tautan
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-dark-custom mb-0">
                    <thead>
                        <tr>
                            <th width="70">Urutan</th>
                            <th>Judul Tautan</th>
                            <th>URL Tujuan</th>
                            <th>Target</th>
                            <th>Status</th>
                            <th class="text-end" width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($col2Links as $link)
                            <tr>
                                <td>
                                    <span class="badge bg-dark border border-secondary text-info">{{ $link->sort_order }}</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-white">{{ $link->title_en }}</div>
                                    @if($link->title_id && $link->title_id !== $link->title_en)
                                        <small class="text-muted">ID: {{ $link->title_id }}</small>
                                    @endif
                                </td>
                                <td>
                                    <code class="text-info small">{{ $link->url }}</code>
                                </td>
                                <td>
                                    <span class="badge bg-secondary" style="font-size: 0.72rem;">{{ $link->target }}</span>
                                </td>
                                <td>
                                    @if($link->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-info p-1 px-2" data-bs-toggle="modal" data-bs-target="#modalEditLink{{ $link->id }}" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('admin.footer.links.destroy', $link->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tautan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- EDIT MODAL -->
                            <div class="modal fade" id="modalEditLink{{ $link->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content bg-dark border border-secondary text-white">
                                        <div class="modal-header border-secondary">
                                            <h5 class="modal-title fw-bold">Edit Tautan Footer</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.footer.links.update', $link->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Judul Tautan (English / Utama)</label>
                                                    <input type="text" name="title_en" class="form-control" value="{{ $link->title_en }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Judul Tautan (Bahasa Indonesia)</label>
                                                    <input type="text" name="title_id" class="form-control" value="{{ $link->title_id }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">URL Tujuan</label>
                                                    <input type="text" name="url" class="form-control" value="{{ $link->url }}" required>
                                                </div>
                                                <div class="row g-3">
                                                    <div class="col-6">
                                                        <label class="form-label small fw-bold">Urutan (Sort Order)</label>
                                                        <input type="number" name="sort_order" class="form-control" value="{{ $link->sort_order }}">
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label small fw-bold">Target Window</label>
                                                        <select name="target" class="form-select">
                                                            <option value="_self" {{ $link->target === '_self' ? 'selected' : '' }}>Tab Sama (_self)</option>
                                                            <option value="_blank" {{ $link->target === '_blank' ? 'selected' : '' }}>Tab Baru (_blank)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-check mt-3">
                                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeEdit{{ $link->id }}" {{ $link->is_active ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="activeEdit{{ $link->id }}">
                                                        Tautan Aktif & Tampil
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-secondary">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary btn-sm fw-bold">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada tautan di kolom ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ADD MODAL COL 2 -->
        <div class="modal fade" id="modalAddLinkCol2" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content bg-dark border border-secondary text-white">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle text-primary me-2"></i> Tambah Tautan ke Kolom 2</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.footer.links.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="location" value="footer_col2">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Judul Tautan (English / Utama)</label>
                                <input type="text" name="title_en" class="form-control" required placeholder="Contoh: Managed Kubernetes Cloud">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Judul Tautan (Bahasa Indonesia)</label>
                                <input type="text" name="title_id" class="form-control" placeholder="Contoh: Cloud Kubernetes Terkelola">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">URL Tujuan</label>
                                <input type="text" name="url" class="form-control" required placeholder="Contoh: /services/cloud-infrastructure-managed-hosting">
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Urutan (Sort Order)</label>
                                    <input type="number" name="sort_order" class="form-control" value="{{ $col2Links->count() + 1 }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Target Window</label>
                                    <select name="target" class="form-select">
                                        <option value="_self">Tab Sama (_self)</option>
                                        <option value="_blank">Tab Baru (_blank)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeAdd2" checked>
                                <label class="form-check-label small" for="activeAdd2">
                                    Tautan Aktif & Langsung Tampil
                                </label>
                            </div>
                        </div>
                        <div class="modal-footer border-secondary">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary btn-sm fw-bold">Tambah Tautan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- TAB 3: COMPANY LINKS (KOLOM 3)                 -->
    <!-- ============================================== -->
    <div class="tab-pane fade" id="tab-col3" role="tabpanel">
        <!-- Heading Setting -->
        <div class="admin-card mb-4">
            <form action="{{ route('admin.footer.settings.update') }}" method="POST" class="row g-3 align-items-end">
                @csrf
                <input type="hidden" name="footer_col1_title" value="{{ $settings['footer_col1_title'] }}">
                <input type="hidden" name="footer_col1_desc" value="{{ $settings['footer_col1_desc'] }}">
                <input type="hidden" name="footer_col1_badge1" value="{{ $settings['footer_col1_badge1'] }}">
                <input type="hidden" name="footer_col1_badge1_url" value="{{ $settings['footer_col1_badge1_url'] }}">
                <input type="hidden" name="footer_col1_badge2" value="{{ $settings['footer_col1_badge2'] }}">
                <input type="hidden" name="footer_col1_badge2_url" value="{{ $settings['footer_col1_badge2_url'] }}">
                <input type="hidden" name="footer_col2_title" value="{{ $settings['footer_col2_title'] }}">
                <input type="hidden" name="footer_col4_title" value="{{ $settings['footer_col4_title'] }}">
                <input type="hidden" name="company_address" value="{{ $settings['company_address'] }}">
                <input type="hidden" name="company_email" value="{{ $settings['company_email'] }}">
                <input type="hidden" name="company_phone" value="{{ $settings['company_phone'] }}">
                <input type="hidden" name="company_phone2" value="{{ $settings['company_phone2'] }}">
                <input type="hidden" name="company_website" value="{{ $settings['company_website'] }}">
                <input type="hidden" name="company_website_url" value="{{ $settings['company_website_url'] }}">
                <input type="hidden" name="social_facebook" value="{{ $settings['social_facebook'] }}">
                <input type="hidden" name="social_instagram" value="{{ $settings['social_instagram'] }}">
                <input type="hidden" name="social_youtube" value="{{ $settings['social_youtube'] }}">
                <input type="hidden" name="social_linkedin" value="{{ $settings['social_linkedin'] }}">
                <input type="hidden" name="footer_copyright" value="{{ $settings['footer_copyright'] }}">
                <input type="hidden" name="footer_sla_text" value="{{ $settings['footer_sla_text'] }}">

                <div class="col-md-8">
                    <label class="form-label text-white small fw-bold">Judul Header Kolom 3</label>
                    <input type="text" name="footer_col3_title" class="form-control" value="{{ old('footer_col3_title', $settings['footer_col3_title']) }}" required placeholder="COMPANY">
                </div>
                <div class="col-md-4 text-end">
                    <button type="submit" class="btn btn-primary fw-bold w-100">
                        <i class="bi bi-check-lg me-1"></i> Simpan Judul
                    </button>
                </div>
            </form>
        </div>

        <!-- Links Table & Add Form -->
        <div class="admin-card">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <div>
                    <h5 class="text-white fw-bold mb-1">Daftar Tautan Kolom 3 (Company Navigation)</h5>
                    <p class="text-muted small mb-0">Kelola navigasi halaman utama perusahaan (Home, About, Portfolio, Contact, dll.).</p>
                </div>
                <button type="button" class="btn btn-sm btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddLinkCol3">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Tautan
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-dark-custom mb-0">
                    <thead>
                        <tr>
                            <th width="70">Urutan</th>
                            <th>Judul Tautan</th>
                            <th>URL Tujuan</th>
                            <th>Target</th>
                            <th>Status</th>
                            <th class="text-end" width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($col3Links as $link)
                            <tr>
                                <td>
                                    <span class="badge bg-dark border border-secondary text-info">{{ $link->sort_order }}</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-white">{{ $link->title_en }}</div>
                                    @if($link->title_id && $link->title_id !== $link->title_en)
                                        <small class="text-muted">ID: {{ $link->title_id }}</small>
                                    @endif
                                </td>
                                <td>
                                    <code class="text-info small">{{ $link->url }}</code>
                                </td>
                                <td>
                                    <span class="badge bg-secondary" style="font-size: 0.72rem;">{{ $link->target }}</span>
                                </td>
                                <td>
                                    @if($link->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-info p-1 px-2" data-bs-toggle="modal" data-bs-target="#modalEditLinkCol3{{ $link->id }}" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('admin.footer.links.destroy', $link->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tautan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- EDIT MODAL COL 3 -->
                            <div class="modal fade" id="modalEditLinkCol3{{ $link->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content bg-dark border border-secondary text-white">
                                        <div class="modal-header border-secondary">
                                            <h5 class="modal-title fw-bold">Edit Tautan Company</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.footer.links.update', $link->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Judul Tautan (English / Utama)</label>
                                                    <input type="text" name="title_en" class="form-control" value="{{ $link->title_en }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Judul Tautan (Bahasa Indonesia)</label>
                                                    <input type="text" name="title_id" class="form-control" value="{{ $link->title_id }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">URL Tujuan</label>
                                                    <input type="text" name="url" class="form-control" value="{{ $link->url }}" required>
                                                </div>
                                                <div class="row g-3">
                                                    <div class="col-6">
                                                        <label class="form-label small fw-bold">Urutan (Sort Order)</label>
                                                        <input type="number" name="sort_order" class="form-control" value="{{ $link->sort_order }}">
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label small fw-bold">Target Window</label>
                                                        <select name="target" class="form-select">
                                                            <option value="_self" {{ $link->target === '_self' ? 'selected' : '' }}>Tab Sama (_self)</option>
                                                            <option value="_blank" {{ $link->target === '_blank' ? 'selected' : '' }}>Tab Baru (_blank)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-check mt-3">
                                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeEdit3{{ $link->id }}" {{ $link->is_active ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="activeEdit3{{ $link->id }}">
                                                        Tautan Aktif & Tampil
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-secondary">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary btn-sm fw-bold">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada tautan di kolom ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ADD MODAL COL 3 -->
        <div class="modal fade" id="modalAddLinkCol3" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content bg-dark border border-secondary text-white">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle text-primary me-2"></i> Tambah Tautan ke Kolom 3</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.footer.links.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="location" value="footer_col3">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Judul Tautan (English / Utama)</label>
                                <input type="text" name="title_en" class="form-control" required placeholder="Contoh: Privacy Policy">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Judul Tautan (Bahasa Indonesia)</label>
                                <input type="text" name="title_id" class="form-control" placeholder="Contoh: Kebijakan Privasi">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">URL Tujuan</label>
                                <input type="text" name="url" class="form-control" required placeholder="Contoh: /privacy">
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Urutan (Sort Order)</label>
                                    <input type="number" name="sort_order" class="form-control" value="{{ $col3Links->count() + 1 }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Target Window</label>
                                    <select name="target" class="form-select">
                                        <option value="_self">Tab Sama (_self)</option>
                                        <option value="_blank">Tab Baru (_blank)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeAdd3" checked>
                                <label class="form-check-label small" for="activeAdd3">
                                    Tautan Aktif & Langsung Tampil
                                </label>
                            </div>
                        </div>
                        <div class="modal-footer border-secondary">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary btn-sm fw-bold">Tambah Tautan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- TAB 4: HEADQUARTERS & CONTACT (KOLOM 4)        -->
    <!-- ============================================== -->
    <div class="tab-pane fade" id="tab-contact" role="tabpanel">
        <div class="admin-card">
            <h5 class="text-white fw-bold mb-3">Kolom 4: Alamat Kantor Pusat, Kontak & Media Sosial</h5>
            <p class="text-muted small mb-4">Ubah alamat resmi kantor, email pengaduan/pertanyaan, nomor telepon/WhatsApp, dan tautan jejaring sosial.</p>

            <form action="{{ route('admin.footer.settings.update') }}" method="POST">
                @csrf
                <input type="hidden" name="footer_col1_title" value="{{ $settings['footer_col1_title'] }}">
                <input type="hidden" name="footer_col1_desc" value="{{ $settings['footer_col1_desc'] }}">
                <input type="hidden" name="footer_col1_badge1" value="{{ $settings['footer_col1_badge1'] }}">
                <input type="hidden" name="footer_col1_badge1_url" value="{{ $settings['footer_col1_badge1_url'] }}">
                <input type="hidden" name="footer_col1_badge2" value="{{ $settings['footer_col1_badge2'] }}">
                <input type="hidden" name="footer_col1_badge2_url" value="{{ $settings['footer_col1_badge2_url'] }}">
                <input type="hidden" name="footer_col2_title" value="{{ $settings['footer_col2_title'] }}">
                <input type="hidden" name="footer_col3_title" value="{{ $settings['footer_col3_title'] }}">
                <input type="hidden" name="footer_copyright" value="{{ $settings['footer_copyright'] }}">
                <input type="hidden" name="footer_sla_text" value="{{ $settings['footer_sla_text'] }}">

                <div class="row g-4">
                    <div class="col-md-12">
                        <label class="form-label text-white small fw-bold">Judul Header Kolom 4</label>
                        <input type="text" name="footer_col4_title" class="form-control" value="{{ old('footer_col4_title', $settings['footer_col4_title']) }}" required placeholder="HEADQUARTERS & CONTACT">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label text-white small fw-bold"><i class="bi bi-geo-alt-fill text-primary me-1"></i> Alamat Kantor Pusat</label>
                        <input type="text" name="company_address" class="form-control" value="{{ old('company_address', $settings['company_address']) }}" required placeholder="1321 Mane Mesac, Manleuana, Dili, Timor-Leste">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white small fw-bold"><i class="bi bi-envelope-fill text-primary me-1"></i> Email Resmi</label>
                        <input type="email" name="company_email" class="form-control" value="{{ old('company_email', $settings['company_email']) }}" required placeholder="info@lolucloud.tl">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white small fw-bold"><i class="bi bi-globe2 text-warning me-1"></i> Teks Domain Website</label>
                        <div class="input-group">
                            <input type="text" name="company_website" class="form-control" value="{{ old('company_website', $settings['company_website']) }}" placeholder="lolucloud.tl">
                            <input type="text" name="company_website_url" class="form-control" value="{{ old('company_website_url', $settings['company_website_url']) }}" placeholder="https://lolucloud.tl/">
                        </div>
                        <small class="text-muted">Kiri: teks yang ditampilkan, Kanan: URL tautan lengkap.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white small fw-bold"><i class="bi bi-telephone-fill text-primary me-1"></i> Nomor Telepon / WhatsApp 1</label>
                        <input type="text" name="company_phone" class="form-control" value="{{ old('company_phone', $settings['company_phone']) }}" required placeholder="+670 7502 5979">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white small fw-bold"><i class="bi bi-telephone text-primary me-1"></i> Nomor Telepon / WhatsApp 2</label>
                        <input type="text" name="company_phone2" class="form-control" value="{{ old('company_phone2', $settings['company_phone2']) }}" placeholder="+670 8784 3386">
                    </div>

                    <!-- Social Media Links -->
                    <div class="col-12 mt-4 pt-3 border-top border-secondary">
                        <h6 class="text-white fw-bold mb-3"><i class="bi bi-share-fill text-info me-2"></i> Tautan Media Sosial</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label text-white small fw-semibold"><i class="bi bi-facebook text-primary me-1"></i> Facebook URL</label>
                                <input type="text" name="social_facebook" class="form-control" value="{{ old('social_facebook', $settings['social_facebook']) }}" placeholder="https://facebook.com/lolucloud">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-white small fw-semibold"><i class="bi bi-instagram text-danger me-1"></i> Instagram URL</label>
                                <input type="text" name="social_instagram" class="form-control" value="{{ old('social_instagram', $settings['social_instagram']) }}" placeholder="https://instagram.com/lolucloud">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-white small fw-semibold"><i class="bi bi-youtube text-danger me-1"></i> YouTube URL</label>
                                <input type="text" name="social_youtube" class="form-control" value="{{ old('social_youtube', $settings['social_youtube']) }}" placeholder="https://youtube.com/@lolucloud">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-white small fw-semibold"><i class="bi bi-linkedin text-info me-1"></i> LinkedIn URL (Opsional)</label>
                                <input type="text" name="social_linkedin" class="form-control" value="{{ old('social_linkedin', $settings['social_linkedin']) }}" placeholder="https://linkedin.com/company/lolucloud">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top border-secondary text-end">
                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                        <i class="bi bi-save me-1"></i> Simpan Kolom 4 & Media Sosial
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- TAB 5: BOTTOM BAR COPYRIGHT & SLA              -->
    <!-- ============================================== -->
    <div class="tab-pane fade" id="tab-bottom" role="tabpanel">
        <div class="admin-card">
            <h5 class="text-white fw-bold mb-3">Bar Bagian Bawah: Hak Cipta & Standar Kepatuhan (SLA)</h5>
            <p class="text-muted small mb-4">Pengaturan kalimat hak cipta (*copyright*) dan sertifikasi teknis di baris paling bawah halaman.</p>

            <form action="{{ route('admin.footer.settings.update') }}" method="POST">
                @csrf
                <input type="hidden" name="footer_col1_title" value="{{ $settings['footer_col1_title'] }}">
                <input type="hidden" name="footer_col1_desc" value="{{ $settings['footer_col1_desc'] }}">
                <input type="hidden" name="footer_col1_badge1" value="{{ $settings['footer_col1_badge1'] }}">
                <input type="hidden" name="footer_col1_badge1_url" value="{{ $settings['footer_col1_badge1_url'] }}">
                <input type="hidden" name="footer_col1_badge2" value="{{ $settings['footer_col1_badge2'] }}">
                <input type="hidden" name="footer_col1_badge2_url" value="{{ $settings['footer_col1_badge2_url'] }}">
                <input type="hidden" name="footer_col2_title" value="{{ $settings['footer_col2_title'] }}">
                <input type="hidden" name="footer_col3_title" value="{{ $settings['footer_col3_title'] }}">
                <input type="hidden" name="footer_col4_title" value="{{ $settings['footer_col4_title'] }}">
                <input type="hidden" name="company_address" value="{{ $settings['company_address'] }}">
                <input type="hidden" name="company_email" value="{{ $settings['company_email'] }}">
                <input type="hidden" name="company_phone" value="{{ $settings['company_phone'] }}">
                <input type="hidden" name="company_phone2" value="{{ $settings['company_phone2'] }}">
                <input type="hidden" name="company_website" value="{{ $settings['company_website'] }}">
                <input type="hidden" name="company_website_url" value="{{ $settings['company_website_url'] }}">
                <input type="hidden" name="social_facebook" value="{{ $settings['social_facebook'] }}">
                <input type="hidden" name="social_instagram" value="{{ $settings['social_instagram'] }}">
                <input type="hidden" name="social_youtube" value="{{ $settings['social_youtube'] }}">
                <input type="hidden" name="social_linkedin" value="{{ $settings['social_linkedin'] }}">

                <div class="row g-4">
                    <div class="col-md-12">
                        <label class="form-label text-white small fw-bold">Teks Hak Cipta (*Copyright*)</label>
                        <input type="text" name="footer_copyright" class="form-control" value="{{ old('footer_copyright', $settings['footer_copyright']) }}" required placeholder="Contoh: © 2026 Lolucloud Technologies Alliance. All rights reserved.">
                        <small class="text-muted">Teks yang ditampilkan di sisi kiri baris paling bawah.</small>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label text-white small fw-bold">Teks Sertifikasi & Kepatuhan SLA</label>
                        <input type="text" name="footer_sla_text" class="form-control" value="{{ old('footer_sla_text', $settings['footer_sla_text']) }}" placeholder="Contoh: ISO 27001 Ready • Tier-3 Cloud Architecture • 99.99% SLA Uptime">
                        <small class="text-muted">Teks sertifikasi keamanan dan SLA yang ditampilkan di sisi kanan baris paling bawah.</small>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top border-secondary text-end">
                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                        <i class="bi bi-save me-1"></i> Simpan Bar Bawah
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
