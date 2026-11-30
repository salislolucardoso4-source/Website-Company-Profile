@extends('layouts.admin')

@section('title', 'Translations & Google API')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Translations & Google Translation API</h3>
        <p class="text-muted small mb-0">Live test Google Cloud Translation API and manage database-cached translations for Tetum, Portuguese, and Indonesian.</p>
    </div>
</div>

<!-- LIVE TRANSLATION TESTER -->
<div class="admin-card mb-4" style="border-left: 4px solid #0284c7;">
    <h5 class="text-white fw-bold mb-3"><i class="bi bi-cpu text-info me-2"></i> Live Google Translation Test Console</h5>
    <form id="translateTestForm" onsubmit="runTranslationTest(event)" class="row g-3">
        <div class="col-md-5">
            <label class="form-label text-light small fw-bold">English Source Text</label>
            <input type="text" id="testSourceText" class="form-control" placeholder="e.g. Offensive Penetration Testing & Fortinet Firewall Deployment" value="Cloud Infrastructure & Managed Hosting" required>
        </div>
        <div class="col-md-3">
            <label class="form-label text-light small fw-bold">Target Language</label>
            <select id="testTargetLocale" class="form-select">
                <option value="tet">🇹🇱 Tetun (tet)</option>
                <option value="pt">🇵🇹 Português (pt)</option>
                <option value="id">🇮🇩 Bahasa Indonesia (id)</option>
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-info w-100" id="btnTestTranslate">
                <i class="bi bi-play-fill me-1"></i> Translate Text Live
            </button>
        </div>

        <div class="col-12" id="testResultBox" style="display: none;">
            <div class="p-3 rounded bg-dark border border-secondary">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <small class="text-success fw-bold"><i class="bi bi-check2-circle me-1"></i> API Translation Output:</small>
                    <span class="badge bg-secondary" id="testResultLocale"></span>
                </div>
                <div class="fs-5 text-white fw-bold" id="testResultText"></div>
            </div>
        </div>
    </form>
</div>

<!-- TRANSLATIONS CACHE TABLE -->
<div class="admin-card">
    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary pb-3">
        <h5 class="text-white fw-bold mb-0">Cached Database Translations (Zero-Redundancy)</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.translations.index') }}" class="btn btn-sm {{ empty($targetLocale) ? 'btn-primary' : 'btn-outline-secondary text-white' }}">All Locales</a>
            <a href="{{ route('admin.translations.index', ['locale' => 'tet']) }}" class="btn btn-sm {{ $targetLocale === 'tet' ? 'btn-primary' : 'btn-outline-secondary text-white' }}">Tetun</a>
            <a href="{{ route('admin.translations.index', ['locale' => 'pt']) }}" class="btn btn-sm {{ $targetLocale === 'pt' ? 'btn-primary' : 'btn-outline-secondary text-white' }}">Português</a>
            <a href="{{ route('admin.translations.index', ['locale' => 'id']) }}" class="btn btn-sm {{ $targetLocale === 'id' ? 'btn-primary' : 'btn-outline-secondary text-white' }}">Indonesian</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-dark-custom align-middle">
            <thead>
                <tr>
                    <th style="width: 80px;">Target</th>
                    <th>Source English Text</th>
                    <th>Translated Output (Editable)</th>
                    <th>Provider</th>
                    <th>Cached At</th>
                    <th style="width: 100px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($translations as $t)
                    <tr>
                        <td>
                            <span class="badge bg-dark border border-secondary text-info text-uppercase">{{ $t->target_locale }}</span>
                        </td>
                        <td>
                            <div class="text-light small text-truncate" style="max-width: 280px;" title="{{ $t->source_text }}">
                                {{ $t->source_text }}
                            </div>
                        </td>
                        <td>
                            <form action="{{ route('admin.translations.update', $t->id) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="translated_text" class="form-control form-control-sm text-white" value="{{ $t->translated_text }}">
                                <button type="submit" class="btn btn-sm btn-outline-success" title="Save Manual Edit">
                                    <i class="bi bi-check"></i>
                                </button>
                            </form>
                        </td>
                        <td>
                            <span class="badge {{ $t->provider === 'google_translate' ? 'bg-primary' : 'bg-secondary' }}" style="font-size: 0.7rem;">
                                {{ $t->provider }}
                            </span>
                        </td>
                        <td><small class="text-muted">{{ $t->created_at->diffForHumans() }}</small></td>
                        <td>
                            <form action="{{ route('admin.translations.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Delete this cached translation?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Clear Cache">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No translation cache entries yet. Use the test tool above or save slides/services with auto-translate enabled.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $translations->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function runTranslationTest(e) {
        e.preventDefault();
        const text = document.getElementById('testSourceText').value;
        const target = document.getElementById('testTargetLocale').value;
        const btn = document.getElementById('btnTestTranslate');
        const box = document.getElementById('testResultBox');

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Translating...';

        try {
            const res = await fetch('{{ route('admin.translations.test') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    text: text,
                    target_locale: target,
                    source_locale: 'en'
                })
            });

            const data = await res.json();
            if (data.status === 'success') {
                document.getElementById('testResultLocale').textContent = data.target_locale.toUpperCase();
                document.getElementById('testResultText').textContent = data.translated_text;
                box.style.display = 'block';
            }
        } catch (err) {
            alert('Translation error: ' + err.message);
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-play-fill me-1"></i> Translate Text Live';
        }
    }
</script>
@endpush
