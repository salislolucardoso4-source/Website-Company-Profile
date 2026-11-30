@extends('layouts.admin')

@section('title', 'Edit Notifikasi #' . $notification->id)

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Edit Notifikasi #{{ $notification->id }}</h3>
        <p class="text-muted small mb-0">Perbarui judul, isi pesan, status baca, atau target penerima.</p>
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
            <form action="{{ route('admin.notifications.update', $notification->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Judul Notifikasi *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $notification->title) }}" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Tipe Notifikasi</label>
                        <select name="type" class="form-select">
                            <option value="info" {{ old('type', $notification->type) == 'info' ? 'selected' : '' }}>Informasi (Info - Biru)</option>
                            <option value="success" {{ old('type', $notification->type) == 'success' ? 'selected' : '' }}>Sukses (Success - Hijau)</option>
                            <option value="warning" {{ old('type', $notification->type) == 'warning' ? 'selected' : '' }}>Peringatan (Warning - Kuning)</option>
                            <option value="danger" {{ old('type', $notification->type) == 'danger' ? 'selected' : '' }}>Kritis / Bahaya (Danger - Merah)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Target Penerima</label>
                        <select name="user_id" class="form-select">
                            <option value="">Semua Administrator (Broadcast)</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $notification->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Isi Pesan Notifikasi *</label>
                    <textarea name="message" rows="4" class="form-control" required>{{ old('message', $notification->message) }}</textarea>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">URL Tindakan (Action URL)</label>
                        <input type="text" name="action_url" class="form-control" value="{{ old('action_url', $notification->action_url) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Icon Bootstrap</label>
                        <input type="text" name="icon" class="form-control" value="{{ old('icon', $notification->icon) }}">
                    </div>
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input bg-success border-0" type="checkbox" name="is_read" id="isReadCheck" value="1" {{ old('is_read', $notification->is_read) ? 'checked' : '' }}>
                    <label class="form-check-label text-white" for="isReadCheck">
                        Tandai Sebagai Sudah Dibaca
                    </label>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top border-secondary pt-3">
                    <a href="{{ route('admin.notifications.index') }}" class="btn btn-outline-secondary text-white">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Perbarui Notifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
