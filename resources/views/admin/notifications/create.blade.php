@extends('layouts.admin')

@section('title', 'Buat Notifikasi Baru')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Kirim / Buat Notifikasi</h3>
        <p class="text-muted small mb-0">Kirim pemberitahuan, pengumuman operasional, atau peringatan sistem ke tim administrator.</p>
    </div>
    <a href="{{ route('admin.notifications.index') }}" class="btn btn-outline-secondary text-white">
        &larr; Kembali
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

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <form action="{{ route('admin.notifications.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Judul Notifikasi *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Pemeliharaan Server Cloud Terjadwal">
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Tipe Notifikasi</label>
                        <select name="type" class="form-select">
                            <option value="info" {{ old('type') == 'info' ? 'selected' : '' }}>Informasi (Info - Biru)</option>
                            <option value="success" {{ old('type') == 'success' ? 'selected' : '' }}>Sukses (Success - Hijau)</option>
                            <option value="warning" {{ old('type') == 'warning' ? 'selected' : '' }}>Peringatan (Warning - Kuning)</option>
                            <option value="danger" {{ old('type') == 'danger' ? 'selected' : '' }}>Kritis / Bahaya (Danger - Merah)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Target Penerima</label>
                        <select name="user_id" class="form-select">
                            <option value="">Semua Administrator (Broadcast)</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Isi Pesan Notifikasi *</label>
                    <textarea name="message" rows="4" class="form-control" required placeholder="Tuliskan detail pesan notifikasi...">{{ old('message') }}</textarea>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">URL Tindakan (Action URL)</label>
                        <input type="text" name="action_url" class="form-control" value="{{ old('action_url') }}" placeholder="e.g. /admin/services atau https://...">
                        <small class="text-muted">Opsional. Penerima akan dialihkan ke halaman ini saat notifikasi diklik.</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Icon Bootstrap</label>
                        <input type="text" name="icon" class="form-control" value="{{ old('icon', 'bi-bell-fill') }}" placeholder="bi-bell-fill, bi-shield-exclamation, etc.">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top border-secondary pt-3">
                    <a href="{{ route('admin.notifications.index') }}" class="btn btn-outline-secondary text-white">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-send-fill me-1"></i> Terbitkan Notifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
