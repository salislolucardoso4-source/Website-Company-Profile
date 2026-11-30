@extends('layouts.admin')

@section('title', 'Edit Pesan Masuk #' . $message->id)

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Edit Pesan Masuk #{{ $message->id }}</h3>
        <p class="text-muted small mb-0">Perbarui detail kontak pengirim, status penanganan, atau catatan internal.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.messages.show', $message->id) }}" class="btn btn-outline-info">
            <i class="bi bi-eye me-1"></i> Lihat Pesan
        </a>
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary text-white">
            &larr; Kembali
        </a>
    </div>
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
            <form action="{{ route('admin.messages.update', $message->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Nama Klien / Pengirim *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $message->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Alamat Email *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $message->email) }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $message->phone) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Nama Perusahaan / Organisasi</label>
                        <input type="text" name="company" class="form-control" value="{{ old('company', $message->company) }}">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Layanan Yang Diminati</label>
                        <select name="service_interest" class="form-select">
                            <option value="Cloud Infrastructure & Managed Hosting" {{ old('service_interest', $message->service_interest) == 'Cloud Infrastructure & Managed Hosting' ? 'selected' : '' }}>Cloud Infrastructure & Managed Hosting</option>
                            <option value="Cybersecurity & Penetration Testing" {{ old('service_interest', $message->service_interest) == 'Cybersecurity & Penetration Testing' ? 'selected' : '' }}>Cybersecurity & Penetration Testing</option>
                            <option value="Enterprise Software Development" {{ old('service_interest', $message->service_interest) == 'Enterprise Software Development' ? 'selected' : '' }}>Enterprise Software Development</option>
                            <option value="Fortinet SD-WAN & Network Engineering" {{ old('service_interest', $message->service_interest) == 'Fortinet SD-WAN & Network Engineering' ? 'selected' : '' }}>Fortinet SD-WAN & Network Engineering</option>
                            <option value="IT Governance & Digital Transformation" {{ old('service_interest', $message->service_interest) == 'IT Governance & Digital Transformation' ? 'selected' : '' }}>IT Governance & Digital Transformation</option>
                            <option value="General Consultation" {{ old('service_interest', $message->service_interest) == 'General Consultation' ? 'selected' : '' }}>General Consultation</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Estimasi Budget Proyek</label>
                        <input type="text" name="budget_range" class="form-control" value="{{ old('budget_range', $message->budget_range) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Isi Pesan / Kebutuhan Proyek *</label>
                    <textarea name="message" rows="5" class="form-control" required>{{ old('message', $message->message) }}</textarea>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label text-light small fw-bold">Status Penanganan</label>
                        <select name="status" class="form-select">
                            <option value="new" {{ old('status', $message->status) == 'new' ? 'selected' : '' }}>Baru (New)</option>
                            <option value="read" {{ old('status', $message->status) == 'read' ? 'selected' : '' }}>Dibaca (Read)</option>
                            <option value="replied" {{ old('status', $message->status) == 'replied' ? 'selected' : '' }}>Sudah Dibalas (Replied)</option>
                            <option value="archived" {{ old('status', $message->status) == 'archived' ? 'selected' : '' }}>Arsip (Archived)</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label text-light small fw-bold">Catatan Internal Admin</label>
                        <input type="text" name="admin_notes" class="form-control" value="{{ old('admin_notes', $message->admin_notes) }}" placeholder="Catatan internal tim arsitek / sales...">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top border-secondary pt-3">
                    <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary text-white">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Perbarui Pesan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
